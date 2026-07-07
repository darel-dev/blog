<x-emails.layout>
    <h2 style="color: #1f2937; margin-top: 0;">Email Address Changed</h2>
    <p>Hello {{ $user->name }},</p>
    <p>This is a confirmation that the email address associated with your account has been changed.</p>
    <p><strong>Old Email:</strong> {{ $oldEmail }}</p>
    <p><strong>New Email:</strong> {{ $user->email }}</p>
    <p>Since your email has changed, you will need to verify your new email address. A verification link has been sent to your new email address.</p>
    <p>If you did not make this change, please contact our support team immediately.</p>
</x-emails.layout>