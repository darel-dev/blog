@extends('layouts.auth')

@section('title', 'Verify Email')

@section('content')
    <h2 class="text-2xl font-semibold text-gray-800 mb-6 text-center">Verify your email</h2>

    <p class="text-gray-700 mb-6 text-center">Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.</p>

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <div class="flex items-center justify-between">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 w-full transition duration-150">
                Resend Verification Email
            </button>
        </div>
    </form>
@endsection