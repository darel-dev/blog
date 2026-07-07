@extends('layouts.public')

@section('title', 'Home')
@section('meta_description', 'Welcome to ' . config('app.name') . '. Your premium source for amazing articles and blogs.')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-indigo-600 to-purple-700 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold mb-6 animate-fade-in-down">Welcome to {{ config('app.name') }}</h1>
            <p class="text-lg md:text-xl text-indigo-100 max-w-2xl mx-auto mb-8">Discover amazing articles, tutorials, and stories written by top authors. Stay informed and inspired.</p>
            <a href="#featured-posts" class="bg-white text-indigo-600 px-8 py-3 rounded-full font-bold hover:bg-indigo-50 transition shadow-lg">Explore Posts</a>
        </div>
    </section>

    <!-- Featured Posts -->
    @if($featuredPosts->count() > 0)
    <section id="featured-posts" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-8 flex items-center">
            <span class="bg-indigo-600 w-1.5 h-8 mr-3 rounded-full"></span>
            Featured Posts
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($featuredPosts as $post)
                <article class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-shadow duration-300 group">
                    <a href="#" class="block overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1517842645767-c639042777db?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Featured Image" class="w-full h-56 object-cover group-hover:scale-105 transition-transform duration-300">
                    </a>
                    <div class="p-6">
                        <div class="flex items-center text-xs text-gray-500 dark:text-gray-400 mb-3">
                            <span class="bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300 px-2 py-1 rounded-full font-medium">{{ $post->category->name }}</span>
                            <span class="mx-2">•</span>
                            <span>{{ $post->published_at->diffForHumans() }}</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 line-clamp-2">
                            <a href="#" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition">{{ $post->title }}</a>
                        </h3>
                        <p class="text-gray-600 dark:text-gray-300 text-sm line-clamp-3 mb-4">{{ $post->excerpt }}</p>
                        <div class="flex items-center">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($post->user->name) }}&background=random" alt="Author" class="w-8 h-8 rounded-full mr-2">
                            <span class="text-sm text-gray-700 dark:text-gray-300">{{ $post->user->name }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Main Content Grid -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            <!-- Latest Posts -->
            <div class="lg:col-span-2">
                <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-8 flex items-center">
                    <span class="bg-indigo-600 w-1.5 h-8 mr-3 rounded-full"></span>
                    Latest Posts
                </h2>
                <div class="space-y-8">
                    @foreach($latestPosts as $post)
                        <article class="flex flex-col sm:flex-row bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden hover:shadow-lg transition duration-300">
                            <a href="#" class="sm:w-1/3 block overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Post Image" class="w-full h-48 sm:h-full object-cover hover:scale-105 transition-transform duration-300">
                            </a>
                            <div class="p-6 sm:w-2/3">
                                <div class="flex items-center text-xs text-gray-500 dark:text-gray-400 mb-2">
                                    <span class="bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300 px-2 py-1 rounded-full font-medium">{{ $post->category->name }}</span>
                                    <span class="mx-2">•</span>
                                    <span>{{ $post->published_at->format('M d, Y') }}</span>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">
                                    <a href="#" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition">{{ $post->title }}</a>
                                </h3>
                                <p class="text-gray-600 dark:text-gray-300 text-sm line-clamp-2 mb-4">{{ $post->excerpt }}</p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($post->user->name) }}&background=random" alt="Author" class="w-8 h-8 rounded-full mr-2">
                                        <span class="text-sm text-gray-700 dark:text-gray-300">{{ $post->user->name }}</span>
                                    </div>
                                    <span class="text-sm text-gray-500 dark:text-gray-400 flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        {{ $post->reading_time }} min read
                                    </span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <!-- Sidebar -->
            <aside class="space-y-10">
                
                <!-- Trending Posts -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md">
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-6 flex items-center">
                        <svg class="w-6 h-6 text-indigo-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.24 17 7.343 19 13 17.657 18.657 17.657 18.657z"></path></svg>
                        Trending This Week
                    </h3>
                    <ul class="space-y-4">
                        @foreach($trendingPosts as $index => $post)
                            <li class="flex items-start group">
                                <span class="text-2xl font-extrabold text-indigo-200 dark:text-indigo-900 mr-4 w-8">{{ $index + 1 }}</span>
                                <div>
                                    <h4 class="text-sm font-semibold text-gray-800 dark:text-gray-200 line-clamp-2 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition">
                                        <a href="#">{{ $post->title }}</a>
                                    </h4>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $post->views_count }} views this week</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Popular Categories -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md">
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-6 flex items-center">
                        <svg class="w-6 h-6 text-indigo-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        Popular Categories
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($popularCategories as $category)
                            <a href="#" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-full text-sm font-medium hover:bg-indigo-100 hover:text-indigo-700 dark:hover:bg-indigo-900 dark:hover:text-indigo-300 transition">
                                {{ $category->name }} <span class="text-xs">({{ $category->posts_count }})</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Popular Posts -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md">
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-6 flex items-center">
                        <svg class="w-6 h-6 text-indigo-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        Most Viewed
                    </h3>
                    <ul class="space-y-4">
                        @foreach($popularPosts as $post)
                            <li class="flex items-start group">
                                <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Thumb" class="w-16 h-16 object-cover rounded-md mr-4">
                                <div>
                                    <h4 class="text-sm font-semibold text-gray-800 dark:text-gray-200 line-clamp-2 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition">
                                        <a href="#">{{ $post->title }}</a>
                                    </h4>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $post->views_count }} total views</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Recent Comments -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md">
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-6 flex items-center">
                        <svg class="w-6 h-6 text-indigo-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        Recent Comments
                    </h3>
                    <ul class="space-y-4">
                        @foreach($recentComments as $comment)
                            <li class="text-sm border-b border-gray-100 dark:border-gray-700 pb-4 last:border-0 last:pb-0">
                                <p class="text-gray-600 dark:text-gray-300 line-clamp-2">{{ $comment->body }}</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    by <strong class="text-gray-700 dark:text-gray-200">{{ $comment->user ? $comment->user->name : $comment->guest_name }}</strong> on 
                                    <a href="#" class="text-indigo-600 hover:underline">{{ $comment->post->title }}</a>
                                </p>
                            </li>
                        @endforeach
                    </ul>
                </div>

            </aside>
        </div>
    </section>
@endsection