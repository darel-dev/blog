@extends('layouts.admin')

@section('title', 'Analytics')
@section('header-title', 'Analytics & Insights')

@section('content')
    <h2 class="text-2xl font-semibold text-gray-800 mb-6">Detailed Analytics</h2>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Most Viewed Posts -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                Top 10 Most Viewed Posts
            </h3>
            <ul class="divide-y divide-gray-100">
                @forelse($mostViewedPosts as $index => $post)
                    <li class="py-3 flex justify-between items-center">
                        <div class="flex items-center min-w-0">
                            <span class="text-sm font-medium text-gray-500 w-6">{{ $index + 1 }}.</span>
                            <a href="{{ route('admin.posts.edit', $post) }}" class="text-sm font-medium text-gray-800 hover:text-indigo-600 truncate">{{ $post->title }}</a>
                        </div>
                        <span class="ml-4 text-xs font-semibold bg-indigo-100 text-indigo-800 px-2 py-1 rounded-full whitespace-nowrap">{{ $post->views_count }} Views</span>
                    </li>
                @empty
                    <li class="py-4 text-center text-sm text-gray-500">No data available.</li>
                @endforelse
            </ul>
        </div>

        <!-- Most Commented Posts -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                Top 10 Most Commented Posts
            </h3>
            <ul class="divide-y divide-gray-100">
                @forelse($mostCommentedPosts as $index => $post)
                    <li class="py-3 flex justify-between items-center">
                        <div class="flex items-center min-w-0">
                            <span class="text-sm font-medium text-gray-500 w-6">{{ $index + 1 }}.</span>
                            <a href="{{ route('admin.posts.edit', $post) }}" class="text-sm font-medium text-gray-800 hover:text-indigo-600 truncate">{{ $post->title }}</a>
                        </div>
                        <span class="ml-4 text-xs font-semibold bg-green-100 text-green-800 px-2 py-1 rounded-full whitespace-nowrap">{{ $post->comments_count }} Comments</span>
                    </li>
                @empty
                    <li class="py-4 text-center text-sm text-gray-500">No data available.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <!-- User Roles Distribution -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">User Roles Distribution</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($rolesDistribution as $role)
                <div class="bg-gray-50 border border-gray-100 rounded-lg p-4 text-center">
                    <p class="text-3xl font-extrabold text-indigo-600">{{ $role->users_count }}</p>
                    <p class="text-sm font-medium text-gray-600 mt-1">{{ $role->name }}s</p>
                </div>
            @endforeach
        </div>
    </div>
@endsection