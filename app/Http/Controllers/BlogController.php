<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of published blogs on frontend.
     */
    public function index(Request $request)
    {
        $query = Blog::published();

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $blogs = $query->paginate(9)->withQueryString();
        $categories = Blog::published()->pluck('category')->unique()->filter()->values();
        $recentBlogs = Blog::published()->take(3)->get();
        $selectedCategory = $request->category ?? 'all';

        return view('blogs.index', compact('blogs', 'categories', 'selectedCategory', 'recentBlogs'));
    }

    /**
     * Display the specified blog article.
     */
    public function show(string $slug)
    {
        $blog = Blog::published()->where('slug', $slug)->firstOrFail();
        $relatedBlogs = Blog::published()
            ->where('id', '!=', $blog->id)
            ->where('category', $blog->category)
            ->take(3)
            ->get();

        if ($relatedBlogs->count() < 3) {
            $extra = Blog::published()
                ->where('id', '!=', $blog->id)
                ->whereNotIn('id', $relatedBlogs->pluck('id'))
                ->take(3 - $relatedBlogs->count())
                ->get();
            $relatedBlogs = $relatedBlogs->concat($extra);
        }

        return view('blogs.show', compact('blog', 'relatedBlogs'));
    }
}
