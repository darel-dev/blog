@extends('layouts.public')

@section('title', 'Page Not Found')
@section('meta_description', 'The page you are looking for could not be found.')

@section('content')
    <div class="min-h-[60vh] flex items-center justify-center px-4 py-16">
        <div class="text-center">
            <p class="text-9xl font-extrabold text-indigo-600 mb-4">404</p>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-4">Page Not Found</h1>
            <p class="text-gray-600 dark:text-gray-300 mb-8 max-w-md mx-auto">Oops! The page you are looking for does not exist. It might have been moved or deleted.</p>
            <a href="{{ route('home') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-md transition duration-150 inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Back to Home
            </a>
        </div>
    </div>
@endsection