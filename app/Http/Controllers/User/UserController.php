<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use App\Models\User;
use App\Notifications\UserCreated;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Inertia\Inertia;
use ProtoneMedia\LaravelCrossEloquentSearch\Search;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Inertia\Response
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', User::class);
        return Inertia::render('Users/Index', [
            'users' => User::query()
                ->when($request->input('search'), function ($query, $search) {
                    $query->where('name', 'like', "%{$search}%");
                })
                ->paginate(10)
                ->withQueryString()
                ->through(fn ($user) => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ]),
            'filters' => $request->only(['search']),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Inertia\Response
     */
    public function create()
    {
        $this->authorize('create', User::class);
        return Inertia::render('Users/Create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $this->authorize('create', User::class);
        $attributes = $request->validate([
            'name' => 'required',
            'email' => ['required', 'email', 'unique:users'],
        ]);

        $attributes['password'] = Hash::make(Str::random(32));

        $user = User::create($attributes);

        $status = Password::sendResetLink(
            $request->only('email'),
            static function ($user, $token) {
                $user->notify(new UserCreated($token));
            }
        );

        $redirect = redirect()->route('users.index.'.app()->getLocale());

        if ($status !== Password::RESET_LINK_SENT) {
            return $redirect->with('warning', __('users.flash.created_warning', [
                'name' => $user->name,
                'status' => trans($status),
            ]));
        }

        return $redirect->with('success', __('users.flash.created_success', ['name' => $user->name]));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Inertia\Response
     */
    public function edit(User $user)
    {
        $this->authorize('update', $user);
        return Inertia::render('Users/Edit', [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, User $user)
    {
        $this->authorize('update', $user);
        $attributes = $request->validate([
            'name' => 'required',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        $user->update($attributes);

        return redirect()->route('users.edit.'.app()->getLocale(), $user->id)->with('success', __('users.flash.updated', [
            'name' => $user->name,
        ]));
    }

    /**
     * Display the authenticated user's recipes.
     */
    public function myRecipes(Request $request): View
    {
        $user = auth()->user();

        $routeName = $request->route()->getName();
        $locale = str_ends_with($routeName, '.nl') ? 'nl' : 'en';

        return $this->getRecipesView($request, $user, $locale);
    }

    /**
     * Display the specified user's recipes.
     */
    public function recipes(Request $request, string $public_url): View
    {
        $user = User::where('public_url', $public_url)->firstOrFail();

        $routeName = $request->route()->getName();
        $locale = str_ends_with($routeName, '.nl') ? 'nl' : 'en';

        return $this->getRecipesView($request, $user, $locale);
    }

    /**
     * Common method to get the recipes view for a user.
     */
    private function getRecipesView(Request $request, User $user, string $locale): View
    {
        // Set the app locale for this request
        app()->setLocale($locale);

        $query = Recipe::query()
            ->with(['translations', 'media'])
            ->where('user_id', $user->id);

        // Apply visibility filtering
        if (! auth()->check() || auth()->id() !== $user->id) {
            // Non-authenticated users or different users can only see public recipes
            $query->where('visibility', 'public');
        }
        // If authenticated as the user, show all recipes (no additional filtering needed)

        $recipes = $query
            ->whereHas('author')
            ->orderBy('created_at', 'desc')
            ->paginate(12)
            ->through(function ($recipe) {
                $translation = $recipe->primaryTranslation();

                return [
                    'id' => $recipe->id,
                    'title' => $translation?->title ?? 'Untitled',
                    'public_id' => $recipe->public_id,
                    'slug' => $recipe->getSlugForLocale($translation?->locale),
                    'locale' => $translation?->locale ?? config('app.fallback_locale'),
                    'image' => $recipe->getFirstMediaUrl('recipe_image', 'card'),
                    'no_index' => $recipe->no_index,
                    'can_update' => auth()->check() ? auth()->user()->can('update', $recipe) : false,
                ];
            });

        return view('kocina.users.recipes', [
            'user' => $user,
            'recipes' => $recipes,
        ]);
    }

    /**
     * Search the specified user's recipes.
     */
    public function search(Request $request, string $public_url): View
    {
        $user = User::where('public_url', $public_url)->firstOrFail();

        $routeName = $request->route()->getName();
        $locale = $routeName === 'users.search.nl' ? 'nl' : 'en';

        // Set the app locale for this request
        app()->setLocale($locale);

        $searchKey = $request->get('q', '');

        $query = Recipe::with('author', 'media', 'tags', 'translations')
            ->whereHas('author')
            ->where('user_id', $user->id);

        // Apply visibility filtering
        if (! auth()->check() || auth()->id() !== $user->id) {
            // Non-authenticated users or different users can only see public recipes
            $query->where('visibility', 'public');
        }
        // If authenticated as the user, show all recipes (no additional filtering needed)

        $recipes = Search::new()
            ->add(
                $query,
                ['translations.title', 'translations.ingredients', 'translations.instructions', 'tags.name'],
                'created_at'
            )
            ->orderByDesc()
            ->paginate(12)
            ->beginWithWildcard()
            ->search(strtolower($searchKey))
            ->withQueryString()
            ->through(function ($recipe) {
                $translation = $recipe->primaryTranslation();

                return [
                    'id' => $recipe->id,
                    'public_id' => $recipe->public_id,
                    'title' => $translation?->title ?? 'Untitled',
                    'slug' => $recipe->getSlugForLocale($translation->locale),
                    'locale' => $translation?->locale ?? config('app.fallback_locale'),
                    'image' => $recipe->getFirstMediaUrl('recipe_image', 'card'),
                    'no_index' => $recipe->no_index,
                    'can_update' => auth()->check() ? auth()->user()->can('update', $recipe) : false,
                ];
            });

        return view('kocina.users.search', [
            'user' => $user,
            'recipes' => $recipes,
            'searchKey' => $searchKey,
        ]);
    }

    /**
<<<<<<< HEAD
     * Display the specified user's recipes.
     */
    public function recipes(Request $request, string $public_url): \Illuminate\View\View
=======
     * Display the authenticated user's recipes.
     */
    public function myRecipes(Request $request): View
    {
        $user = auth()->user();

        $routeName = $request->route()->getName();
        $locale = str_ends_with($routeName, '.nl') ? 'nl' : 'en';

        return $this->getRecipesView($request, $user, $locale);
    }

    /**
     * Display the specified user's recipes.
     */
    public function recipes(Request $request, string $public_url): View
>>>>>>> main
    {
        $user = User::where('public_url', $public_url)->firstOrFail();

        $routeName = $request->route()->getName();
<<<<<<< HEAD
        $locale = $routeName === 'users.recipes.nl' ? 'nl' : 'en';

=======
        $locale = str_ends_with($routeName, '.nl') ? 'nl' : 'en';

        return $this->getRecipesView($request, $user, $locale);
    }

    /**
     * Common method to get the recipes view for a user.
     */
    private function getRecipesView(Request $request, User $user, string $locale): View
    {
>>>>>>> main
        // Set the app locale for this request
        app()->setLocale($locale);

        $query = Recipe::query()
            ->with(['translations', 'media'])
            ->where('user_id', $user->id);

        // Apply visibility filtering
        if (! auth()->check() || auth()->id() !== $user->id) {
            // Non-authenticated users or different users can only see public recipes
            $query->where('visibility', 'public');
        }
        // If authenticated as the user, show all recipes (no additional filtering needed)

        $recipes = $query
            ->whereHas('author')
            ->orderBy('created_at', 'desc')
            ->paginate(12)
            ->through(function ($recipe) {
                $translation = $recipe->primaryTranslation();

                return [
                    'id' => $recipe->id,
                    'title' => $translation?->title ?? 'Untitled',
                    'public_id' => $recipe->public_id,
                    'slug' => $recipe->getSlugForLocale($translation?->locale),
                    'locale' => $translation?->locale ?? config('app.fallback_locale'),
                    'image' => $recipe->getFirstMediaUrl('recipe_image', 'card'),
                    'no_index' => $recipe->no_index,
<<<<<<< HEAD
=======
                    'can_update' => auth()->check() ? auth()->user()->can('update', $recipe) : false,
>>>>>>> main
                ];
            });

        return view('kocina.users.recipes', [
            'user' => $user,
            'recipes' => $recipes,
        ]);
    }

    /**
<<<<<<< HEAD
=======
     * Search the specified user's recipes.
     */
    public function search(Request $request, string $public_url): View
    {
        $user = User::where('public_url', $public_url)->firstOrFail();

        $routeName = $request->route()->getName();
        $locale = $routeName === 'users.search.nl' ? 'nl' : 'en';

        // Set the app locale for this request
        app()->setLocale($locale);

        $searchKey = $request->get('q', '');

        $query = Recipe::with('author', 'media', 'tags', 'translations')
            ->whereHas('author')
            ->where('user_id', $user->id);

        // Apply visibility filtering
        if (! auth()->check() || auth()->id() !== $user->id) {
            // Non-authenticated users or different users can only see public recipes
            $query->where('visibility', 'public');
        }
        // If authenticated as the user, show all recipes (no additional filtering needed)

        $recipes = Search::new()
            ->add(
                $query,
                ['translations.title', 'translations.ingredients', 'translations.instructions', 'tags.name'],
                'created_at'
            )
            ->orderByDesc()
            ->paginate(12)
            ->beginWithWildcard()
            ->search(strtolower($searchKey))
            ->withQueryString()
            ->through(function ($recipe) {
                $translation = $recipe->primaryTranslation();

                return [
                    'id' => $recipe->id,
                    'public_id' => $recipe->public_id,
                    'title' => $translation?->title ?? 'Untitled',
                    'slug' => $recipe->getSlugForLocale($translation->locale),
                    'locale' => $translation?->locale ?? config('app.fallback_locale'),
                    'image' => $recipe->getFirstMediaUrl('recipe_image', 'card'),
                    'no_index' => $recipe->no_index,
                    'can_update' => auth()->check() ? auth()->user()->can('update', $recipe) : false,
                ];
            });

        return view('kocina.users.search', [
            'user' => $user,
            'recipes' => $recipes,
            'searchKey' => $searchKey,
        ]);
    }

    /**
>>>>>>> main
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index.'.app()->getLocale())->with('error', __('users.flash.cannot_delete_self'));
        }

        $userId = auth()->id();
        $deletedUserId = $user->id;

        $user->delete();

        Log::info("User {$deletedUserId} deleted by user {$userId}");

        return redirect()->route('users.index.'.app()->getLocale())->with('success', __('users.flash.deleted', [
            'name' => $user->name,
        ]));
    }
}
