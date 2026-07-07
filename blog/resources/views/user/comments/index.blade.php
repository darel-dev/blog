@extends('layouts.user')

@section('title', 'My Comments')
@section('header-title', 'My Comments')

@section('content')
    <div class="bg-white rounded-lg shadow p-6 border border-gray-100">
        <h2 class="text-xl font-bold text-gray-800 mb-6">My Comments</h2>

        @if($comments->count() > 0)
            <div class="space-y-4">
                @foreach($comments as $comment)
                    <div class="border-b border-gray-100 pb-4">
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-sm text-gray-500">On: <strong class="text-gray-700">{{ $comment->post->title }}</strong></span>
                            <span class="text-xs px-2 py-1 rounded {{ $comment->status == 'approved' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">{{ ucfirst($comment->status) }}</span>
                        </div>
                        <p class="text-gray-700 mb-2">{{ $comment->body }}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                            <form action="{{ route('user.comments.destroy', $comment) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-medium">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">
                {{ $comments->withQueryString()->links() }}
            </div>
        @else
            <p class="text-gray-500 text-center py-6">You have not made any comments yet.</p>
        @endif
    </div>
@endsection