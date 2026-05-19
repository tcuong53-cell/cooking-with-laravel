<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\AccountAccepted;
use App\Notifications\AccountDenied;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class WaitinglistController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewWaitinglist', User::class);

        return Inertia::render('Admin/Waitinglist/Index', [
            'users' => User::query()
                ->where('is_activated', false)
                ->whereNull('activation_denied_at')
                ->when($request->input('search'), function ($query, $search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })
                ->orderBy('created_at', 'desc')
                ->paginate(10)
                ->withQueryString()
                ->through(fn ($user) => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'created_at' => $user->created_at->format('Y-m-d H:i'),
                    'is_early_bird' => $user->is_early_bird,
                ]),
            'filters' => $request->only(['search']),
        ]);
    }

    public function accept(User $user): RedirectResponse
    {
        $this->authorize('manageWaitinglist', User::class);

        $user->update(['is_activated' => true]);

        $user->notify(new AccountAccepted);

        return redirect()->route('admin.waitinglist.index.'.app()->getLocale())
            ->with('success', __('users.waitinglist.flash.accepted', ['name' => $user->name]));
    }

    public function deny(Request $request, User $user): RedirectResponse
    {
        $this->authorize('manageWaitinglist', User::class);

        $attributes = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $user->notify(new AccountDenied($attributes['reason']));

        $userName = $user->name;

        $user->update(['activation_denied_reason' => $attributes['reason'], 'activation_denied_at' => now()]);

        $user->delete();

        return redirect()->route('admin.waitinglist.index.'.app()->getLocale())
            ->with('success', __('users.waitinglist.flash.denied', ['name' => $userName]));
    }
}
