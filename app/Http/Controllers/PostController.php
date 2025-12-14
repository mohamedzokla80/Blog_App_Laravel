<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;

class PostController extends Controller
{
    public function show(Post $post)
    {
        if (!$post->isPublished()) {
            abort(404);
        }

        $post->load(['user', 'category', 'comments']);
        $categories = Category::withCount('posts')->get();

        return view('posts.show', compact('post', 'categories'));
    }

    public function byCategory(Category $category)
    {
        $posts = Post::with(['user', 'category'])
                    ->where('category_id', $category->id)
                    ->published()
                    ->orderBy('published_at', 'desc')
                    ->paginate(10);
        
        $categories = Category::withCount('posts')->get();

        return view('posts.by-category', compact('posts', 'category', 'categories'));
    }
}
