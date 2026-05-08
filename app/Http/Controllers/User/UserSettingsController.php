<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UserSettingsRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserSettingsController extends Controller
{
    public function edit(Request $request, ?User $user = null): Response
    {
        $targetUser = ($user && $user->exists) ? $user : $request->user();

        if ($targetUser->id !== $request->user()->id) {
            $this->authorize('update', $targetUser);
        }

        return Inertia::render('Users/Settings', [
            'user' => $targetUser->id !== $request->user()->id ? [
                'id' => $targetUser->id,
                'name' => $targetUser->name,
            ] : null,
            'public_url' => $targetUser->public_url,
            'default_language' => $targetUser->default_language,
            'default_visibility' => $targetUser->default_visibility,
            'languages' => \App\Support\LanguageHelper::getAllLanguagesWithTranslation(),
        ]);
    }

    public function update(UserSettingsRequest $request, ?User $user = null): RedirectResponse
    {
        $targetUser = ($user && $user->exists) ? $user : $request->user();

        if ($targetUser->id !== $request->user()->id) {
            $this->authorize('update', $targetUser);
        }

        $targetUser->update($request->validated());

        if ($user && $user->exists) {
            return redirect()
                ->route('users.settings.for-user.edit.'.app()->getLocale(), $targetUser->id)
                ->with('success', __('users.flash.settings_updated', ['name' => $targetUser->name]));
        }

        return redirect()
            ->route('users.settings.edit.'.app()->getLocale())
            ->with('success', __('users.flash.settings_updated', ['name' => $targetUser->name]));
    }
}
