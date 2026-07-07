<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\CommentStoreRequest;
use App\Models\Comment;
use App\Models\Post;

class CommentController extends Controller
{
    public function store(CommentStoreRequest $request, Post $post)
    {
        $data = $request->validated();
        
        if (auth()->check()) {
            $data['user_id'] = auth()->id();
            $data['status'] = 'approved'; // Auto-approve for logged-in users
        } else {
            $data['status'] = 'pending'; // Require moderation for guests
        }

        $comment = $post->comments()->create($data);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Comment added successfully!', 'comment' => $comment], 201);
        }

        return back()->with('success', auth()->check() ? 'Comment posted successfully!' : 'Your comment has been submitted and is awaiting approval.');
    }
}