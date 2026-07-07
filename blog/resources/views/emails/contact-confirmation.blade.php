<x-emails.layout>
    <h2 style="color: #1f2937; margin-top: 0;">Thank you for contacting us!</h2>
    <p>Hi {{ $data['name'] }},</p>
    <p>We have received your message regarding "<strong>{{ $data['subject'] }}</strong>". Our team will get back to you as soon as possible.</p>
    <p>Here is a copy of your message:</p>
    <blockquote style="border-left: 4px solid #e5e7eb; padding-left: 16px; color: #4b5563; margin: 20px 0;">
        {{ $data['message'] }}
    </blockquote>
    <p>If you didn't make this request, you can safely ignore this email.</p>
</x-emails.layout>