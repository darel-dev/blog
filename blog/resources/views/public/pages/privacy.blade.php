@extends('layouts.public')

@section('title', 'Privacy Policy')
@section('meta_description', 'Read our privacy policy to understand how we handle and protect your data.')

@section('content')
    <div class="bg-white dark:bg-gray-900 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white mb-6">Privacy Policy</h1>
            <div class="prose dark:prose-invert max-w-none text-gray-600 dark:text-gray-300 leading-relaxed space-y-4">
                <p>At {{ config('app.name') }}, we respect your privacy and are committed to protecting your personal data. This privacy policy explains how we collect, use, and safeguard your information when you visit our website.</p>
                <h3 class="text-xl font-bold text-gray-800 dark:text-white">Information We Collect</h3>
                <p>We may collect personal information such as your name and email address when you register for an account, subscribe to our newsletter, or contact us via our contact form.</p>
                <h3 class="text-xl font-bold text-gray-800 dark:text-white">How We Use Your Information</h3>
                <p>Your information is used to provide and improve our services, communicate with you about updates and announcements, and respond to your inquiries.</p>
                <p>By using our site, you consent to our privacy policy.</p>
            </div>
        </div>
    </div>
@endsection