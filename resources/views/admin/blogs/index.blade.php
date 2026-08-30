@extends('admin.layouts.app')

@section('title', 'Manage Blog Articles')
@section('page-title', 'Manage Blog Articles')
@section('page-subtitle', 'Add, edit, publish, and delete blog articles for the frontend website.')

@section('content')
<div class="space-y-6">

  <!-- TOP BAR & CONTROLS -->
  <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
    <!-- Status filters -->
    <div class="flex flex-wrap items-center gap-2">
      <a href="{{ route('admin.blogs.index', request()->only('search', 'category')) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ empty(request('status')) || request('status') === 'all' ? 'bg-[#4f46e5] text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
        All Articles ({{ $totalBlogs }})
      </a>
      <a href="{{ route('admin.blogs.index', array_merge(request()->only('search', 'category'), ['status' => 'published'])) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ request('status') === 'published' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100' }}">
        Published ({{ $publishedCount }})
      </a>
      <a href="{{ route('admin.blogs.index', array_merge(request()->only('search', 'category'), ['status' => 'draft'])) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ request('status') === 'draft' ? 'bg-slate-700 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
        Drafts ({{ $draftCount }})
      </a>
    </div>

    <!-- Actions & Search -->
    <div class="flex flex-wrap items-center gap-3">
      <form method="GET" action="{{ route('admin.blogs.index') }}" class="flex items-center gap-2">
        @if(request('status'))
          <input type="hidden" name="status" value="{{ request('status') }}" />
        @endif
        <div class="relative">
          <span class="material-symbols-outlined absolute left-3 top-2.5 text-slate-400 text-lg">search</span>
          <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title, excerpt..." class="pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none w-56" />
        </div>
        <button type="submit" class="px-3 py-2 bg-slate-900 text-white text-xs font-bold rounded-xl hover:bg-slate-800 transition">Search</button>
      </form>

      <a href="{{ route('admin.blogs.create') }}" class="px-4 py-2 bg-gradient-to-r from-[#4f46e5] to-[#7c3aed] text-white text-xs font-bold rounded-xl shadow-md hover:shadow-lg transition flex items-center gap-1.5">
        <span class="material-symbols-outlined text-sm">add_circle</span>
        <span>Create Blog</span>
      </a>
    </div>
  </div>

  <!-- BLOGS LIST -->
  <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    @if($blogs->isEmpty())
      <div class="py-16 text-center text-slate-400">
        <span class="material-symbols-outlined text-5xl mb-2 text-slate-300">article</span>
        <h4 class="text-sm font-bold text-slate-700">No Blog Articles Found</h4>
        <p class="text-xs text-slate-400 mt-1">Get started by creating your first blog article.</p>
        <a href="{{ route('admin.blogs.create') }}" class="mt-4 inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl shadow-sm hover:bg-indigo-700 transition">
          <span class="material-symbols-outlined text-sm">add</span> Create New Article
        </a>
      </div>
    @else
      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
          <thead class="bg-slate-50 border-b border-slate-200/80 text-slate-600 font-bold uppercase tracking-wider text-[10px]">
            <tr>
              <th class="py-3.5 px-5">Article Preview</th>
              <th class="py-3.5 px-5">Category</th>
              <th class="py-3.5 px-5">Author</th>
              <th class="py-3.5 px-5">Status</th>
              <th class="py-3.5 px-5">Published Date</th>
              <th class="py-3.5 px-5 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @foreach($blogs as $blog)
              <tr class="hover:bg-slate-50/80 transition">
                <!-- Thumbnail & Title -->
                <td class="py-4 px-5 align-middle">
                  <div class="flex items-center gap-3">
                    <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="w-14 h-14 rounded-xl object-cover border border-slate-200" />
                    <div class="min-w-0 max-w-sm">
                      <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="font-extrabold text-sm text-slate-900 hover:text-indigo-600 line-clamp-1 transition">
                        {{ $blog->title }}
                      </a>
                      <p class="text-[11px] text-slate-400 mt-0.5 truncate">/blogs/{{ $blog->slug }}</p>
                      <p class="text-[11px] text-slate-500 mt-1 line-clamp-1">{{ $blog->excerpt }}</p>
                    </div>
                  </div>
                </td>

                <!-- Category -->
                <td class="py-4 px-5 align-middle font-bold text-slate-700">
                  <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-lg text-[11px]">
                    {{ $blog->category }}
                  </span>
                </td>

                <!-- Author -->
                <td class="py-4 px-5 align-middle font-semibold text-slate-700">
                  {{ $blog->author_name }}
                </td>

                <!-- Status -->
                <td class="py-4 px-5 align-middle">
                  <span class="px-2.5 py-1 text-[11px] font-bold rounded-full border {{ $blog->status === 'published' ? 'bg-emerald-50 text-emerald-700 border-emerald-300' : 'bg-slate-100 text-slate-700 border-slate-300' }}">
                    {{ ucfirst($blog->status) }}
                  </span>
                </td>

                <!-- Date -->
                <td class="py-4 px-5 align-middle text-slate-500 whitespace-nowrap">
                  <p class="font-medium">{{ $blog->published_at ? $blog->published_at->format('M d, Y') : 'Not Published' }}</p>
                  <p class="text-[10px] text-slate-400">{{ $blog->read_time }}</p>
                </td>

                <!-- Actions -->
                <td class="py-4 px-5 align-middle text-right whitespace-nowrap">
                  <div class="flex items-center justify-end gap-1">
                    @if($blog->status === 'published')
                      <a href="{{ route('blogs.show', $blog->slug) }}" target="_blank" class="p-2 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition" title="View Public Post">
                        <span class="material-symbols-outlined text-base">visibility</span>
                      </a>
                    @endif

                    <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="p-2 text-indigo-600 hover:text-indigo-800 hover:bg-indigo-50 rounded-xl transition" title="Edit Article">
                      <span class="material-symbols-outlined text-base">edit</span>
                    </a>

                    <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this blog post?');" class="inline-block">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-xl transition" title="Delete Article">
                        <span class="material-symbols-outlined text-base">delete</span>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="p-4 border-t border-slate-100">
        {{ $blogs->links() }}
      </div>
    @endif
  </div>

</div>
@endsection
