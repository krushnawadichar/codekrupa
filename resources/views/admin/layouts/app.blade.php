<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Admin Dashboard') · CodeKrupa Admin</title>
  
  <!-- Favicon & Mobile Icons -->
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />
  <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}" />
  <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}" />
  <meta name="theme-color" content="#4f46e5" />
  
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
  <style>
    * { font-family: 'Inter', system-ui, sans-serif; }
    .glass-sidebar {
      background: rgba(255,255,255,0.92);
      backdrop-filter: blur(16px);
      border-right: 1px solid rgba(226, 232, 240, 0.8);
    }
  </style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased min-h-screen flex flex-col md:flex-row">

  <!-- MOBILE TOP BAR -->
  <div class="md:hidden bg-white border-b border-slate-200 px-4 py-3 flex items-center justify-between sticky top-0 z-40">
    <div class="flex items-center gap-2.5">
      <div class="w-8 h-8 bg-gradient-to-br from-[#4f46e5] to-[#7c3aed] rounded-xl flex items-center justify-center text-white font-black text-sm">CK</div>
      <span class="font-extrabold text-slate-900">CodeKrupa Admin</span>
    </div>
    <button id="adminMobileBtn" class="p-2 text-slate-600 hover:text-slate-900 rounded-lg hover:bg-slate-100">
      <span class="material-symbols-outlined">menu</span>
    </button>
  </div>

  <!-- SIDEBAR -->
  <aside id="adminSidebar" class="glass-sidebar w-64 md:min-h-screen p-5 flex flex-col justify-between fixed md:sticky top-0 h-full z-50 md:z-30 transform -translate-x-full md:translate-x-0 transition-transform duration-300 shadow-xl md:shadow-none">
    <div>
      <!-- BRAND -->
      <div class="flex items-center justify-between pb-6 border-b border-slate-200">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
          <div class="w-10 h-10 bg-gradient-to-br from-[#4f46e5] to-[#7c3aed] rounded-2xl flex items-center justify-center shadow-md shadow-indigo-500/20 text-white font-black">CK</div>
          <div>
            <h1 class="font-black text-base text-slate-900 leading-tight">CodeKrupa</h1>
            <p class="text-[11px] font-bold text-indigo-600 uppercase tracking-wider">Admin Portal</p>
          </div>
        </a>
        <button id="adminCloseSidebar" class="md:hidden text-slate-400 hover:text-slate-700">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>

      <!-- NAV LINKS -->
      <nav class="mt-6 space-y-1.5">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold text-sm transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#4f46e5] text-white shadow-md shadow-indigo-500/20' : 'text-slate-600 hover:bg-indigo-50/70 hover:text-[#4f46e5]' }}">
          <span class="material-symbols-outlined text-xl">dashboard</span>
          <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.inquiries.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold text-sm transition {{ request()->routeIs('admin.inquiries.*') ? 'bg-[#4f46e5] text-white shadow-md shadow-indigo-500/20' : 'text-slate-600 hover:bg-indigo-50/70 hover:text-[#4f46e5]' }}">
          <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-xl">mail</span>
            <span>Leads / Inquiries</span>
          </div>
          @php $newLeads = \App\Models\Inquiry::where('status', 'new')->count(); @endphp
          @if($newLeads > 0)
            <span class="px-2 py-0.5 text-[10px] font-black rounded-full {{ request()->routeIs('admin.inquiries.*') ? 'bg-white text-indigo-700' : 'bg-indigo-600 text-white' }}">{{ $newLeads }}</span>
          @endif
        </a>

        <a href="{{ route('admin.blogs.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold text-sm transition {{ request()->routeIs('admin.blogs.index') || request()->routeIs('admin.blogs.edit') ? 'bg-[#4f46e5] text-white shadow-md shadow-indigo-500/20' : 'text-slate-600 hover:bg-indigo-50/70 hover:text-[#4f46e5]' }}">
          <span class="material-symbols-outlined text-xl">article</span>
          <span>Manage Blogs</span>
        </a>

        <a href="{{ route('admin.blogs.create') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold text-sm transition {{ request()->routeIs('admin.blogs.create') ? 'bg-[#4f46e5] text-white shadow-md shadow-indigo-500/20' : 'text-slate-600 hover:bg-indigo-50/70 hover:text-[#4f46e5]' }}">
          <span class="material-symbols-outlined text-xl">post_add</span>
          <span>Add New Blog</span>
        </a>

        <div class="pt-4 mt-4 border-t border-slate-200">
          <p class="px-3.5 text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Live Site</p>
          <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 px-3.5 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
            <span class="material-symbols-outlined text-lg">open_in_new</span>
            <span>View Website</span>
          </a>
          <a href="{{ route('blogs.index') }}" target="_blank" class="flex items-center gap-3 px-3.5 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
            <span class="material-symbols-outlined text-lg">feed</span>
            <span>View Public Blog</span>
          </a>
        </div>
      </nav>
    </div>

    <!-- USER & LOGOUT -->
    <div class="pt-6 border-t border-slate-200">
      <div class="flex items-center gap-3 px-2 py-2 mb-3">
        <div class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center text-xs">
          {{ strtoupper(substr(Auth::user()->name ?? 'Admin', 0, 1)) }}
        </div>
        <div class="overflow-hidden">
          <p class="text-xs font-bold text-slate-800 truncate">{{ Auth::user()->name ?? 'Administrator' }}</p>
          <p class="text-[10px] text-slate-500 truncate">{{ Auth::user()->email ?? 'admin@codekrupa.com' }}</p>
        </div>
      </div>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="w-full flex items-center justify-center gap-2 py-2 px-4 rounded-xl text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 transition">
          <span class="material-symbols-outlined text-base">logout</span>
          <span>Sign Out</span>
        </button>
      </form>
    </div>
  </aside>

  <!-- MAIN CONTENT AREA -->
  <div class="flex-1 flex flex-col min-w-0">
    <!-- TOP HEADER -->
    <header class="hidden md:flex items-center justify-between bg-white border-b border-slate-200 px-8 py-4">
      <div>
        <h2 class="text-xl font-extrabold text-slate-900">@yield('page-title', 'Dashboard')</h2>
        <p class="text-xs text-slate-500 mt-0.5">@yield('page-subtitle', 'Welcome back to CodeKrupa Administration')</p>
      </div>
      <div class="flex items-center gap-3">
        <a href="{{ route('admin.blogs.create') }}" class="px-4 py-2 bg-gradient-to-r from-[#4f46e5] to-[#7c3aed] text-white text-xs font-bold rounded-xl shadow-md hover:shadow-lg transition flex items-center gap-1.5">
          <span class="material-symbols-outlined text-sm">add</span> Add Blog
        </a>
        <a href="{{ route('home') }}" target="_blank" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition flex items-center gap-1.5">
          <span class="material-symbols-outlined text-sm">visibility</span> Visit Site
        </a>
      </div>
    </header>

    <!-- CONTENT WRAPPER -->
    <main class="p-4 md:p-8 flex-1">
      <!-- FLASH NOTIFICATIONS -->
      @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-300 rounded-2xl text-emerald-800 flex items-start justify-between gap-3 shadow-sm">
          <div class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-emerald-600">check_circle</span>
            <p class="text-sm font-bold">{{ session('success') }}</p>
          </div>
          <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 text-sm">✕</button>
        </div>
      @endif

      @if($errors->any())
        <div class="mb-6 p-4 bg-rose-50 border border-rose-300 rounded-2xl text-rose-800 flex items-start gap-3 shadow-sm">
          <span class="material-symbols-outlined text-rose-600 mt-0.5">error</span>
          <div>
            <p class="font-bold text-sm">Please check the form for errors:</p>
            <ul class="text-xs list-disc list-inside mt-1 space-y-0.5">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      @endif

      @yield('content')
    </main>
  </div>

  <script>
    const adminMobileBtn = document.getElementById('adminMobileBtn');
    const adminSidebar = document.getElementById('adminSidebar');
    const adminCloseSidebar = document.getElementById('adminCloseSidebar');

    if (adminMobileBtn && adminSidebar) {
      adminMobileBtn.addEventListener('click', () => {
        adminSidebar.classList.remove('-translate-x-full');
      });
    }
    if (adminCloseSidebar && adminSidebar) {
      adminCloseSidebar.addEventListener('click', () => {
        adminSidebar.classList.add('-translate-x-full');
      });
    }
  </script>
</body>
</html>
