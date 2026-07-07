<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;

use App\Notifications\EmailChangedNotification;


use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    public function update(ProfileUpdateRequest $request)
    {
        $user = $request->user();

        $data = $request->validated();

        $emailChanged = $user->email !== $data['email'];

        $user->fill($data);

        if ($emailChanged) {
            $oldEmail = $user->getOriginal('email');
            $user->email_verified_at = null;
            $user->save();
            
            $user->sendEmailVerificationNotification();
            $user->notify(new EmailChangedNotification($oldEmail));
        } else {
            $user->save();
        }

        return back()->with('success', 'Profile updated successfully.');
    }
}