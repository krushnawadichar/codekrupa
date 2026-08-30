<!DOCTYPE html>
<html class="scroll-smooth" lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Engineering Blog & Tech Insights · CodeKrupa Technologies</title>
  
  <!-- Primary Meta Tags -->
  <meta name="title" content="Engineering Blog & Tech Insights · CodeKrupa Technologies" />
  <meta name="description" content="Read expert software engineering articles, ERP/CRM architecture best practices, Flutter app development guides, and business automation insights from CodeKrupa." />
  <meta name="keywords" content="software engineering blog, Laravel tutorials, Flutter app architecture, ERP system guide, cloud computing Nagpur, tech blog India" />
  <meta name="author" content="CodeKrupa Technologies" />
  <meta name="robots" content="index, follow" />
  <link rel="canonical" href="{{ url()->current() }}" />

  <!-- Geo & Local SEO Tags -->
  <meta name="geo.region" content="IN-MH" />
  <meta name="geo.placename" content="Nagpur, Maharashtra, India" />
  <meta name="geo.position" content="21.1160;79.1300" />
  <meta name="ICBM" content="21.1160, 79.1300" />

  <!-- Favicon & Mobile Icons -->
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />
  <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}" />
  <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}" />
  <link rel="manifest" href="{{ asset('site.webmanifest') }}" />
  <meta name="theme-color" content="#4f46e5" />
  <meta name="msapplication-TileColor" content="#4f46e5" />

  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website" />
  <meta property="og:url" content="{{ url()->current() }}" />
  <meta property="og:site_name" content="CodeKrupa Technologies" />
  <meta property="og:title" content="Engineering Blog & Tech Insights · CodeKrupa Technologies" />
  <meta property="og:description" content="Read expert software engineering articles, ERP/CRM architectures, and automation guides." />
  <meta property="og:image" content="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1200&q=80" />
  <meta property="og:locale" content="en_IN" />

  <!-- Twitter / X -->
  <meta property="twitter:card" content="summary_large_image" />
  <meta property="twitter:url" content="{{ url()->current() }}" />
  <meta property="twitter:title" content="Engineering Blog & Tech Insights · CodeKrupa Technologies" />
  <meta property="twitter:description" content="Read expert software engineering articles, ERP/CRM architectures, and automation guides." />
  <meta property="twitter:image" content="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1200&q=80" />

  <!-- Schema.org JSON-LD Structured Data -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Blog",
    "name": "CodeKrupa Engineering Blog",
    "description": "Tech articles and guides on software development, cloud ERP, and business automation.",
    "url": "{{ url('/blogs') }}",
    "publisher": {
      "@@type": "Organization",
      "name": "CodeKrupa Technologies",
      "logo": "{{ asset('favicon.svg') }}"
    }
  }
  </script>

  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
  <style>
    * { font-family: 'Inter', system-ui, sans-serif; }
    .glass-premium {
      background: rgba(255,255,255,0.75);
      backdrop-filter: blur(16px) saturate(180%);
      -webkit-backdrop-filter: blur(16px) saturate(180%);
      border: 1px solid rgba(255,255,255,0.8);
      box-shadow: 0 20px 50px -10px rgba(0,0,0,0.08);
    }
    .hero-gradient-vibrant {
      background: radial-gradient(ellipse at 20% 30%, rgba(99, 102, 241, 0.12) 0%, transparent 60%),
                  radial-gradient(ellipse at 80% 70%, rgba(236, 72, 153, 0.08) 0%, transparent 50%),
                  #faf5ff;
    }
    .text-gradient-primary {
      background: linear-gradient(145deg, #4f46e5 0%, #7c3aed 80%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .card-hover { transition: all 0.35s cubic-bezier(0.25,0.46,0.45,0.94); }
    .card-hover:hover { transform: translateY(-6px); box-shadow: 0 25px 50px -12px rgba(79,70,229,0.18); }
    .whatsapp-icon svg { width:20px; height:20px; fill:white; }
  </style>
</head>
<body class="bg-[#faf5ff] text-[#1e1b4b] overflow-x-hidden antialiased flex flex-col min-h-screen">

  <!-- NAVBAR -->
  <nav class="fixed top-0 w-full z-50 bg-white/85 backdrop-blur-xl border-b border-indigo-100/50 shadow-sm">
    <div class="flex items-center justify-between px-5 md:px-12 py-3.5 max-w-7xl mx-auto">
      <a href="{{ route('home') }}" class="flex items-center gap-3 group">
        <div class="w-10 h-10 bg-gradient-to-br from-[#4f46e5] to-[#7c3aed] rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-500/20 group-hover:scale-105 transition">
          <span class="text-white text-xl font-black tracking-tight">CK</span>
        </div>
        <span class="text-2xl font-extrabold tracking-tight text-[#1e1b4b]">CodeKrupa</span>
      </a>

      <div class="hidden lg:flex items-center gap-8 text-sm font-semibold">
        <a class="text-[#4b5563] hover:text-[#4f46e5] transition" href="{{ route('home') }}">Home</a>
        <a class="text-[#4b5563] hover:text-[#4f46e5] transition" href="{{ route('services') }}">Services</a>
        <a class="text-[#4b5563] hover:text-[#4f46e5] transition" href="{{ route('portfolio') }}">Portfolio</a>
        <a class="text-[#4b5563] hover:text-[#4f46e5] transition" href="{{ route('about') }}">About</a>
        <a class="text-[#4f46e5] font-bold border-b-2 border-[#4f46e5] pb-0.5 transition" href="{{ route('blogs.index') }}">Blogs</a>
        <a class="text-[#4b5563] hover:text-[#4f46e5] transition" href="{{ route('contact') }}">Contact</a>
      </div>

      <div class="flex items-center gap-3 sm:gap-4">
        <a href="tel:8767152209" class="hidden sm:inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-indigo-50/80 hover:bg-indigo-100/80 border border-indigo-200/60 text-[#1e1b4b] hover:text-[#4f46e5] font-bold text-sm transition group">
          <span class="material-symbols-outlined text-[#4f46e5] text-lg group-hover:rotate-12 transition-transform">call</span>
          <span class="tracking-wide">8767152209</span>
        </a>

        <a href="https://wa.me/918767152209?text=Hi%20CodeKrupa%20team!" target="_blank" title="WhatsApp Us" class="p-2.5 bg-[#25D366] text-white rounded-xl shadow-md shadow-green-500/20 hover:shadow-green-500/30 transition hover:-translate-y-0.5 flex items-center justify-center">
          <svg class="whatsapp-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;fill:white;"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
        </a>

        <a href="{{ route('home') }}#quote" class="inline-flex items-center gap-1.5 bg-gradient-to-r from-[#4f46e5] to-[#7c3aed] text-white px-4 sm:px-5 py-2.5 rounded-2xl font-bold shadow-lg shadow-indigo-500/20 hover:shadow-indigo-500/30 transition hover:-translate-y-0.5 text-xs sm:text-sm">
          <span>Connect Us</span>
          <span class="material-symbols-outlined text-sm sm:text-base">arrow_forward</span>
        </a>

        <button class="lg:hidden p-2 text-[#1e1b4b]" id="menuBtn">
          <span class="material-symbols-outlined">menu</span>
        </button>
      </div>
    </div>
  </nav>

  <!-- MOBILE DRAWER -->
  <div class="fixed inset-0 z-[60] bg-black/30 backdrop-blur-sm transition-opacity opacity-0 pointer-events-none" id="drawer">
    <div class="absolute right-0 h-full w-80 bg-white/95 backdrop-blur-xl flex flex-col p-6 gap-3 transform translate-x-full transition-transform shadow-2xl overflow-y-auto">
      <div class="flex justify-between items-center mb-4">
        <span class="text-lg font-extrabold text-[#1e1b4b]">CodeKrupa</span>
        <button class="material-symbols-outlined p-2 hover:bg-indigo-50 rounded-full text-[#1e1b4b]" id="closeDrawer">close</button>
      </div>
      <a class="flex items-center gap-3 p-3 text-[#1e1b4b] hover:bg-indigo-50 rounded-xl transition" href="{{ route('home') }}"><span class="material-symbols-outlined text-xl">home</span> Home</a>
      <a class="flex items-center gap-3 p-3 text-[#1e1b4b] hover:bg-indigo-50 rounded-xl transition" href="{{ route('services') }}"><span class="material-symbols-outlined text-xl">settings_suggest</span> Services</a>
      <a class="flex items-center gap-3 p-3 text-[#1e1b4b] hover:bg-indigo-50 rounded-xl transition" href="{{ route('portfolio') }}"><span class="material-symbols-outlined text-xl">deployed_code</span> Portfolio</a>
      <a class="flex items-center gap-3 p-3 text-[#1e1b4b] hover:bg-indigo-50 rounded-xl transition" href="{{ route('about') }}"><span class="material-symbols-outlined text-xl">info</span> About</a>
      <a class="flex items-center gap-3 p-3 bg-gradient-to-r from-[#4f46e5] to-[#7c3aed] text-white rounded-xl font-bold" href="{{ route('blogs.index') }}"><span class="material-symbols-outlined text-xl">article</span> Blogs</a>
      <a class="flex items-center gap-3 p-3 text-[#1e1b4b] hover:bg-indigo-50 rounded-xl transition" href="{{ route('contact') }}"><span class="material-symbols-outlined text-xl">contact_mail</span> Contact</a>

      <div class="pt-4 border-t border-indigo-100 flex flex-col gap-2.5 mt-2">
        <a href="tel:8767152209" class="flex items-center justify-center gap-2 p-3 bg-indigo-50 text-[#4f46e5] border border-indigo-200 rounded-xl font-bold">
          <span class="material-symbols-outlined text-lg">call</span> 8767152209
        </a>
        <a href="{{ route('home') }}#quote" class="flex items-center justify-center gap-2 p-3 bg-gradient-to-r from-[#4f46e5] to-[#7c3aed] text-white rounded-xl font-bold shadow-md shadow-indigo-500/20">
          Connect Us <span class="material-symbols-outlined text-sm">arrow_forward</span>
        </a>
      </div>
    </div>
  </div>

  <!-- HERO SECTION -->
  <section class="pt-36 pb-16 hero-gradient-vibrant border-b border-indigo-100/50">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 text-center">
      <div class="inline-flex items-center gap-2 bg-white/80 backdrop-blur-sm border border-indigo-200/60 rounded-full px-5 py-2 text-xs font-semibold text-[#4f46e5] mb-5 shadow-sm">
        <span class="material-symbols-outlined text-base">auto_awesome</span> CodeKrupa Tech Insights & Articles
      </div>
      <h1 class="text-3xl md:text-5xl lg:text-6xl font-extrabold text-[#1e1b4b] tracking-tight">
        Engineering, Cloud & <span class="text-gradient-primary">Digital Insights</span>
      </h1>
      <p class="text-[#4b5563] text-base md:text-lg max-w-2xl mx-auto mt-4 leading-relaxed">
        Explore in-depth articles on custom software engineering, ERP architectures, cloud automation, and business scaling.
      </p>

      <!-- SEARCH & FILTER BAR -->
      <div class="mt-10 max-w-3xl mx-auto">
        <form method="GET" action="{{ route('blogs.index') }}" class="glass-premium p-2.5 rounded-2xl flex flex-col sm:flex-row gap-2 border border-white/80 shadow-md">
          <div class="relative flex-1">
            <span class="material-symbols-outlined absolute left-3.5 top-3.5 text-gray-400">search</span>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search articles, keywords, or topics..." class="w-full pl-11 pr-4 py-3 bg-white/90 rounded-xl text-sm border-0 focus:ring-2 focus:ring-[#4f46e5] outline-none text-[#1e1b4b]" />
          </div>
          @if(request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}" />
          @endif
          <button type="submit" class="px-6 py-3 bg-gradient-to-r from-[#4f46e5] to-[#7c3aed] text-white font-bold rounded-xl text-sm shadow-md hover:shadow-lg transition">
            Search
          </button>
        </form>

        <!-- CATEGORIES PILLS -->
        <div class="flex flex-wrap items-center justify-center gap-2 mt-6">
          <a href="{{ route('blogs.index', request()->only('search')) }}" class="px-4 py-1.5 rounded-full text-xs font-bold transition {{ empty(request('category')) || request('category') === 'all' ? 'bg-[#4f46e5] text-white shadow-md shadow-indigo-500/20' : 'bg-white/80 text-[#4b5563] hover:bg-white hover:text-[#4f46e5] border border-indigo-100' }}">
            All Topics
          </a>
          @foreach($categories as $cat)
            <a href="{{ route('blogs.index', array_merge(request()->only('search'), ['category' => $cat])) }}" class="px-4 py-1.5 rounded-full text-xs font-bold transition {{ request('category') === $cat ? 'bg-[#4f46e5] text-white shadow-md shadow-indigo-500/20' : 'bg-white/80 text-[#4b5563] hover:bg-white hover:text-[#4f46e5] border border-indigo-100' }}">
              {{ $cat }}
            </a>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  <!-- BLOGS LISTING -->
  <section class="py-16 flex-1">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
      @if($blogs->isEmpty())
        <div class="text-center py-20 glass-premium rounded-3xl p-8 max-w-xl mx-auto">
          <span class="material-symbols-outlined text-5xl text-indigo-400">article</span>
          <h3 class="text-xl font-bold text-[#1e1b4b] mt-3">No articles found</h3>
          <p class="text-sm text-[#4b5563] mt-1">Try searching with a different keyword or category filter.</p>
          <a href="{{ route('blogs.index') }}" class="mt-6 inline-block px-5 py-2.5 bg-indigo-100 text-[#4f46e5] text-xs font-bold rounded-xl hover:bg-indigo-200 transition">View all articles</a>
        </div>
      @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          @foreach($blogs as $blog)
            <article class="glass-premium rounded-3xl overflow-hidden border border-white/70 card-hover flex flex-col justify-between">
              <div>
                <a href="{{ route('blogs.show', $blog->slug) }}" class="block relative overflow-hidden group">
                  <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="w-full h-52 object-cover group-hover:scale-105 transition duration-500" />
                  <div class="absolute top-4 left-4">
                    <span class="px-3 py-1 bg-white/90 backdrop-blur-md text-[#4f46e5] text-xs font-extrabold rounded-full shadow-sm">
                      {{ $blog->category }}
                    </span>
                  </div>
                </a>
                <div class="p-6">
                  <div class="flex items-center gap-3 text-xs text-[#64748b] font-medium mb-3">
                    <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">calendar_today</span> {{ $blog->published_at ? $blog->published_at->format('M d, Y') : $blog->created_at->format('M d, Y') }}</span>
                    <span>•</span>
                    <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">schedule</span> {{ $blog->read_time }}</span>
                  </div>
                  <h2 class="text-xl font-extrabold text-[#1e1b4b] hover:text-[#4f46e5] transition leading-snug line-clamp-2">
                    <a href="{{ route('blogs.show', $blog->slug) }}">{{ $blog->title }}</a>
                  </h2>
                  <p class="text-[#4b5563] text-sm mt-3 leading-relaxed line-clamp-3">
                    {{ $blog->excerpt }}
                  </p>
                </div>
              </div>

              <div class="px-6 pb-6 pt-2 border-t border-indigo-50/60 flex items-center justify-between mt-auto">
                <div class="flex items-center gap-2">
                  <div class="w-7 h-7 rounded-full bg-gradient-to-br from-[#4f46e5] to-[#7c3aed] text-white text-xs font-bold flex items-center justify-center">
                    {{ strtoupper(substr($blog->author_name, 0, 1)) }}
                  </div>
                  <span class="text-xs font-semibold text-[#1e1b4b]">{{ $blog->author_name }}</span>
                </div>
                <a href="{{ route('blogs.show', $blog->slug) }}" class="text-xs font-extrabold text-[#4f46e5] hover:text-[#7c3aed] flex items-center gap-1 transition">
                  Read Article <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
              </div>
            </article>
          @endforeach
        </div>

        <div class="mt-12">
          {{ $blogs->links() }}
        </div>
      @endif
    </div>
  </section>

  <!-- CTA BANNER -->
  <section class="py-16 bg-white/60 border-t border-indigo-100/50">
    <div class="max-w-5xl mx-auto px-6 text-center">
      <div class="glass-premium rounded-3xl p-8 md:p-12 border border-white/80 shadow-soft bg-gradient-to-r from-indigo-50/80 via-white/80 to-purple-50/80">
        <h3 class="text-2xl md:text-4xl font-extrabold text-[#1e1b4b]">Have a Software Project in Mind?</h3>
        <p class="text-[#4b5563] text-base max-w-xl mx-auto mt-3">Let's discuss how CodeKrupa can architect and build high-performance software for your business.</p>
        <div class="flex flex-wrap items-center justify-center gap-4 mt-6">
          <a href="{{ route('home') }}#quote" class="px-7 py-3.5 bg-gradient-to-r from-[#4f46e5] to-[#7c3aed] text-white font-bold rounded-2xl shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/35 transition hover:-translate-y-0.5 flex items-center gap-2 text-sm">
            <span>Connect With Our Team</span>
            <span class="material-symbols-outlined text-base">arrow_forward</span>
          </a>
          <a href="tel:8767152209" class="px-7 py-3.5 bg-white border border-indigo-200/80 text-[#1e1b4b] font-bold rounded-2xl hover:bg-indigo-50 transition hover:-translate-y-0.5 flex items-center gap-2 text-sm">
            <span class="material-symbols-outlined text-[#4f46e5]">call</span> 8767152209
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="bg-white/85 backdrop-blur-md text-[#1e1b4b] pt-16 pb-12 border-t border-indigo-100/40 mt-auto">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 grid grid-cols-1 md:grid-cols-4 gap-10 pb-12">
      <div>
        <div class="flex items-center gap-3">
          <div class="w-9 h-9 bg-gradient-to-br from-[#4f46e5] to-[#7c3aed] rounded-xl flex items-center justify-center shadow-md shadow-indigo-500/20"><span class="text-white font-black text-sm">CK</span></div>
          <span class="text-xl font-extrabold">CodeKrupa</span>
        </div>
        <p class="text-[#4b5563] text-sm mt-4 leading-relaxed">Premium software engineering and custom digital solutions for ambitious brands.</p>
      </div>
      <div>
        <h5 class="font-bold text-xs uppercase tracking-widest text-[#4f46e5]">Services</h5>
        <ul class="mt-4 space-y-2.5 text-[#4b5563] text-sm">
          <li><a href="{{ route('services') }}" class="hover:text-[#4f46e5] transition">Website Development</a></li>
          <li><a href="{{ route('services') }}" class="hover:text-[#4f46e5] transition">eCommerce Stores</a></li>
          <li><a href="{{ route('services') }}" class="hover:text-[#4f46e5] transition">Custom ERP & CRM</a></li>
          <li><a href="{{ route('services') }}" class="hover:text-[#4f46e5] transition">Mobile App Development</a></li>
        </ul>
      </div>
      <div>
        <h5 class="font-bold text-xs uppercase tracking-widest text-[#4f46e5]">Company</h5>
        <ul class="mt-4 space-y-2.5 text-[#4b5563] text-sm">
          <li><a href="{{ route('about') }}" class="hover:text-[#4f46e5] transition">About Us</a></li>
          <li><a href="{{ route('blogs.index') }}" class="hover:text-[#4f46e5] transition">Blogs & Insights</a></li>
          <li><a href="{{ route('portfolio') }}" class="hover:text-[#4f46e5] transition">Our Portfolio</a></li>
          <li><a href="{{ route('contact') }}" class="hover:text-[#4f46e5] transition">Contact Us</a></li>
        </ul>
      </div>
      <div>
        <h5 class="font-bold text-xs uppercase tracking-widest text-[#4f46e5]">Contact</h5>
        <ul class="mt-4 space-y-2.5 text-[#4b5563] text-sm">
          <li><a href="tel:8767152209" class="hover:text-[#4f46e5] font-bold text-[#1e1b4b] flex items-center gap-1.5 transition"><span class="material-symbols-outlined text-sm text-[#4f46e5]">call</span> 8767152209</a></li>
          <li><a href="mailto:support@codekrupa.com" class="hover:text-[#4f46e5] flex items-center gap-1.5 transition"><span class="material-symbols-outlined text-sm text-[#4f46e5]">mail</span> support@codekrupa.com</a></li>
          <li class="text-xs text-[#4b5563] leading-snug">53, Gajanan Nagar, behind Vidarbha Celebration, Dighori, Nagpur, Maharashtra, India</li>
        </ul>
      </div>
    </div>
    <div class="max-w-7xl mx-auto px-6 lg:px-12 pt-6 border-t border-indigo-100/50 flex flex-col md:flex-row justify-between text-[#94a3b8] text-xs font-semibold">
      <span>© {{ date('Y') }} CodeKrupa Technologies. All Rights Reserved.</span>
      <span class="mt-2 md:mt-0">Crafted for Maximum Impact & Business Growth</span>
    </div>
  </footer>

  <!-- FLOATING WHATSAPP & CALL -->
  <div class="fixed bottom-6 right-6 flex flex-col gap-3 z-40">
    <a href="https://wa.me/918767152209?text=Hi%20CodeKrupa%20team!" target="_blank" title="Chat on WhatsApp" class="w-13 h-13 p-3 bg-[#25D366] text-white rounded-2xl flex items-center justify-center shadow-xl shadow-green-500/25 hover:scale-110 transition duration-300">
      <svg class="whatsapp-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" style="width:26px;height:26px;fill:white;"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
    </a>
    <a href="tel:8767152209" title="Call 8767152209" class="w-13 h-13 p-3 bg-gradient-to-r from-[#4f46e5] to-[#7c3aed] text-white rounded-2xl flex items-center justify-center shadow-xl shadow-indigo-500/30 hover:scale-110 transition duration-300">
      <span class="material-symbols-outlined text-2xl">call</span>
    </a>
  </div>

  <script>
    const menuBtn = document.getElementById('menuBtn');
    const closeDrawer = document.getElementById('closeDrawer');
    const drawer = document.getElementById('drawer');
    const drawerContent = drawer.querySelector('div');

    menuBtn.addEventListener('click', () => {
      drawer.classList.remove('opacity-0','pointer-events-none');
      drawerContent.classList.remove('translate-x-full');
    });
    closeDrawer.addEventListener('click', () => {
      drawer.classList.add('opacity-0','pointer-events-none');
      drawerContent.classList.add('translate-x-full');
    });
  </script>
</body>
</html>
