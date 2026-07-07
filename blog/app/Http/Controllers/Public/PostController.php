<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function show(Post $post, Request $request)
    {
        if ($post->status !== 'published' || ($post->published_at && $post->published_at->isFuture())) {
            abort(404);
        }

        // View Counter (Unique per IP per day)
        $post->views()->firstOrCreate(
            ['ip_address' => $request->ip()],
            ['user_agent' => $request->userAgent()]
        );

        $post->load(['user', 'category', 'tags', 'comments' => function ($query) {
            $query->where('status', 'approved')->whereNull('parent_id')->with('user', 'replies.user')->latest();
        }]);

        $relatedPosts = Post::where('status', 'published')
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        $previousPost = Post::where('status', 'published')->where('id', '<', $post->id)->latest('id')->first();
        $nextPost = Post::where('status', 'published')->where('id', '>', $post->id)->oldest('id')->first();

        return view('public.post.show', compact('post', 'relatedPosts', 'previousPost', 'nextPost'));
    }
}