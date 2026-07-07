<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('public.pages.about');
    }

    public function privacy()
    {
        return view('public.pages.privacy');
    }

    public function terms()
    {
        return view('public.pages.terms');
    }
}