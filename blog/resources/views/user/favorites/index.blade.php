@extends('layouts.user')

@section('title', 'Favorite Posts')
@section('header-title', 'Favorite Posts')

@section('content')
    <div class="bg-white rounded-lg shadow p-6 border border-gray-100">
        <h2 class="text-xl font-bold text-gray-800 mb-6">My Favorite Posts</h2>

        @if($posts->count() > 0)
            <div class="space-y-4">
                @foreach($posts as $post)
                    <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                        <div>
                            <a href="#" class="text-lg font-medium text-indigo-600 hover:text-indigo-800">{{ $post->title }}</a>
                            <p class="text-sm text-gray-500">Favorited on: {{ $post->pivot->created_at->format('M d, Y') }}</p>
                        </div>
                        <form action="{{ route('user.favorites.destroy', $post) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-medium">Remove</button>
                        </form>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">
                {{ $posts->withQueryString()->links() }}
            </div>
        @else
            <p class="text-gray-500 text-center py-6">You have no favorite posts yet.</p>
        @endif
    </div>
@endsection