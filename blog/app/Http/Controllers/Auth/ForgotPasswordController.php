<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use App\Http\Requests\Auth\ForgotPasswordRequest;

use Illuminate\Support\Facades\Password;

use Illuminate\Validation\ValidationException;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(ForgotPasswordRequest $request)
    {
        $status = Password::sendResetLink(

            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {

            return back()->with('success', __($status));
        }

        throw ValidationException::withMessages([
            
            'email' => [trans($status)],
        ]);
    }
}