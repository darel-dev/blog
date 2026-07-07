<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;

use App\Models\Category;

use App\Models\Post;

use App\Models\Tag;

use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with('user', 'category')->where('status', 'published')->where('published_at', '<=', now());

        // Search
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('body', 'like', '%' . $request->search . '%');
        }

        // Category Filter
    $categories = Category::withCount(['posts' => function ($query) {
    $query->where('status', 'published')->where('published_at', '<=', now());
}])->having('posts_count', '>', 0)->get();

        // Tag Filter
     $tags = Tag::withCount(['posts' => function ($query) {
    $query->where('status', 'published')->where('published_at', '<=', now());
}])->having('posts_count', '>', 0)->get();
        // Sorting
        switch ($request->get('sort', 'latest')) {
            case 'oldest':
                $query->oldest('published_at');
                break;
            case 'most_viewed':
                $query->withCount('views')->orderByDesc('views_count');
                break;
            case 'most_commented':
                $query->withCount('comments')->orderByDesc('comments_count');
                break;
            default:
                $query->latest('published_at');
                break;
        }

        $posts = $query->paginate(9)->withQueryString();
        $categories = Category::has('posts')->get();
        $tags = Tag::has('posts')->get();

        return view('public.blog.index', compact('posts', 'categories', 'tags'));
    }
}