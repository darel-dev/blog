<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

use App\Models\Post;

use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index()
    {
        $posts = auth()->user()->favoritePosts()->where('status', 'published')->latest()->paginate(10);

        return view('user.favorites.index', compact('posts'));
    }

    public function destroy(Post $post)
    {
        auth()->user()->favoritePosts()->detach($post->id);
        
        return back()->with('success', 'Post removed from favorites.');
    }
}