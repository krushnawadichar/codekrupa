@extends('admin.layouts.app')

@section('title', 'Customer Inquiries & Leads')
@section('page-title', 'Customer Inquiries & Leads')
@section('page-subtitle', 'Manage all incoming project inquiries submitted through the website.')

@section('content')
<div class="space-y-6">

  <!-- STATS & FILTER BAR -->
  <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
    <!-- Filter Tabs -->
    <div class="flex flex-wrap items-center gap-2">
      <a href="{{ route('admin.inquiries.index', request()->only('search')) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ empty(request('status')) || request('status') === 'all' ? 'bg-[#4f46e5] text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
        All Leads ({{ $totalCount }})
      </a>
      <a href="{{ route('admin.inquiries.index', array_merge(request()->only('search'), ['status' => 'new'])) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ request('status') === 'new' ? 'bg-amber-500 text-white shadow-sm' : 'bg-amber-50 text-amber-800 hover:bg-amber-100' }}">
        New ({{ $newCount }})
      </a>
      <a href="{{ route('admin.inquiries.index', array_merge(request()->only('search'), ['status' => 'contacted'])) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ request('status') === 'contacted' ? 'bg-blue-600 text-white shadow-sm' : 'bg-blue-50 text-blue-800 hover:bg-blue-100' }}">
        Contacted ({{ $contactedCount }})
      </a>
      <a href="{{ route('admin.inquiries.index', array_merge(request()->only('search'), ['status' => 'resolved'])) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ request('status') === 'resolved' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100' }}">
        Resolved ({{ $resolvedCount }})
      </a>
    </div>

    <!-- Search Form -->
    <form method="GET" action="{{ route('admin.inquiries.index') }}" class="flex items-center gap-2">
      @if(request('status'))
        <input type="hidden" name="status" value="{{ request('status') }}" />
      @endif
      <div class="relative">
        <span class="material-symbols-outlined absolute left-3 top-2.5 text-slate-400 text-lg">search</span>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, phone, email..." class="pl-9 pr-4 py-2 text-xs rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none w-64" />
      </div>
      <button type="submit" class="px-3.5 py-2 bg-slate-900 text-white text-xs font-bold rounded-xl hover:bg-slate-800 transition">
        Filter
      </button>
      @if(request('search') || request('status'))
        <a href="{{ route('admin.inquiries.index') }}" class="p-2 text-slate-400 hover:text-slate-600 rounded-xl" title="Clear Filters">
          <span class="material-symbols-outlined text-lg">close</span>
        </a>
      @endif
    </form>
  </div>

  <!-- INQUIRIES TABLE -->
  <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    @if($inquiries->isEmpty())
      <div class="py-16 text-center text-slate-400">
        <span class="material-symbols-outlined text-5xl mb-2 text-slate-300">inbox</span>
        <h4 class="text-sm font-bold text-slate-700">No Inquiries Found</h4>
        <p class="text-xs text-slate-400 mt-1">Incoming inquiries from the website form will appear here.</p>
      </div>
    @else
      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
          <thead class="bg-slate-50 border-b border-slate-200/80 text-slate-600 font-bold uppercase tracking-wider text-[10px]">
            <tr>
              <th class="py-3.5 px-5">Lead / Contact Info</th>
              <th class="py-3.5 px-5">Company</th>
              <th class="py-3.5 px-5">Project Requirements</th>
              <th class="py-3.5 px-5">Submitted On</th>
              <th class="py-3.5 px-5">Status</th>
              <th class="py-3.5 px-5 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @foreach($inquiries as $inquiry)
              <tr class="hover:bg-slate-50/80 transition">
                <!-- Name & Contact -->
                <td class="py-4 px-5 align-top">
                  <div class="font-extrabold text-sm text-slate-900">{{ $inquiry->name }}</div>
                  <div class="mt-1 flex flex-col gap-0.5">
                    <a href="tel:{{ $inquiry->phone }}" class="text-indigo-600 font-bold hover:underline flex items-center gap-1">
                      <span class="material-symbols-outlined text-xs">call</span> {{ $inquiry->phone }}
                    </a>
                    <a href="https://wa.me/91{{ preg_replace('/[^0-9]/', '', $inquiry->phone) }}?text=Hi%20{{ urlencode($inquiry->name) }},%20thank%20you%20for%20contacting%20CodeKrupa!" target="_blank" class="text-[#25D366] font-semibold hover:underline flex items-center gap-1">
                      <span class="material-symbols-outlined text-xs">chat</span> WhatsApp Lead
                    </a>
                    <a href="mailto:{{ $inquiry->email }}" class="text-slate-500 hover:underline flex items-center gap-1">
                      <span class="material-symbols-outlined text-xs">mail</span> {{ $inquiry->email }}
                    </a>
                  </div>
                </td>

                <!-- Company -->
                <td class="py-4 px-5 align-top font-semibold text-slate-700">
                  {{ $inquiry->company ?: 'Individual / Startup' }}
                </td>

                <!-- Message -->
                <td class="py-4 px-5 align-top max-w-xs">
                  <p class="text-slate-700 whitespace-pre-line bg-slate-50 p-3 rounded-xl border border-slate-100 text-xs">
                    {{ $inquiry->message }}
                  </p>
                </td>

                <!-- Date -->
                <td class="py-4 px-5 align-top whitespace-nowrap text-slate-500">
                  <p class="font-semibold text-slate-700">{{ $inquiry->created_at->format('M d, Y') }}</p>
                  <p class="text-[10px] text-slate-400">{{ $inquiry->created_at->format('h:i A') }}</p>
                  <p class="text-[10px] text-indigo-500 font-medium">{{ $inquiry->created_at->diffForHumans() }}</p>
                </td>

                <!-- Status Select -->
                <td class="py-4 px-5 align-top">
                  <form action="{{ route('admin.inquiries.update-status', $inquiry->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <select name="status" onchange="this.form.submit()" class="text-xs font-bold rounded-xl border-slate-200 py-1.5 px-2.5 {{ $inquiry->status === 'new' ? 'bg-amber-50 text-amber-800 border-amber-300' : ($inquiry->status === 'contacted' ? 'bg-blue-50 text-blue-800 border-blue-300' : 'bg-emerald-50 text-emerald-800 border-emerald-300') }} focus:ring-2 focus:ring-indigo-500">
                      <option value="new" {{ $inquiry->status === 'new' ? 'selected' : '' }}>🟡 New</option>
                      <option value="contacted" {{ $inquiry->status === 'contacted' ? 'selected' : '' }}>🔵 Contacted</option>
                      <option value="resolved" {{ $inquiry->status === 'resolved' ? 'selected' : '' }}>🟢 Resolved</option>
                    </select>
                  </form>
                </td>

                <!-- Actions -->
                <td class="py-4 px-5 align-top text-right whitespace-nowrap">
                  <form action="{{ route('admin.inquiries.destroy', $inquiry->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this lead?');" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-xl transition" title="Delete Inquiry">
                      <span class="material-symbols-outlined text-base">delete</span>
                    </button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="p-4 border-t border-slate-100">
        {{ $inquiries->links() }}
      </div>
    @endif
  </div>

</div>
@endsection
