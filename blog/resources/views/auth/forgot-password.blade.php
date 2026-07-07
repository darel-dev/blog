@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
    <h2 class="text-2xl font-semibold text-gray-800 mb-6 text-center">Reset Password</h2>
    <p class="text-gray-600 mb-6 text-center text-sm">Enter your email address and we will send you a link to reset your password.</p>

    <form action="{{ route('password.email') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('email') border-red-500 @enderror" required autofocus>
            @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 w-full transition duration-150">
            Send Password Reset Link
        </button>
    </form>

    <p class="text-center text-gray-600 text-sm mt-6">
        Remember your password? <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-800 font-semibold">Login here</a>
    </p>
@endsection