<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;
use App\Models\Comment;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Check if user is admin
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        $totalPosts = Post::count();
        $totalCategories = Category::count();
        $totalComments = Comment::count();
        $totalUsers = User::count();

        $recentPosts = Post::with(['user', 'comments'])->latest()->take(5)->get();
        $recentComments = Comment::with('post')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalPosts',
            'totalCategories',
            'totalComments',
            'totalUsers',
            'recentPosts',
            'recentComments'
        ));
    }
}
