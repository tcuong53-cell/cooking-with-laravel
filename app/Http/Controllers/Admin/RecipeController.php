<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class RecipeController extends Controller
{
    /**
     * Display a listing of all recipes for admins.
     */
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Recipe::class);

        return Inertia::render('Admin/Recipes/Index', [
            'recipes' => Recipe::query()
                ->with(['author', 'translations'])
                ->when($request->input('search'), function ($query, $search) {
                    $query->where(function ($query) use ($search) {
                        $query->whereHas('translations', function ($q) use ($search) {
                            $q->where('title', 'like', "%{$search}%");
                        })->orWhereHas('author', function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%")
                              ->orWhere('email', 'like', "%{$search}%");
                        });
                    });
                })
                ->latest()
                ->paginate(10)
                ->withQueryString()
                ->through(fn ($recipe) => [
                    'id' => $recipe->id,
                    'title' => $recipe->primaryTranslation()?->title ?? 'Untitled',
                    'author' => [
                        'name' => $recipe->author?->name,
                        'email' => $recipe->author?->email,
                    ],
                ]),
            'filters' => $request->only(['search']),
        ]);
    }
}
