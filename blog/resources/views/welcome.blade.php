@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="text-center">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Welcome to {{ config('app.name') }}</h1>
        <p class="text-lg text-gray-600 mb-8">Your premium source for amazing articles and blogs.</p>
        @auth
            <p class="text-gray-800">You are logged in as {{ Auth::user()->name }}</p>
        @else
            <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700">Get Started</a>
        @endauth
    </div>
@endsection