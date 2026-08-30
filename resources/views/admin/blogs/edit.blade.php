@extends('admin.layouts.app')

@section('title', 'Edit Blog Post')
@section('page-title', 'Edit Blog Post')
@section('page-subtitle', 'Modify content, thumbnail image, or publication status for this article.')

@section('content')
<div class="max-w-4xl mx-auto">
  <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 md:p-8">

    <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
      @csrf
      @method('PUT')

      <!-- TITLE -->
      <div>
        <label class="block text-xs font-bold text-slate-900 uppercase tracking-wider mb-2">
          Blog Title *
        </label>
        <input type="text" name="title" required value="{{ old('title', $blog->title) }}" class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-4 text-sm font-semibold text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition" />
        <p class="text-[11px] text-slate-400 mt-1">Slug: /blogs/{{ $blog->slug }}</p>
      </div>

      <!-- CATEGORY & STATUS & AUTHOR -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-900 uppercase tracking-wider mb-2">Category *</label>
          <select name="category" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-3.5 text-sm font-semibold text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition">
            <option value="Custom Software" {{ old('category', $blog->category) === 'Custom Software' ? 'selected' : '' }}>Custom Software</option>
            <option value="Local Business" {{ old('category', $blog->category) === 'Local Business' ? 'selected' : '' }}>Local Business</option>
            <option value="Enterprise Solutions" {{ old('category', $blog->category) === 'Enterprise Solutions' ? 'selected' : '' }}>Enterprise Solutions</option>
            <option value="eCommerce" {{ old('category', $blog->category) === 'eCommerce' ? 'selected' : '' }}>eCommerce</option>
            <option value="Mobile Apps" {{ old('category', $blog->category) === 'Mobile Apps' ? 'selected' : '' }}>Mobile Apps</option>
            <option value="Cloud & AI" {{ old('category', $blog->category) === 'Cloud & AI' ? 'selected' : '' }}>Cloud & AI</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-900 uppercase tracking-wider mb-2">Publish Status *</label>
          <select name="status" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-3.5 text-sm font-semibold text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition">
            <option value="published" {{ old('status', $blog->status) === 'published' ? 'selected' : '' }}>🟢 Published (Live)</option>
            <option value="draft" {{ old('status', $blog->status) === 'draft' ? 'selected' : '' }}>⚪ Draft (Hidden)</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-900 uppercase tracking-wider mb-2">Author Name</label>
          <input type="text" name="author_name" value="{{ old('author_name', $blog->author_name) }}" class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-3.5 text-sm font-semibold text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition" />
        </div>
      </div>

      <!-- EXCERPT -->
      <div>
        <label class="block text-xs font-bold text-slate-900 uppercase tracking-wider mb-2">
          Short Excerpt / Summary
        </label>
        <textarea name="excerpt" rows="2" class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-4 text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition">{{ old('excerpt', $blog->excerpt) }}</textarea>
      </div>

      <!-- CURRENT FEATURED IMAGE & REPLACEMENT -->
      <div class="p-5 bg-slate-50/70 border border-slate-200 rounded-2xl space-y-4">
        <label class="block text-xs font-bold text-slate-900 uppercase tracking-wider">
          Featured Image
        </label>

        @if($blog->featured_image)
          <div class="flex items-center gap-4 p-3 bg-white rounded-xl border border-slate-200">
            <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="w-24 h-16 object-cover rounded-lg" />
            <div>
              <p class="text-xs font-bold text-slate-800">Current Featured Image</p>
              <p class="text-[11px] text-slate-400 truncate max-w-xs">{{ $blog->featured_image }}</p>
            </div>
          </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
          <div>
            <span class="text-xs text-slate-500 block mb-1">Replace with Image File:</span>
            <input type="file" name="featured_image" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-100 file:text-indigo-700 hover:file:bg-indigo-200 cursor-pointer" />
          </div>
          <div>
            <span class="text-xs text-slate-500 block mb-1">Or Replace with Image URL:</span>
            <input type="url" name="image_url" value="{{ old('image_url') }}" placeholder="https://images.unsplash.com/..." class="w-full bg-white border border-slate-200 rounded-xl p-2 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-500 outline-none" />
          </div>
        </div>
      </div>

      <!-- CONTENT -->
      <div>
        <div class="flex items-center justify-between mb-2">
          <label class="block text-xs font-bold text-slate-900 uppercase tracking-wider">
            Full Article Content *
          </label>
          <span class="text-[11px] text-slate-400">Supports markdown headings (###) and paragraphs</span>
        </div>
        <textarea name="content" required rows="14" class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-4 text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none leading-relaxed transition font-mono">{{ old('content', $blog->content) }}</textarea>
      </div>

      <!-- READ TIME -->
      <div>
        <label class="block text-xs font-bold text-slate-900 uppercase tracking-wider mb-2">
          Estimated Read Time
        </label>
        <input type="text" name="read_time" value="{{ old('read_time', $blog->read_time) }}" placeholder="e.g. 5 min read" class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-3.5 text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition" />
      </div>

      <!-- BUTTONS -->
      <div class="pt-4 border-t border-slate-200 flex items-center justify-between">
        @if($blog->status === 'published')
          <a href="{{ route('blogs.show', $blog->slug) }}" target="_blank" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-1">
            <span class="material-symbols-outlined text-sm">visibility</span> View Public Post
          </a>
        @else
          <div></div>
        @endif

        <div class="flex items-center gap-3">
          <a href="{{ route('admin.blogs.index') }}" class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-2xl text-xs transition">
            Cancel
          </a>
          <button type="submit" class="px-8 py-3.5 bg-gradient-to-r from-[#4f46e5] to-[#7c3aed] text-white font-bold rounded-2xl text-xs shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/35 transition hover:-translate-y-0.5 flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">save</span>
            <span>Update Blog Post</span>
          </button>
        </div>
      </div>

    </form>

  </div>
</div>
@endsection
