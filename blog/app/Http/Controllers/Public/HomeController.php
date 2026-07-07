<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredPosts = Post::with('user', 'category')
            ->where('status', 'published')
            ->where('is_featured', true)
            ->latest('published_at')
            ->take(3)
            ->get();

        $latestPosts = Post::with('user', 'category')
            ->where('status', 'published')
            ->latest('published_at')
            ->take(6)
            ->get();

        $trendingPosts = Post::with('user')
            ->where('status', 'published')
            ->withCount(['views' => function ($query) {
                $query->where('created_at', '>=', now()->subDays(7));
            }])
            ->orderByDesc('views_count')
            ->take(5)
            ->get();

        $popularPosts = Post::with('user')
            ->where('status', 'published')
            ->withCount('views')
            ->orderByDesc('views_count')
            ->take(5)
            ->get();

        $popularCategories = Category::withCount(['posts' => function ($query) {
                $query->where('status', 'published');
            }])
            ->orderByDesc('posts_count')
            ->take(6)
            ->get();

        $recentComments = Comment::with('post', 'user')
            ->where('status', 'approved')
            ->latest()
            ->take(5)
            ->get();

        return view('public.home', compact(
            'featuredPosts', 'latestPosts', 'trendingPosts', 
            'popularPosts', 'popularCategories', 'recentComments'
        ));
    }
}