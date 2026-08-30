@extends('admin.layouts.app')

@section('title', 'Add New Blog Post')
@section('page-title', 'Create New Blog Post')
@section('page-subtitle', 'Write and publish a new software or tech insight article.')

@section('content')
<div class="max-w-4xl mx-auto">
  <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 md:p-8">

    <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
      @csrf

      <!-- TITLE -->
      <div>
        <label class="block text-xs font-bold text-slate-900 uppercase tracking-wider mb-2">
          Blog Title *
        </label>
        <input type="text" name="title" required value="{{ old('title') }}" placeholder="e.g. 10 Reasons Why Local Businesses Need ERP Software in 2025" class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-4 text-sm font-semibold text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition" />
      </div>

      <!-- CATEGORY & STATUS & AUTHOR -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-900 uppercase tracking-wider mb-2">Category *</label>
          <select name="category" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-3.5 text-sm font-semibold text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition">
            <option value="Custom Software" {{ old('category') === 'Custom Software' ? 'selected' : '' }}>Custom Software</option>
            <option value="Local Business" {{ old('category') === 'Local Business' ? 'selected' : '' }}>Local Business</option>
            <option value="Enterprise Solutions" {{ old('category') === 'Enterprise Solutions' ? 'selected' : '' }}>Enterprise Solutions</option>
            <option value="eCommerce" {{ old('category') === 'eCommerce' ? 'selected' : '' }}>eCommerce</option>
            <option value="Mobile Apps" {{ old('category') === 'Mobile Apps' ? 'selected' : '' }}>Mobile Apps</option>
            <option value="Cloud & AI" {{ old('category') === 'Cloud & AI' ? 'selected' : '' }}>Cloud & AI</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-900 uppercase tracking-wider mb-2">Publish Status *</label>
          <select name="status" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-3.5 text-sm font-semibold text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition">
            <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>🟢 Published (Live)</option>
            <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>⚪ Draft (Hidden)</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-900 uppercase tracking-wider mb-2">Author Name</label>
          <input type="text" name="author_name" value="{{ old('author_name', 'CodeKrupa Team') }}" placeholder="CodeKrupa Team" class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-3.5 text-sm font-semibold text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition" />
        </div>
      </div>

      <!-- EXCERPT -->
      <div>
        <label class="block text-xs font-bold text-slate-900 uppercase tracking-wider mb-2">
          Short Excerpt / Summary
        </label>
        <textarea name="excerpt" rows="2" placeholder="Brief 1-2 sentence overview shown in article preview cards..." class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-4 text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition">{{ old('excerpt') }}</textarea>
      </div>

      <!-- FEATURED IMAGE -->
      <div class="p-5 bg-slate-50/70 border border-slate-200 rounded-2xl space-y-4">
        <label class="block text-xs font-bold text-slate-900 uppercase tracking-wider">
          Featured Image
        </label>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <span class="text-xs text-slate-500 block mb-1">Option A: Upload Image File</span>
            <input type="file" name="featured_image" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-100 file:text-indigo-700 hover:file:bg-indigo-200 cursor-pointer" />
          </div>
          <div>
            <span class="text-xs text-slate-500 block mb-1">Option B: Image URL (e.g. Unsplash)</span>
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
        <textarea name="content" required rows="14" placeholder="Write full article here..." class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-4 text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none leading-relaxed transition font-mono">{{ old('content') }}</textarea>
      </div>

      <!-- READ TIME -->
      <div>
        <label class="block text-xs font-bold text-slate-900 uppercase tracking-wider mb-2">
          Estimated Read Time (Optional)
        </label>
        <input type="text" name="read_time" value="{{ old('read_time') }}" placeholder="e.g. 5 min read (leave blank to calculate automatically)" class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-3.5 text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition" />
      </div>

      <!-- BUTTONS -->
      <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
        <a href="{{ route('admin.blogs.index') }}" class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-2xl text-xs transition">
          Cancel
        </a>
        <button type="submit" class="px-8 py-3.5 bg-gradient-to-r from-[#4f46e5] to-[#7c3aed] text-white font-bold rounded-2xl text-xs shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/35 transition hover:-translate-y-0.5 flex items-center gap-2">
          <span class="material-symbols-outlined text-sm">publish</span>
          <span>Save & Publish Article</span>
        </button>
      </div>

    </form>

  </div>
</div>
@endsection
