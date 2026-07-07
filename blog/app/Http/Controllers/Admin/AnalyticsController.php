<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Role;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function index()
    {
        $mostViewedPosts = Post::withCount('views')->orderByDesc('views_count')->take(10)->get();
        $mostCommentedPosts = Post::withCount('comments')->orderByDesc('comments_count')->take(10)->get();
        $rolesDistribution = Role::withCount('users')->get();

        return view('admin.analytics.index', compact('mostViewedPosts', 'mostCommentedPosts', 'rolesDistribution'));
    }
}