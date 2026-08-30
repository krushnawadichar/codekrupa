@extends('admin.layouts.app')

@section('title', 'Dashboard Overview')
@section('page-title', 'Overview & Performance')
@section('page-subtitle', 'Real-time overview of incoming customer leads and published blog content.')

@section('content')
<div class="space-y-8">

  <!-- METRIC CARDS -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    <!-- Total Inquiries -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex items-center justify-between">
      <div>
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Leads</p>
        <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $totalInquiries }}</h3>
        <p class="text-[11px] text-slate-400 mt-1 font-medium">{{ $newInquiries }} pending review</p>
      </div>
      <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
        <span class="material-symbols-outlined text-2xl">mail</span>
      </div>
    </div>

    <!-- New Leads -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex items-center justify-between">
      <div>
        <p class="text-xs font-bold text-amber-600 uppercase tracking-wider">New Inquiries</p>
        <h3 class="text-3xl font-black text-amber-600 mt-1">{{ $newInquiries }}</h3>
        <a href="{{ route('admin.inquiries.index', ['status' => 'new']) }}" class="text-[11px] font-bold text-amber-700 hover:underline mt-1 inline-block">Review new leads →</a>
      </div>
      <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
        <span class="material-symbols-outlined text-2xl">mark_email_unread</span>
      </div>
    </div>

    <!-- Total Blogs -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex items-center justify-between">
      <div>
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Articles</p>
        <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $totalBlogs }}</h3>
        <p class="text-[11px] text-emerald-600 mt-1 font-medium">{{ $publishedBlogs }} live / {{ $draftBlogs }} drafts</p>
      </div>
      <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
        <span class="material-symbols-outlined text-2xl">article</span>
      </div>
    </div>

    <!-- Quick Call Action -->
    <div class="bg-gradient-to-br from-[#4f46e5] to-[#7c3aed] text-white rounded-2xl p-6 shadow-md shadow-indigo-500/20 flex flex-col justify-between">
      <div>
        <p class="text-xs font-bold text-indigo-100 uppercase tracking-wider">Direct Hotline</p>
        <h4 class="text-xl font-black mt-1">8767152209</h4>
      </div>
      <div class="mt-4 flex items-center gap-2">
        <a href="tel:8767152209" class="px-3 py-1.5 bg-white/20 hover:bg-white/30 backdrop-blur-md rounded-xl text-xs font-bold transition flex items-center gap-1">
          <span class="material-symbols-outlined text-sm">call</span> Test Call
        </a>
        <a href="{{ route('blogs.index') }}" target="_blank" class="px-3 py-1.5 bg-white/20 hover:bg-white/30 backdrop-blur-md rounded-xl text-xs font-bold transition flex items-center gap-1">
          <span class="material-symbols-outlined text-sm">feed</span> Live Blogs
        </a>
      </div>
    </div>
  </div>

  <!-- RECENT INQUIRIES & RECENT BLOGS GRID -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    <!-- RECENT INQUIRIES (2 cols) -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
      <div class="flex items-center justify-between pb-4 border-b border-slate-100">
        <div>
          <h3 class="text-base font-extrabold text-slate-900">Recent Customer Inquiries</h3>
          <p class="text-xs text-slate-500">Latest website lead submissions from "Connect Us" form</p>
        </div>
        <a href="{{ route('admin.inquiries.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">View All ({{ $totalInquiries }}) →</a>
      </div>

      @if($recentInquiries->isEmpty())
        <div class="py-12 text-center text-slate-400">
          <span class="material-symbols-outlined text-4xl mb-1">inbox</span>
          <p class="text-sm font-medium">No inquiries received yet.</p>
        </div>
      @else
        <div class="mt-4 divide-y divide-slate-100">
          @foreach($recentInquiries as $inq)
            <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
              <div class="flex-1">
                <div class="flex items-center gap-2">
                  <span class="font-bold text-sm text-slate-900">{{ $inq->name }}</span>
                  @if($inq->company)
                    <span class="text-xs text-slate-500 font-medium">({{ $inq->company }})</span>
                  @endif
                  <span class="px-2 py-0.5 text-[10px] font-bold rounded-full border {{ $inq->status_badge_class }}">
                    {{ ucfirst($inq->status) }}
                  </span>
                </div>
                <div class="flex flex-wrap items-center gap-3 mt-1 text-xs text-slate-500">
                  <a href="tel:{{ $inq->phone }}" class="text-indigo-600 font-semibold hover:underline flex items-center gap-0.5">
                    <span class="material-symbols-outlined text-xs">call</span> {{ $inq->phone }}
                  </a>
                  <span>•</span>
                  <a href="mailto:{{ $inq->email }}" class="text-slate-600 hover:underline">{{ $inq->email }}</a>
                  <span>•</span>
                  <span>{{ $inq->created_at->diffForHumans() }}</span>
                </div>
                <p class="text-xs text-slate-600 mt-2 bg-slate-50 p-2.5 rounded-xl line-clamp-2">
                  {{ $inq->message }}
                </p>
              </div>

              <!-- Quick Status Action -->
              <div class="flex items-center gap-2 self-end sm:self-center">
                <form action="{{ route('admin.inquiries.update-status', $inq->id) }}" method="POST">
                  @csrf
                  @method('PATCH')
                  <select name="status" onchange="this.form.submit()" class="text-xs font-bold rounded-xl border-slate-200 bg-slate-50 py-1.5 px-2.5 text-slate-700 focus:ring-indigo-500">
                    <option value="new" {{ $inq->status === 'new' ? 'selected' : '' }}>New</option>
                    <option value="contacted" {{ $inq->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
                    <option value="resolved" {{ $inq->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                  </select>
                </form>
              </div>
            </div>
          @endforeach
        </div>
      @endif
    </div>

    <!-- RECENT BLOGS (1 col) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex flex-col justify-between">
      <div>
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
          <div>
            <h3 class="text-base font-extrabold text-slate-900">Recent Blogs</h3>
            <p class="text-xs text-slate-500">Manage published articles</p>
          </div>
          <a href="{{ route('admin.blogs.create') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">+ New</a>
        </div>

        <div class="mt-4 space-y-4">
          @forelse($recentBlogs as $rb)
            <div class="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-50 transition group">
              <img src="{{ $rb->image_url }}" alt="{{ $rb->title }}" class="w-12 h-12 rounded-xl object-cover" />
              <div class="flex-1 min-w-0">
                <h4 class="text-xs font-bold text-slate-900 truncate group-hover:text-indigo-600">{{ $rb->title }}</h4>
                <div class="flex items-center gap-2 mt-0.5 text-[11px] text-slate-500">
                  <span class="px-1.5 py-0.2 rounded text-[10px] font-bold {{ $rb->status === 'published' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">{{ ucfirst($rb->status) }}</span>
                  <span>{{ $rb->category }}</span>
                </div>
              </div>
              <a href="{{ route('admin.blogs.edit', $rb->id) }}" class="p-1.5 text-slate-400 hover:text-indigo-600 rounded-lg hover:bg-indigo-50">
                <span class="material-symbols-outlined text-base">edit</span>
              </a>
            </div>
          @empty
            <p class="text-xs text-slate-400 py-6 text-center">No blog articles yet.</p>
          @endforelse
        </div>
      </div>

      <div class="mt-6 pt-4 border-t border-slate-100 text-center">
        <a href="{{ route('admin.blogs.index') }}" class="w-full inline-block py-2 text-xs font-bold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-xl transition">
          View All Blogs ({{ $totalBlogs }})
        </a>
      </div>
    </div>

  </div>

</div>
@endsection
