<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with(['user', 'category'])
                    ->published()
                    ->orderBy('published_at', 'desc');

        if ($request->has('category') && $request->category) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $posts = $query->paginate(10);
        $categories = Category::withCount('posts')->get();

        return view('home', compact('posts', 'categories'));
    }
}
