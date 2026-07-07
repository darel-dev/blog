<x-emails.layout>
    <h2 style="color: #1f2937; margin-top: 0;">Subscription Confirmed!</h2>
    <p>Thank you for subscribing to the {{ config('app.name') }} newsletter!</p>
    <p>You will now receive our latest posts and updates directly to your inbox.</p>
    <p>If you ever wish to unsubscribe, you can do so by clicking the button below.</p>
    <a href="{{ $url }}" class="button">Unsubscribe</a>
</x-emails.layout>