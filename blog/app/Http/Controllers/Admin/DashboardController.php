<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\Post;
use App\Models\Role;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPosts = Post::count();
        $publishedPosts = Post::where('status', 'published')->count();
        $draftPosts = Post::where('status', 'draft')->count();
        $categories = Category::count();
        $tags = Tag::count();
        $users = User::count();
        $comments = Comment::count();
        $subscribers = NewsletterSubscriber::count();
        $contactMessages = ContactMessage::count();
        $totalViews = DB::table('post_views')->count();

        // Chart Data: Last 6 Months
        $months = collect(range(0, 5))->map(function ($i) {
            return now()->subMonths(5 - $i)->format('M');
        });

        $monthlyPosts = collect(range(0, 5))->map(function ($i) {
            return Post::whereYear('created_at', now()->subMonths(5 - $i)->year)
                ->whereMonth('created_at', now()->subMonths(5 - $i)->month)
                ->count();
        });

        $monthlyViews = collect(range(0, 5))->map(function ($i) {
            return DB::table('post_views')
                ->whereYear('created_at', now()->subMonths(5 - $i)->year)
                ->whereMonth('created_at', now()->subMonths(5 - $i)->month)
                ->count();
        });

        $userRegistrations = collect(range(0, 5))->map(function ($i) {
            return User::whereYear('created_at', now()->subMonths(5 - $i)->year)
                ->whereMonth('created_at', now()->subMonths(5 - $i)->month)
                ->count();
        });

        // Popular Categories
        $popularCategories = Category::withCount('posts')->orderByDesc('posts_count')->take(5)->get();
        $catLabels = $popularCategories->pluck('name');
        $catData = $popularCategories->pluck('posts_count');

        return view('admin.dashboard', compact(
            'totalPosts', 'publishedPosts', 'draftPosts', 'categories', 
            'tags', 'users', 'comments', 'subscribers', 'contactMessages', 'totalViews',
            'months', 'monthlyPosts', 'monthlyViews', 'userRegistrations',
            'catLabels', 'catData'
        ));
    }
}