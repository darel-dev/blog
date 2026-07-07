<x-emails.layout>
    <h2 style="color: #1f2937; margin-top: 0;">Reset Password Notification</h2>
    <p>Hello {{ $user->name }},</p>
    <p>You are receiving this email because we received a password reset request for your account. This password reset link will expire in 60 minutes.</p>
    <a href="{{ $url }}" class="button">Reset Password</a>
    <p style="margin-top: 30px; font-size: 14px; color: #6b7280;">If you did not request a password reset, no further action is required.</p>
</x-emails.layout>