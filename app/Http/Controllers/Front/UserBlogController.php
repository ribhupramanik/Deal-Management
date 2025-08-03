<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;

class UserBlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::orderBy('created_at', 'desc')->get();
        return view('safurns-html.html.blogs', compact('blogs'));
    }

    public function show($id)
    {
        $blog = Blog::with('creator')->findOrFail($id);

        // Fetch 5 latest blogs (excluding current one) for sidebar
        $recentBlogs = Blog::where('id', '!=', $id)
            ->latest()
            ->take(5)
            ->get();

        return view('safurns-html.html.blog-details', compact('blog', 'recentBlogs'));
    }
}
