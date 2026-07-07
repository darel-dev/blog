<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

use App\Models\NewsletterSubscriber;

use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function index()
    {
        $subscriber = NewsletterSubscriber::where('email', auth()->user()->email)->first();
        return view('user.newsletter.index', compact('subscriber'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $request->validate(['is_subscribed' => 'required|boolean']);

        $subscriber = NewsletterSubscriber::firstOrCreate(
            ['email' => $user->email],
            ['is_subscribed' => $request->boolean('is_subscribed')]
        );

        if ($subscriber->wasRecentlyCreated) {
            // Send confirmation email if newly subscribed
        } else {
            $subscriber->update(['is_subscribed' => $request->boolean('is_subscribed')]);
        }

        return back()->with('success', 'Newsletter preferences updated.');
    }
}