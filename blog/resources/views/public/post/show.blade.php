@extends('layouts.public')

@section('title', $post->seo_title ?? $post->title)
@section('meta_description', $post->seo_description ?? $post->excerpt)
@section('og_image', $post->featured_image ? url($post->featured_image) : asset('img/default-og.jpg'))
@section('og_type', 'article')

@section('content')
    <!-- ... existing content ... -->
    <article class="bg-white dark:bg-gray-900">
        <!-- Header -->
        <header class="mb-8">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
                <nav class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                    <a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a> > 
                    <a href="{{ route('blog.index') }}" class="hover:text-indigo-600">Blog</a> > 
                    <a href="{{ route('blog.index', ['category' => $post->category->slug]) }}" class="hover:text-indigo-600">{{ $post->category->name }}</a>
                </nav>
                <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-white leading-tight mb-4">{{ $post->title }}</h1>
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div class="flex items-center">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($post->user->name) }}&background=random" alt="Author" class="w-10 h-10 rounded-full mr-3">
                        <div>
                            <p class="font-semibold text-gray-800 dark:text-gray-200 text-sm">{{ $post->user->name }}</p>
                            <p class="text-gray-500 dark:text-gray-400 text-xs">Published on {{ $post->published_at->format('M d, Y') }} • {{ $post->reading_time }} min read</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4 text-gray-500 dark:text-gray-400 text-sm">
                        <span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg> {{ $post->views->count() }} Views</span>
                        
                        @auth
                        <button id="favorite-btn" data-post="{{ $post->id }}" class="flex items-center hover:text-red-500 transition focus:outline-none">
                            <svg class="w-4 h-4 mr-1 @if(auth()->user()->favoritePosts()->where('post_id', $post->id)->exists()) text-red-500 fill-current @endif" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            <span id="fav-text">Favorite</span>
                        </button>
                        @endauth
                    </div>
                </div>
            </div>
        </header>

        <!-- Featured Image -->
        @if($post->featured_image)
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mb-8">
            <img src="{{ $post->featured_image }}" alt="{{ $post->title }}" class="w-full h-96 object-cover rounded-xl shadow-lg">
        </div>
        @endif

        <!-- Content -->
       
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="prose prose-lg dark:prose-invert max-w-none text-gray-700 dark:text-gray-300 leading-relaxed">
        {{-- Using nl2br and e() ensures plain text is safely escaped and formatted, preventing XSS --}}
        {!! nl2br(e($post->body)) !!}
    </div>
    <!-- ... rest of the view ... -->
    </article>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const favBtn = document.getElementById('favorite-btn');
            if (favBtn) {
                favBtn.addEventListener('click', function() {
                    const postId = this.dataset.post;
                    fetch(`/posts/${postId}/favorite`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => {
                        if (res.status === 401) {
                            alert('Please login to favorite posts.');
                            window.location.href = '{{ route("login") }}';
                            return;
                        }
                        return res.json();
                    })
                    .then(data => {
                        if (data) {
                            const svg = favBtn.querySelector('svg');
                            if (data.status) {
                                svg.classList.add('text-red-500', 'fill-current');
                            } else {
                                svg.classList.remove('text-red-500', 'fill-current');
                            }
                        }
                    })
                    .catch(error => console.error('Error:', error));
                });
            }
        });
    </script>
@endsection