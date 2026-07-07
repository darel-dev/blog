<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        $request->authenticate();

        $user = Auth::user();

        // Role-based redirection
        if ($user->hasRole('Admin') || $user->hasRole('Editor') || $user->hasRole('Author')) {
            return redirect()->intended(route('admin.dashboard'))->with('success', 'Welcome back, ' . $user->name . '!');
        }

        return redirect()->intended(route('user.dashboard'))->with('success', 'Welcome back, ' . $user->name . '!');
    }
}