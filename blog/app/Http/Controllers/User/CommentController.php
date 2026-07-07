<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

use App\Models\Comment;

use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index()
    {
        $comments = auth()->user()->comments()->with('post')->latest()->paginate(10);
        
        return view('user.comments.index', compact('comments'));
    }

    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);
        
        $comment->delete();

        return back()->with('success', 'Comment deleted successfully.');
    }
}