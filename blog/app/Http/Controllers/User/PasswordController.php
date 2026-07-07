<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

use App\Http\Requests\PasswordChangeRequest;

use App\Notifications\PasswordChangedNotification;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    public function edit()
    {
        return view('user.password.edit');
    }

    public function update(PasswordChangeRequest $request)
    {
        $user = $request->user();

        $user->update([
            
            'password' => Hash::make($request->password)
        ]);

        $user->notify(new PasswordChangedNotification());

        return back()->with('success', 'Password changed successfully.');
    }
}