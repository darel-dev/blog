@extends('layouts.admin')

@section('title', 'View Message')
@section('header-title', 'View Message')

@section('content')
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6">
            <a href="{{ route('admin.contact-messages.index') }}" class="text-indigo-600 hover:text-indigo-900 flex items-center text-sm">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to Inbox
            </a>
            <form action="{{ route('admin.contact-messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Delete this message?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-medium">Delete Message</button>
            </form>
        </div>

        <div class="mb-6 pb-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-800 mb-2">{{ $message->subject }}</h2>
            <div class="flex items-center text-sm text-gray-600">
                <div class="flex items-center mr-4">
                    <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 mr-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">{{ $message->name }}</p>
                        <p class="text-gray-500">{{ $message->email }}</p>
                    </div>
                </div>
                <span class="ml-auto text-gray-400">{{ $message->created_at->format('M d, Y h:i A') }}</span>
            </div>
        </div>

        <div class="prose max-w-none">
            <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $message->message }}</p>
        </div>

        <div class="mt-8 pt-6 border-t border-gray-200">
            <a href="mailto:{{ $message->email }}?subject=Re: {{ $message->subject }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md transition duration-150 inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                Reply via Email
            </a>
        </div>
    </div>
@endsection