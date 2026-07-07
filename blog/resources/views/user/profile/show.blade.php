@extends('layouts.user')

@section('title', 'My Profile')
@section('header-title', 'My Profile')

@section('content')
    <div class="bg-white rounded-lg shadow p-6 border border-gray-100 max-w-2xl mx-auto">
        <div class="flex items-center space-x-6 mb-6">
            <div class="h-20 w-20 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 text-2xl font-bold uppercase">
                {{ substr($user->name, 0, 1) }}
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h2>
                <p class="text-gray-500">@{{ $user->username }}</p>
                <p class="text-gray-500 text-sm">{{ $user->email }}</p>
            </div>
        </div>
        
        <div class="border-t border-gray-200 pt-4 grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500">Joined On</p>
                <p class="font-medium text-gray-800">{{ $user->created_at->format('M d, Y') }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Email Status</p>
                @if($user->hasVerifiedEmail())
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Verified</span>
                @else
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Unverified</span>
                @endif
            </div>
        </div>

        <div class="mt-6 flex justify-end">
            <a href="{{ route('user.profile.edit') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md transition duration-150">Edit Profile</a>
        </div>
    </div>
@endsection