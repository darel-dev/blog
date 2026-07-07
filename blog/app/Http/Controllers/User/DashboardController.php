<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $postCount = $user->posts()->count();

        $commentCount = $user->comments()->count();
        
        $favoriteCount = $user->favorites()->count();

        return view('user.dashboard', compact('postCount', 'commentCount', 'favoriteCount'));
    }
}