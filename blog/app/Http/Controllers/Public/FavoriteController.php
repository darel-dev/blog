<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function toggle(Request $request, Post $post)
    {
        if (!auth()->check()) {
            return response()->json(['message' => 'You must be logged in to favorite a post.'], 401);
        }

        $user = $request->user();

        if ($user->favoritePosts()->where('post_id', $post->id)->exists()) {
            $user->favoritePosts()->detach($post->id);
            $status = false;
            $message = 'Removed from favorites.';
        } else {
            $user->favoritePosts()->attach($post->id);
            $status = true;
            $message = 'Added to favorites.';
        }

        return response()->json(['status' => $status, 'message' => $message]);
    }
}