<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use App\Notifications\NewsletterSubscriptionNotification;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', Rule::unique('newsletter_subscribers', 'email')]
        ]);

        $subscriber = NewsletterSubscriber::create($validated);
        $subscriber->notify(new NewsletterSubscriptionNotification());

        return back()->with('success', 'You have successfully subscribed to our newsletter!');
    }

    public function unsubscribe($token)
    {
        $subscriber = NewsletterSubscriber::where('token', $token)->firstOrFail();
        $subscriber->update(['is_subscribed' => false]);

        return redirect()->route('home')->with('success', 'You have successfully unsubscribed from our newsletter.');
    }
}