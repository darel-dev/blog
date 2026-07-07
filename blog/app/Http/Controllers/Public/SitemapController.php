<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $posts = Post::where('status', 'published')->where('published_at', '<=', now())->latest('published_at')->get();
        $categories = Category::all();
        $tags = Tag::all();

        return response()->view('sitemap', [
            'posts' => $posts,
            'categories' => $categories,
            'tags' => $tags
        ])->header('Content-Type', 'text/xml');
    }
}