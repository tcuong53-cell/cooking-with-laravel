<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\Admin\NewWaitinglistSignup;
use App\Notifications\WaitinglistConfirmation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register', [
            'status' => session('status'),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_activated' => false,
            'is_early_bird' => true,
        ]);

        $user->notify(new WaitinglistConfirmation);

        $admins = User::where('is_admin', true)->get();
        Notification::send($admins, new NewWaitinglistSignup($user));

        return redirect(url()->current())->with('status', __('auth.waitinglist_registration_successful'));
    }
}
