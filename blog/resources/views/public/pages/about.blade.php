@extends('layouts.public')

@section('title', 'About Us')
@section('meta_description', 'Learn more about our team and our mission to provide amazing content.')

@section('content')
    <div class="bg-white dark:bg-gray-900 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white mb-6">About Us</h1>
            <div class="prose dark:prose-invert max-w-none text-gray-600 dark:text-gray-300 leading-relaxed space-y-4">
                <p>Welcome to {{ config('app.name') }}, your premier destination for high-quality articles, insightful tutorials, and engaging stories. We are passionate about sharing knowledge and connecting with readers like you.</p>
                <p>Our team of dedicated writers and contributors work tirelessly to bring you the latest trends, deep dives into technology, and practical advice that you can apply in your daily life and career.</p>
                <p>Whether you're here to learn something new, stay updated with the industry, or simply read a good story, we're thrilled to have you. Thank you for being a part of our community.</p>
            </div>
        </div>
    </div>
@endsection