<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    private function checkAdminAccess()
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }
    }

    public function index()
    {
        $this->checkAdminAccess();
        $categories = Category::withCount('posts')->paginate(15);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $this->checkAdminAccess();
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $this->checkAdminAccess();
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $counter = 1;
        
        while (Category::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        Category::create([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.categories.index')
                        ->with('success', __('categories.created'));
    }

    public function show(Category $category)
    {
        $this->checkAdminAccess();
        $category->load('posts');
        return view('admin.categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        $this->checkAdminAccess();
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $this->checkAdminAccess();
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        if ($category->name !== $request->name) {
            $slug = Str::slug($request->name);
            $originalSlug = $slug;
            $counter = 1;
            
            while (Category::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }
            $category->slug = $slug;
        }

        $category->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.categories.index')
                        ->with('success', __('categories.updated'));
    }

    public function destroy(Category $category)
    {
        $this->checkAdminAccess();
        if ($category->posts()->count() > 0) {
            return back()->withErrors(['error' => __('categories.has_posts')]);
        }
        
        $category->delete();

        return redirect()->route('admin.categories.index')
                        ->with('success', __('categories.deleted'));
    }
}
