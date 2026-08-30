<!DOCTYPE html>
<html class="scroll-smooth" lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $blog->title }} · CodeKrupa Tech Insights</title>
  
  <!-- Primary Meta Tags -->
  <meta name="title" content="{{ $blog->title }} · CodeKrupa Tech Insights" />
  <meta name="description" content="{{ $blog->excerpt ?? Str::limit(strip_tags($blog->content), 155) }}" />
  <meta name="keywords" content="{{ $blog->category }}, CodeKrupa blog, software development, {{ $blog->title }}" />
  <meta name="author" content="{{ $blog->author_name }}" />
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
  <meta property="og:type" content="article" />
  <meta property="og:url" content="{{ url()->current() }}" />
  <meta property="og:site_name" content="CodeKrupa Technologies" />
  <meta property="og:title" content="{{ $blog->title }}" />
  <meta property="og:description" content="{{ $blog->excerpt ?? Str::limit(strip_tags($blog->content), 155) }}" />
  <meta property="og:image" content="{{ $blog->image_url }}" />
  <meta property="og:locale" content="en_IN" />
  <meta property="article:published_time" content="{{ ($blog->published_at ?? $blog->created_at)->toIso8601String() }}" />
  <meta property="article:author" content="{{ $blog->author_name }}" />
  <meta property="article:section" content="{{ $blog->category }}" />

  <!-- Twitter / X -->
  <meta property="twitter:card" content="summary_large_image" />
  <meta property="twitter:url" content="{{ url()->current() }}" />
  <meta property="twitter:title" content="{{ $blog->title }}" />
  <meta property="twitter:description" content="{{ $blog->excerpt ?? Str::limit(strip_tags($blog->content), 155) }}" />
  <meta property="twitter:image" content="{{ $blog->image_url }}" />

  <!-- Schema.org JSON-LD Structured Data -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "BlogPosting",
    "headline": "{{ addslashes($blog->title) }}",
    "description": "{{ addslashes($blog->excerpt ?? Str::limit(strip_tags($blog->content), 155)) }}",
    "image": "{{ $blog->image_url }}",
    "datePublished": "{{ ($blog->published_at ?? $blog->created_at)->toIso8601String() }}",
    "dateModified": "{{ $blog->updated_at->toIso8601String() }}",
    "author": {
      "@@type": "Person",
      "name": "{{ addslashes($blog->author_name) }}"
    },
    "publisher": {
      "@@type": "Organization",
      "name": "CodeKrupa Technologies",
      "logo": {
        "@@type": "ImageObject",
        "url": "{{ asset('favicon.svg') }}"
      }
    },
    "mainEntityOfPage": {
      "@@type": "WebPage",
      "@@id": "{{ url()->current() }}"
    }
  }
  </script>

  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
  <style>
    * { font-family: 'Inter', system-ui, sans-serif; }
    .glass-premium {
      background: rgba(255,255,255,0.78);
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
    .blog-content h2, .blog-content h3, .blog-content h4 {
      color: #1e1b4b;
      font-weight: 800;
      margin-top: 2rem;
      margin-bottom: 1rem;
      line-height: 1.3;
    }
    .blog-content h2 { font-size: 1.75rem; }
    .blog-content h3 { font-size: 1.35rem; }
    .blog-content p {
      color: #374151;
      font-size: 1.0625rem;
      line-height: 1.8;
      margin-bottom: 1.5rem;
    }
    .blog-content ul {
      list-style-type: disc;
      padding-left: 1.5rem;
      margin-bottom: 1.5rem;
      color: #374151;
      line-height: 1.8;
    }
    .blog-content li { margin-bottom: 0.5rem; }
    .blog-content strong { color: #1e1b4b; font-weight: 700; }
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

        <a href="{{ route('contact') }}" class="inline-flex items-center gap-1.5 bg-gradient-to-r from-[#4f46e5] to-[#7c3aed] text-white px-4 sm:px-5 py-2.5 rounded-2xl font-bold shadow-lg shadow-indigo-500/20 hover:shadow-indigo-500/30 transition hover:-translate-y-0.5 text-xs sm:text-sm">
          <span>Connect Us</span>
          <span class="material-symbols-outlined text-sm sm:text-base">arrow_forward</span>
        </a>

        <button class="lg:hidden p-2 text-[#1e1b4b]" id="menuBtn">
          <span class="material-symbols-outlined">menu</span>
        </button>
      </div>
    </div>
  </nav>

  <!-- ARTICLE HEADER & BODY -->
  <main class="pt-32 pb-20 flex-1">
    <div class="max-w-4xl mx-auto px-6 lg:px-8">
      <!-- BREADCRUMBS -->
      <nav class="flex items-center gap-2 text-xs font-semibold text-[#64748b] mb-6">
        <a href="{{ route('home') }}" class="hover:text-[#4f46e5]">Home</a>
        <span>/</span>
        <a href="{{ route('blogs.index') }}" class="hover:text-[#4f46e5]">Blogs</a>
        <span>/</span>
        <span class="text-[#4f46e5] truncate max-w-xs">{{ $blog->title }}</span>
      </nav>

      <!-- ARTICLE META -->
      <div class="mb-6">
        <span class="inline-block px-3.5 py-1.5 bg-indigo-100/90 text-[#4f46e5] text-xs font-extrabold rounded-full mb-4">
          {{ $blog->category }}
        </span>
        <h1 class="text-3xl md:text-5xl font-extrabold text-[#1e1b4b] leading-tight tracking-tight">
          {{ $blog->title }}
        </h1>
        <div class="flex flex-wrap items-center gap-4 mt-6 pt-6 border-t border-indigo-100/70 text-sm text-[#4b5563]">
          <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#4f46e5] to-[#7c3aed] text-white text-xs font-bold flex items-center justify-center">
              {{ strtoupper(substr($blog->author_name, 0, 1)) }}
            </div>
            <span class="font-bold text-[#1e1b4b]">{{ $blog->author_name }}</span>
          </div>
          <span>•</span>
          <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-base">calendar_today</span> {{ $blog->published_at ? $blog->published_at->format('F d, Y') : $blog->created_at->format('F d, Y') }}</span>
          <span>•</span>
          <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-base">schedule</span> {{ $blog->read_time }}</span>
        </div>
      </div>

      <!-- FEATURED IMAGE -->
      @if($blog->featured_image)
        <div class="rounded-3xl overflow-hidden glass-premium border border-white/80 shadow-soft mb-10">
          <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="w-full max-h-[480px] object-cover" />
        </div>
      @endif

      <!-- ARTICLE CONTENT -->
      <div class="glass-premium rounded-3xl p-8 md:p-12 border border-white/80 shadow-soft mb-12">
        <div class="blog-content leading-relaxed">
          {!! nl2br(e($blog->content)) !!}
        </div>

        <!-- SHARE / SOCIAL -->
        <div class="mt-12 pt-8 border-t border-indigo-100 flex flex-wrap items-center justify-between gap-4">
          <div class="flex items-center gap-2">
            <span class="text-xs font-bold uppercase tracking-wider text-[#64748b]">Share Article:</span>
            <a href="https://wa.me/?text={{ urlencode($blog->title . ' - ' . url()->current()) }}" target="_blank" class="p-2 bg-[#25D366] text-white rounded-xl text-xs font-bold hover:opacity-90 transition flex items-center gap-1">
              <svg class="whatsapp-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px;fill:white;"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg> WhatsApp
            </a>
            <a href="https://twitter.com/intent/tweet?text={{ urlencode($blog->title) }}&url={{ urlencode(url()->current()) }}" target="_blank" class="px-3 py-2 bg-black text-white rounded-xl text-xs font-bold hover:bg-gray-800 transition">
              𝕏 Post
            </a>
            <button onclick="navigator.clipboard.writeText(window.location.href); alert('Article link copied to clipboard!');" class="px-3 py-2 bg-indigo-100 text-[#4f46e5] rounded-xl text-xs font-bold hover:bg-indigo-200 transition flex items-center gap-1">
              <span class="material-symbols-outlined text-sm">link</span> Copy Link
            </button>
          </div>
          <a href="{{ route('blogs.index') }}" class="text-xs font-bold text-[#4f46e5] hover:text-[#7c3aed] flex items-center gap-1 transition">
            <span class="material-symbols-outlined text-sm">arrow_back</span> All Articles
          </a>
        </div>
      </div>

      <!-- RELATED ARTICLES -->
      @if($relatedBlogs->isNotEmpty())
        <div class="mt-16">
          <h3 class="text-2xl font-extrabold text-[#1e1b4b] mb-6">Related Articles</h3>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedBlogs as $rel)
              <a href="{{ route('blogs.show', $rel->slug) }}" class="glass-premium rounded-2xl p-5 border border-white/70 hover:shadow-lg transition flex flex-col justify-between group">
                <div>
                  <span class="text-[11px] font-extrabold text-[#4f46e5]">{{ $rel->category }}</span>
                  <h4 class="text-sm font-bold text-[#1e1b4b] group-hover:text-[#4f46e5] transition mt-1 line-clamp-2">{{ $rel->title }}</h4>
                </div>
                <div class="mt-4 pt-3 border-t border-indigo-50 text-[11px] text-[#64748b] flex justify-between items-center">
                  <span>{{ $rel->published_at ? $rel->published_at->format('M d, Y') : $rel->created_at->format('M d, Y') }}</span>
                  <span class="font-bold text-[#4f46e5] flex items-center gap-0.5">Read <span class="material-symbols-outlined text-xs">arrow_forward</span></span>
                </div>
              </a>
            @endforeach
          </div>
        </div>
      @endif

      <!-- CONNECT US CTA -->
      <div class="mt-16 glass-premium rounded-3xl p-8 md:p-10 border border-white/80 shadow-soft bg-gradient-to-r from-indigo-50/90 via-purple-50/70 to-pink-50/60 text-center">
        <h3 class="text-2xl md:text-3xl font-extrabold text-[#1e1b4b]">Ready to Automate & Scale Your Business?</h3>
        <p class="text-[#4b5563] text-sm md:text-base max-w-xl mx-auto mt-2">Connect directly with our senior software architects to plan your next solution.</p>
        <div class="flex flex-wrap items-center justify-center gap-4 mt-6">
          <a href="{{ route('contact') }}" class="px-7 py-3.5 bg-gradient-to-r from-[#4f46e5] to-[#7c3aed] text-white font-bold rounded-2xl shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/35 transition hover:-translate-y-0.5 flex items-center gap-2 text-sm">
            <span>Connect Us Now</span>
            <span class="material-symbols-outlined text-base">arrow_forward</span>
          </a>
          <a href="tel:8767152209" class="px-7 py-3.5 bg-white border border-indigo-200/80 text-[#1e1b4b] font-bold rounded-2xl hover:bg-indigo-50 transition hover:-translate-y-0.5 flex items-center gap-2 text-sm">
            <span class="material-symbols-outlined text-[#4f46e5]">call</span> 8767152209
          </a>
        </div>
      </div>
    </div>
  </main>

  <!-- FOOTER -->
  <footer class="bg-white/85 backdrop-blur-md text-[#1e1b4b] pt-12 pb-10 border-t border-indigo-100/40">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 flex flex-col md:flex-row items-center justify-between gap-4 text-xs font-semibold text-[#64748b]">
      <div class="flex items-center gap-2 text-[#1e1b4b] font-bold">
        <div class="w-7 h-7 bg-gradient-to-br from-[#4f46e5] to-[#7c3aed] rounded-lg flex items-center justify-center text-white text-xs font-black">CK</div>
        <span>CodeKrupa Technologies</span>
      </div>
      <span>Direct Call: <a href="tel:8767152209" class="text-[#4f46e5] font-bold">8767152209</a> • Support: support@codekrupa.com</span>
      <span>© {{ date('Y') }} All Rights Reserved.</span>
    </div>
  </footer>

  <!-- FLOATING CALL & WHATSAPP -->
  <div class="fixed bottom-6 right-6 flex flex-col gap-3 z-40">
    <a href="https://wa.me/918767152209?text=Hi%20CodeKrupa%20team!" target="_blank" class="w-13 h-13 p-3 bg-[#25D366] text-white rounded-2xl flex items-center justify-center shadow-xl shadow-green-500/25 hover:scale-110 transition duration-300">
      <svg class="whatsapp-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" style="width:26px;height:26px;fill:white;"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
    </a>
    <a href="tel:8767152209" class="w-13 h-13 p-3 bg-gradient-to-r from-[#4f46e5] to-[#7c3aed] text-white rounded-2xl flex items-center justify-center shadow-xl shadow-indigo-500/30 hover:scale-110 transition duration-300">
      <span class="material-symbols-outlined text-2xl">call</span>
    </a>
  </div>
</body>
</html>
