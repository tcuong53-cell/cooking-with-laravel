<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifyEmailController extends Controller
{
    /**
     * Mark the email address as verified and log the user in.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function __invoke(Request $request)
    {
        $user = User::findOrFail($request->route('id'));
 
        if (! hash_equals((string) $request->route('hash'), sha1($user->getEmailForVerification()))) {
            throw new AuthorizationException;
        }
 
        if ($user->hasVerifiedEmail()) {
            Auth::login($user);
            return redirect()->intended(route('users.my-recipes.' . app()->getLocale()))->with('success', __('auth.verified'));
        }
 
        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }
 
        Auth::login($user);
 
        return redirect()->intended(route('users.my-recipes.' . app()->getLocale()))->with('success', __('auth.verified'));
    }
}
