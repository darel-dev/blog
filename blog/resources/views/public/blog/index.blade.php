@extends('layouts.public')

@section('title', 'Blog')
@section('meta_description', 'Browse all our latest articles and posts.')

@section('content')
    <div class="bg-gray-100 dark:bg-gray-900 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header & Search -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-8 space-y-4 md:space-y-0">
                <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white">The Blog</h1>
                <form action="{{ route('blog.index') }}" method="GET" class="w-full md:w-64 relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search articles..." class="w-full pl-10 pr-4 py-2 rounded-full border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <div class="absolute left-3 top-2.5 text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                
                <!-- Posts List -->
                <div class="lg:col-span-3">
                    <!-- Filter & Sort Bar -->
                    <div class="flex flex-wrap items-center justify-between mb-6 bg-white dark:bg-gray-800 p-4 rounded-xl shadow-sm">
                        <div class="flex flex-wrap gap-2 mb-2 sm:mb-0">
                            <a href="{{ route('blog.index') }}" class="px-3 py-1 rounded-full text-sm font-medium {{ !request('sort') || request('sort') == 'latest' ? 'bg-indigo-600 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300' }}">Latest</a>
                            <a href="{{ route('blog.index', array_merge(request()->except('sort'), ['sort' => 'oldest'])) }}" class="px-3 py-1 rounded-full text-sm font-medium {{ request('sort') == 'oldest' ? 'bg-indigo-600 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300' }}">Oldest</a>
                            <a href="{{ route('blog.index', array_merge(request()->except('sort'), ['sort' => 'most_viewed'])) }}" class="px-3 py-1 rounded-full text-sm font-medium {{ request('sort') == 'most_viewed' ? 'bg-indigo-600 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300' }}">Most Viewed</a>
                            <a href="{{ route('blog.index', array_merge(request()->except('sort'), ['sort' => 'most_commented'])) }}" class="px-3 py-1 rounded-full text-sm font-medium {{ request('sort') == 'most_commented' ? 'bg-indigo-600 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300' }}">Most Commented</a>
                        </div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $posts->total() }} Articles Found</p>
                    </div>

                    <!-- Posts Grid -->
                    @if($posts->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($posts as $post)
                            <article class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden hover:shadow-lg transition duration-300 group flex flex-col">
                                <a href="{{ route('post.show', $post->slug) }}" class="block overflow-hidden">
                                    <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Post Image" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                                </a>
                                <div class="p-5 flex flex-col flex-grow">
                                    <div class="flex items-center text-xs text-gray-500 dark:text-gray-400 mb-2">
                                        <span class="bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300 px-2 py-1 rounded-full font-medium">{{ $post->category->name }}</span>
                                        <span class="mx-2">•</span>
                                        <span>{{ $post->published_at->format('M d, Y') }}</span>
                                    </div>
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2 line-clamp-2">
                                        <a href="{{ route('post.show', $post->slug) }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition">{{ $post->title }}</a>
                                    </h3>
                                    <p class="text-gray-600 dark:text-gray-300 text-sm line-clamp-3 mb-4 flex-grow">{{ $post->excerpt }}</p>
                                    <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-100 dark:border-gray-700">
                                        <div class="flex items-center">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($post->user->name) }}&background=random" alt="Author" class="w-7 h-7 rounded-full mr-2">
                                            <span class="text-xs text-gray-700 dark:text-gray-300">{{ $post->user->name }}</span>
                                        </div>
                                        <span class="text-xs text-gray-500 dark:text-gray-400 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            {{ $post->reading_time }} min
                                        </span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $posts->links() }}
                    </div>
                    @else
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-12 text-center shadow-sm">
                        <p class="text-gray-500 dark:text-gray-400">No posts found matching your criteria.</p>
                    </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <aside class="lg:col-span-1 space-y-8">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Categories</h3>
                        <ul class="space-y-2">
                            @foreach($categories as $category)
                                <li>
                                    <a href="{{ route('blog.index', ['category' => $category->slug]) }}" class="flex justify-between items-center text-gray-600 dark:text-gray-300 hover:text-indigo-600 transition py-1">
                                        <span>{{ $category->name }}</span>
                                        <span class="text-xs bg-gray-100 dark:bg-gray-700 px-2 py-0.5 rounded-full">{{ $category->posts_count }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Tags</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($tags as $tag)
                                <a href="{{ route('blog.index', ['tag' => $tag->slug]) }}" class="px-3 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-full text-xs font-medium hover:bg-indigo-100 hover:text-indigo-700 transition">{{ $tag->name }}</a>
                            @endforeach
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
@endsection