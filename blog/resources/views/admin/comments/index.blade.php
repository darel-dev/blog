@extends('layouts.admin')

@section('title', 'Moderate Comments')
@section('header-title', 'Moderate Comments')

@section('content')
    <h2 class="text-2xl font-semibold text-gray-800 mb-6">Comments</h2>

    <div class="flex space-x-4 mb-6 border-b border-gray-200">
        <a href="{{ route('admin.comments.index') }}" class="pb-3 px-4 text-sm font-medium {{ !request('status') || request('status') == 'pending' ? 'border-b-2 border-indigo-500 text-indigo-600' : 'text-gray-500 hover:text-gray-700'}}">
            Pending <span class="ml-1 bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full text-xs">{{ $counts['pending'] }}</span>
        </a>
        <a href="{{ route('admin.comments.index', ['status' => 'approved']) }}" class="pb-3 px-4 text-sm font-medium {{ request('status') == 'approved' ? 'border-b-2 border-indigo-500 text-indigo-600' : 'text-gray-500 hover:text-gray-700'}}">
            Approved <span class="ml-1 bg-green-100 text-green-600 px-2 py-0.5 rounded-full text-xs">{{ $counts['approved'] }}</span>
        </a>
        <a href="{{ route('admin.comments.index', ['status' => 'rejected']) }}" class="pb-3 px-4 text-sm font-medium {{ request('status') == 'rejected' ? 'border-b-2 border-indigo-500 text-indigo-600' : 'text-gray-500 hover:text-gray-700'}}">
            Rejected <span class="ml-1 bg-red-100 text-red-600 px-2 py-0.5 rounded-full text-xs">{{ $counts['rejected'] }}</span>
        </a>
        <a href="{{ route('admin.comments.index', ['status' => 'spam']) }}" class="pb-3 px-4 text-sm font-medium {{ request('status') == 'spam' ? 'border-b-2 border-indigo-500 text-indigo-600' : 'text-gray-500 hover:text-gray-700'}}">
            Spam <span class="ml-1 bg-yellow-100 text-yellow-600 px-2 py-0.5 rounded-full text-xs">{{ $counts['spam'] }}</span>
        </a>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="divide-y divide-gray-200">
            @forelse($comments as $comment)
                <div class="p-6 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                    <div class="flex-1">
                        <div class="flex items-center mb-2">
                            <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 mr-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">{{ $comment->user ? $comment->user->name : $comment->guest_name }}</p>
                                <p class="text-xs text-gray-500">On <a href="{{ route('post.show', $comment->post->slug) }}" class="text-indigo-600 hover:underline" target="_blank">{{ $comment->post->title }}</a> • {{ $comment->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 bg-gray-50 p-3 rounded-md">{{ $comment->body }}</p>
                    </div>
                    <div class="flex sm:flex-col gap-2 sm:w-32">
                        @if($comment->status != 'approved')
                        <form action="{{ route('admin.comments.updateStatus', [$comment, 'approved']) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white text-xs font-bold py-1.5 px-2 rounded transition">Approve</button>
                        </form>
                        @endif
                        @if($comment->status != 'rejected')
                        <form action="{{ route('admin.comments.updateStatus', [$comment, 'rejected']) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white text-xs font-bold py-1.5 px-2 rounded transition">Reject</button>
                        </form>
                        @endif
                        @if($comment->status != 'spam')
                        <form action="{{ route('admin.comments.updateStatus', [$comment, 'spam']) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-600 text-white text-xs font-bold py-1.5 px-2 rounded transition">Spam</button>
                        </form>
                        @endif
                        <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('Delete this comment permanently?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-gray-700 hover:bg-gray-800 text-white text-xs font-bold py-1.5 px-2 rounded transition">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center text-gray-500">No comments found in this category.</div>
            @endforelse
        </div>
        
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $comments->links() }}
        </div>
    </div>
@endsection