<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminBlogController extends Controller
{
    /**
     * Display a listing of the blogs in admin panel.
     */
    public function index(Request $request)
    {
        $query = Blog::query()->latest();

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $blogs = $query->paginate(12)->withQueryString();
        $categories = Blog::pluck('category')->unique()->filter()->values();
        $totalBlogs = Blog::count();
        $publishedCount = Blog::where('status', 'published')->count();
        $draftCount = Blog::where('status', 'draft')->count();

        return view('admin.blogs.index', compact(
            'blogs',
            'categories',
            'totalBlogs',
            'publishedCount',
            'draftCount'
        ));
    }

    /**
     * Show the form for creating a new blog post.
     */
    public function create()
    {
        return view('admin.blogs.create');
    }

    /**
     * Store a newly created blog in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'author_name' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:published,draft'],
            'read_time' => ['nullable', 'string', 'max:50'],
            'featured_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif,svg', 'max:5120'],
            'image_url' => ['nullable', 'url', 'max:500'],
        ]);

        $slug = Str::slug($validated['title']);
        $originalSlug = $slug;
        $counter = 1;
        while (Blog::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        $imagePath = null;
        if ($request->hasFile('featured_image')) {
            $imagePath = $request->file('featured_image')->store('blogs', 'public');
        } elseif (!empty($validated['image_url'])) {
            $imagePath = $validated['image_url'];
        }

        $readTime = !empty($validated['read_time']) ? $validated['read_time'] : (ceil(str_word_count(strip_tags($validated['content'])) / 200) . ' min read');

        Blog::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'excerpt' => !empty($validated['excerpt']) ? $validated['excerpt'] : Str::limit(strip_tags($validated['content']), 150),
            'content' => $validated['content'],
            'featured_image' => $imagePath,
            'author_name' => !empty($validated['author_name']) ? $validated['author_name'] : 'CodeKrupa Team',
            'status' => $validated['status'],
            'read_time' => $readTime,
            'published_at' => $validated['status'] === 'published' ? now() : null,
        ]);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post created successfully!');
    }

    /**
     * Show the form for editing the specified blog post.
     */
    public function edit(Blog $blog)
    {
        return view('admin.blogs.edit', compact('blog'));
    }

    /**
     * Update the specified blog in storage.
     */
    public function update(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'author_name' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:published,draft'],
            'read_time' => ['nullable', 'string', 'max:50'],
            'featured_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif,svg', 'max:5120'],
            'image_url' => ['nullable', 'url', 'max:500'],
        ]);

        if ($validated['title'] !== $blog->title) {
            $slug = Str::slug($validated['title']);
            $originalSlug = $slug;
            $counter = 1;
            while (Blog::where('slug', $slug)->where('id', '!=', $blog->id)->exists()) {
                $slug = $originalSlug . '-' . $counter++;
            }
            $blog->slug = $slug;
        }

        if ($request->hasFile('featured_image')) {
            if ($blog->featured_image && !Str::startsWith($blog->featured_image, ['http://', 'https://'])) {
                Storage::disk('public')->delete($blog->featured_image);
            }
            $blog->featured_image = $request->file('featured_image')->store('blogs', 'public');
        } elseif (!empty($validated['image_url'])) {
            $blog->featured_image = $validated['image_url'];
        }

        $readTime = !empty($validated['read_time']) ? $validated['read_time'] : (ceil(str_word_count(strip_tags($validated['content'])) / 200) . ' min read');

        $blog->title = $validated['title'];
        $blog->category = $validated['category'];
        $blog->excerpt = !empty($validated['excerpt']) ? $validated['excerpt'] : Str::limit(strip_tags($validated['content']), 150);
        $blog->content = $validated['content'];
        $blog->author_name = !empty($validated['author_name']) ? $validated['author_name'] : 'CodeKrupa Team';
        $blog->read_time = $readTime;

        if ($validated['status'] === 'published' && $blog->status !== 'published' && empty($blog->published_at)) {
            $blog->published_at = now();
        }
        $blog->status = $validated['status'];

        $blog->save();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post updated successfully!');
    }

    /**
     * Remove the specified blog from storage.
     */
    public function destroy(Blog $blog)
    {
        if ($blog->featured_image && !Str::startsWith($blog->featured_image, ['http://', 'https://'])) {
            Storage::disk('public')->delete($blog->featured_image);
        }

        $blog->delete();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post deleted successfully.');
    }
}
