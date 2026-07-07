@extends('layouts.public')

@section('title', 'Terms & Conditions')
@section('meta_description', 'Review the terms and conditions for using our website and services.')

@section('content')
    <div class="bg-white dark:bg-gray-900 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white mb-6">Terms &amp; Conditions</h1>
            <div class="prose dark:prose-invert max-w-none text-gray-600 dark:text-gray-300 leading-relaxed space-y-4">
                <p>Welcome to {{ config('app.name') }}. By accessing or using our website, you agree to be bound by these terms and conditions. Please read them carefully.</p>
                <h3 class="text-xl font-bold text-gray-800 dark:text-white">Use of Content</h3>
                <p>All content provided on this blog is for informational purposes only. You may not reproduce, distribute, or use the content without prior written permission from the authors.</p>
                <h3 class="text-xl font-bold text-gray-800 dark:text-white">User Conduct</h3>
                <p>When interacting with our site (e.g., leaving comments), you agree not to post abusive, defamatory, or inappropriate content. We reserve the right to remove any content that violates our community guidelines.</p>
                <p>If you have any questions about these terms, please contact us.</p>
            </div>
        </div>
    </div>
@endsection