<!DOCTYPE html>
<html class="scroll-smooth" lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CodeKrupa · Custom Software, Cloud ERP & Web Development Company in Nagpur</title>
  
  <!-- Primary Meta Tags -->
  <meta name="title" content="CodeKrupa · Custom Software, Cloud ERP & Web Development Company in Nagpur" />
  <meta name="description" content="CodeKrupa Technologies architects and builds custom software, cloud ERP & CRM platforms, eCommerce websites, mobile apps, and business automation solutions. Direct architect support at 8767152209." />
  <meta name="keywords" content="CodeKrupa, software company Nagpur, custom software development, cloud ERP Nagpur, CRM solutions, web development Maharashtra, eCommerce store development, mobile app development Flutter, IT company Dighori Nagpur" />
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
  <meta property="og:title" content="CodeKrupa · Custom Software, Cloud ERP & Web Development Company in Nagpur" />
  <meta property="og:description" content="Empowering modern businesses with bespoke software, cloud ERPs, high-converting eCommerce stores, and mobile apps." />
  <meta property="og:image" content="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1200&q=80" />
  <meta property="og:locale" content="en_IN" />

  <!-- Twitter / X -->
  <meta property="twitter:card" content="summary_large_image" />
  <meta property="twitter:url" content="{{ url()->current() }}" />
  <meta property="twitter:title" content="CodeKrupa · Custom Software, Cloud ERP & Web Development Company in Nagpur" />
  <meta property="twitter:description" content="Empowering modern businesses with bespoke software, cloud ERPs, high-converting eCommerce stores, and mobile apps." />
  <meta property="twitter:image" content="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1200&q=80" />

  <!-- Schema.org JSON-LD Structured Data -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "SoftwareApplication",
    "name": "CodeKrupa Technologies",
    "url": "{{ url('/') }}",
    "logo": "{{ asset('favicon.svg') }}",
    "description": "Custom Software Development, Cloud ERP, CRM, and Mobile Apps",
    "telephone": "+91-8767152209",
    "email": "support@codekrupa.com",
    "address": {
      "@@type": "PostalAddress",
      "streetAddress": "53, Gajanan Nagar, behind Vidarbha Celebration, Dighori",
      "addressLocality": "Nagpur",
      "addressRegion": "Maharashtra",
      "addressCountry": "IN"
    },
    "openingHoursSpecification": {
      "@@type": "OpeningHoursSpecification",
      "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"],
      "opens": "09:00",
      "closes": "19:00"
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
    .text-gradient-accent {
      background: linear-gradient(145deg, #d946ef 0%, #f59e0b 80%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .floating-soft { animation: floatGlow 7s ease-in-out infinite; }
    @keyframes floatGlow { 0%{transform:translateY(0px) scale(1); opacity:0.8} 50%{transform:translateY(-16px) scale(1.02); opacity:1} 100%{transform:translateY(0px) scale(1); opacity:0.8} }
    .hover-lift { transition: all 0.4s cubic-bezier(0.25,0.46,0.45,0.94); }
    .hover-lift:hover { transform:translateY(-6px); box-shadow:0 30px 60px -20px rgba(79,70,229,0.2); }
    .scroll-reveal { opacity:0; transform:translateY(30px); transition: all 0.8s cubic-bezier(0.22,1,0.36,1); }
    .scroll-reveal.active { opacity:1; transform:translateY(0); }
    .scroll-reveal-left { opacity:0; transform:translateX(-30px); transition: all 0.8s cubic-bezier(0.22,1,0.36,1); }
    .scroll-reveal-left.active { opacity:1; transform:translateX(0); }
    .hero-grid-bg {
      background-image: linear-gradient(rgba(99,102,241,0.05) 1px, transparent 1px),
                        linear-gradient(90deg, rgba(99,102,241,0.05) 1px, transparent 1px);
      background-size: 60px 60px;
    }
    .badge-glow { box-shadow: 0 0 30px rgba(99,102,241,0.1); }
    .tech-icon-bg {
      background: rgba(255,255,255,0.5);
      backdrop-filter: blur(4px);
      border: 1px solid rgba(255,255,255,0.6);
    }
    .floating-tech { animation: floatTech 12s ease-in-out infinite; }
    @keyframes floatTech {
      0%{transform:translate(0,0) rotate(0deg)}
      33%{transform:translate(10px,-15px) rotate(3deg)}
      66%{transform:translate(-5px,10px) rotate(-2deg)}
      100%{transform:translate(0,0) rotate(0deg)}
    }
    .whatsapp-icon svg { width:22px; height:22px; fill:white; }
    .shadow-soft { box-shadow: 0 20px 60px -15px rgba(79,70,229,0.1); }
    .card-hover { transition: all 0.4s cubic-bezier(0.25,0.46,0.45,0.94); }
    .card-hover:hover { transform: translateY(-6px); box-shadow: 0 30px 60px -20px rgba(79,70,229,0.15); }
  </style>
</head>
<body class="bg-[#faf5ff] text-[#1e1b4b] overflow-x-hidden antialiased">

  <!-- NAV (vibrant theme) -->
  <nav class="fixed top-0 w-full z-50 bg-white/85 backdrop-blur-xl border-b border-indigo-100/50 shadow-sm transition-all">
    <div class="flex items-center justify-between px-5 md:px-12 py-3.5 max-w-7xl mx-auto">
      <a href="{{ route('home') }}" class="flex items-center gap-3 group">
        <div class="w-10 h-10 bg-gradient-to-br from-[#4f46e5] to-[#7c3aed] rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-500/20 group-hover:scale-105 transition">
          <span class="text-white text-xl font-black tracking-tight">CK</span>
        </div>
        <span class="text-2xl font-extrabold tracking-tight text-[#1e1b4b]">CodeKrupa</span>
      </a>

      <div class="hidden lg:flex items-center gap-8 text-sm font-semibold">
        <a class="text-[#4f46e5] font-bold border-b-2 border-[#4f46e5] pb-0.5 transition" href="{{ route('home') }}">Home</a>
        <a class="text-[#4b5563] hover:text-[#4f46e5] transition" href="{{ route('services') }}">Services</a>
        <a class="text-[#4b5563] hover:text-[#4f46e5] transition" href="{{ route('portfolio') }}">Portfolio</a>
        <a class="text-[#4b5563] hover:text-[#4f46e5] transition" href="{{ route('about') }}">About</a>
        <a class="text-[#4b5563] hover:text-[#4f46e5] transition" href="{{ route('blogs.index') }}">Blogs</a>
        <a class="text-[#4b5563] hover:text-[#4f46e5] transition" href="{{ route('contact') }}">Contact</a>
      </div>

      <div class="flex items-center gap-3 sm:gap-4">
        <!-- Direct Mobile Number with Call Icon -->
        <a href="tel:8767152209" class="hidden sm:inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-indigo-50/80 hover:bg-indigo-100/80 border border-indigo-200/60 text-[#1e1b4b] hover:text-[#4f46e5] font-bold text-sm transition group">
          <span class="material-symbols-outlined text-[#4f46e5] text-lg group-hover:rotate-12 transition-transform">call</span>
          <span class="tracking-wide">8767152209</span>
        </a>

        <!-- WhatsApp Quick Link -->
        <a href="https://wa.me/918767152209?text=Hi%20CodeKrupa%20team!" target="_blank" title="WhatsApp Us" class="p-2.5 bg-[#25D366] text-white rounded-xl shadow-md shadow-green-500/20 hover:shadow-green-500/30 transition hover:-translate-y-0.5 flex items-center justify-center">
          <svg class="whatsapp-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;fill:white;"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
        </a>

        <!-- Connect Us Button (Redirects to Contact Form) -->
        <a href="#quote" class="inline-flex items-center gap-1.5 bg-gradient-to-r from-[#4f46e5] to-[#7c3aed] text-white px-4 sm:px-5 py-2.5 rounded-2xl font-bold shadow-lg shadow-indigo-500/20 hover:shadow-indigo-500/30 transition hover:-translate-y-0.5 text-xs sm:text-sm">
          <span>Connect Us</span>
          <span class="material-symbols-outlined text-sm sm:text-base">arrow_forward</span>
        </a>

        <button class="lg:hidden p-2 text-[#1e1b4b]" id="menuBtn" aria-label="Open Navigation">
          <span class="material-symbols-outlined">menu</span>
        </button>
      </div>
    </div>
  </nav>

  <!-- MOBILE DRAWER (vibrant) -->
  <div class="fixed inset-0 z-[60] bg-black/30 backdrop-blur-sm transition-opacity opacity-0 pointer-events-none" id="drawer">
    <div class="absolute right-0 h-full w-80 bg-white/95 backdrop-blur-xl flex flex-col p-6 gap-3 transform translate-x-full transition-transform shadow-2xl overflow-y-auto">
      <div class="flex justify-between items-center mb-4">
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 bg-gradient-to-br from-[#4f46e5] to-[#7c3aed] rounded-xl flex items-center justify-center">
            <span class="text-white text-sm font-black">CK</span>
          </div>
          <span class="text-lg font-extrabold text-[#1e1b4b]">CodeKrupa</span>
        </div>
        <button class="material-symbols-outlined p-2 hover:bg-indigo-50 rounded-full text-[#1e1b4b]" id="closeDrawer">close</button>
      </div>

      <a class="flex items-center gap-3 p-3 bg-gradient-to-r from-[#4f46e5] to-[#7c3aed] text-white rounded-xl font-bold drawer-link" href="{{ route('home') }}"><span class="material-symbols-outlined text-xl">home</span> Home</a>
      <a class="flex items-center gap-3 p-3 text-[#1e1b4b] hover:bg-indigo-50 rounded-xl transition drawer-link" href="{{ route('services') }}"><span class="material-symbols-outlined text-xl">settings_suggest</span> Services</a>
      <a class="flex items-center gap-3 p-3 text-[#1e1b4b] hover:bg-indigo-50 rounded-xl transition drawer-link" href="{{ route('portfolio') }}"><span class="material-symbols-outlined text-xl">deployed_code</span> Portfolio</a>
      <a class="flex items-center gap-3 p-3 text-[#1e1b4b] hover:bg-indigo-50 rounded-xl transition drawer-link" href="{{ route('about') }}"><span class="material-symbols-outlined text-xl">info</span> About</a>
      <a class="flex items-center gap-3 p-3 text-[#1e1b4b] hover:bg-indigo-50 rounded-xl transition drawer-link" href="{{ route('blogs.index') }}"><span class="material-symbols-outlined text-xl">article</span> Blogs</a>
      <a class="flex items-center gap-3 p-3 text-[#1e1b4b] hover:bg-indigo-50 rounded-xl transition drawer-link" href="{{ route('contact') }}"><span class="material-symbols-outlined text-xl">contact_mail</span> Contact</a>

      <div class="pt-4 border-t border-indigo-100 flex flex-col gap-2.5 mt-2">
        <a href="tel:8767152209" class="flex items-center justify-center gap-2 p-3 bg-indigo-50 text-[#4f46e5] border border-indigo-200 rounded-xl font-bold">
          <span class="material-symbols-outlined text-lg">call</span> 8767152209
        </a>
        <a href="#quote" class="flex items-center justify-center gap-2 p-3 bg-gradient-to-r from-[#4f46e5] to-[#7c3aed] text-white rounded-xl font-bold drawer-link shadow-md shadow-indigo-500/20">
          Connect Us <span class="material-symbols-outlined text-sm">arrow_forward</span>
        </a>
        <a href="https://wa.me/918767152209?text=Hi%20CodeKrupa%20team!" target="_blank" class="flex items-center justify-center gap-2 p-3 bg-[#25D366] text-white rounded-xl font-bold">
          <svg class="whatsapp-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;fill:white;"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
          WhatsApp Us
        </a>
      </div>
    </div>
  </div>

  <!-- ============ HERO (vibrant) ============ -->
  <section class="relative pt-36 pb-20 lg:pt-32 lg:pb-32 overflow-hidden hero-gradient-vibrant hero-grid-bg">
    <!-- floating tech elements -->
    <div class="absolute top-12 left-8 md:left-14 w-16 md:w-20 h-16 md:h-20 tech-icon-bg rounded-2xl flex items-center justify-center floating-tech opacity-60"><span class="text-2xl md:text-3xl">⚛️</span></div>
    <div class="absolute bottom-20 right-8 md:right-16 w-14 md:w-16 h-14 md:h-16 tech-icon-bg rounded-2xl flex items-center justify-center floating-tech opacity-50" style="animation-delay:2s"><span class="text-xl md:text-2xl">☁️</span></div>
    <div class="absolute top-1/3 right-1/4 w-12 h-12 tech-icon-bg rounded-full flex items-center justify-center floating-tech opacity-55" style="animation-delay:4s"><span class="text-xl">🧩</span></div>
    <div class="absolute top-1/4 left-1/3 w-14 h-14 tech-icon-bg rounded-xl flex items-center justify-center floating-tech opacity-50" style="animation-delay:1s"><span class="text-2xl">📱</span></div>
    <div class="absolute top-0 -left-20 w-96 h-96 bg-indigo-500/5 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-80 h-80 bg-purple-400/5 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-6 lg:px-12 z-10">
      <div class="flex flex-col items-center text-center max-w-5xl mx-auto scroll-reveal">
        <div class="inline-flex items-center gap-2 bg-white/80 backdrop-blur-sm border border-indigo-200/60 rounded-full px-5 py-2 text-xs md:text-sm font-semibold text-[#4f46e5] mb-6 badge-glow">
          <span class="w-2.5 h-2.5 bg-[#4f46e5] rounded-full animate-pulse"></span>
          Next‑Gen Software Engineering & Business Automation
        </div>
        <h1 class="text-4xl md:text-6xl lg:text-7xl font-extrabold leading-[1.1] tracking-tight text-[#1e1b4b]">
          We Build Powerful <br />
          <span class="text-gradient-primary">Software That Helps</span> <br />
          Businesses Grow Faster
        </h1>
        <p class="text-[#4b5563] text-lg md:text-xl max-w-3xl mt-6 leading-relaxed">
          CodeKrupa Technologies delivers modern digital solutions that help startups, local businesses, and enterprises establish a strong online presence and automate their business processes.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-4 mt-8">
          <a href="#quote" class="px-8 py-4 bg-gradient-to-r from-[#4f46e5] to-[#7c3aed] text-white font-bold rounded-2xl shadow-xl shadow-indigo-500/20 hover:shadow-indigo-500/30 transition hover:-translate-y-1 flex items-center gap-2">
            Get Free Consultation <span class="material-symbols-outlined text-xl">arrow_forward</span>
          </a>
          <a href="tel:8767152209" class="px-8 py-4 bg-white/80 backdrop-blur-sm border border-indigo-200/60 text-[#1e1b4b] hover:text-[#4f46e5] font-bold rounded-2xl hover:bg-white transition hover:-translate-y-1 flex items-center gap-2 shadow-sm">
            <span class="material-symbols-outlined text-[#4f46e5]">call</span> Direct Call: 8767152209
          </a>
        </div>
        <div class="flex flex-wrap justify-center gap-6 mt-10 text-sm font-medium text-[#4b5563]">
          <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[#4f46e5] text-base">check_circle</span> 50+ Projects Delivered</span>
          <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[#4f46e5] text-base">check_circle</span> Experienced Developers</span>
          <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[#4f46e5] text-base">check_circle</span> Fast Delivery</span>
          <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[#4f46e5] text-base">check_circle</span> 24/7 Dedicated Support</span>
        </div>
      </div>

      <!-- service badges -->
      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3.5 mt-16 max-w-5xl mx-auto">
        <div class="glass-premium rounded-2xl p-4 text-center hover-lift transition-all border border-white/60 scroll-reveal"><span class="text-2xl block">🌐</span><p class="text-xs font-bold text-[#1e1b4b] mt-1.5">Websites</p></div>
        <div class="glass-premium rounded-2xl p-4 text-center hover-lift transition-all border border-white/60 scroll-reveal" style="transition-delay:50ms"><span class="text-2xl block">🛒</span><p class="text-xs font-bold text-[#1e1b4b] mt-1.5">eCommerce</p></div>
        <div class="glass-premium rounded-2xl p-4 text-center hover-lift transition-all border border-white/60 scroll-reveal" style="transition-delay:100ms"><span class="text-2xl block">📱</span><p class="text-xs font-bold text-[#1e1b4b] mt-1.5">Mobile Apps</p></div>
        <div class="glass-premium rounded-2xl p-4 text-center hover-lift transition-all border border-white/60 scroll-reveal" style="transition-delay:150ms"><span class="text-2xl block">💻</span><p class="text-xs font-bold text-[#1e1b4b] mt-1.5">Custom Software</p></div>
        <div class="glass-premium rounded-2xl p-4 text-center hover-lift transition-all border border-white/60 scroll-reveal" style="transition-delay:200ms"><span class="text-2xl block">🏢</span><p class="text-xs font-bold text-[#1e1b4b] mt-1.5">ERP Systems</p></div>
        <div class="glass-premium rounded-2xl p-4 text-center hover-lift transition-all border border-white/60 scroll-reveal" style="transition-delay:250ms"><span class="text-2xl block">👥</span><p class="text-xs font-bold text-[#1e1b4b] mt-1.5">CRM Solutions</p></div>
      </div>
    </div>
  </section>

  <!-- ============ HELPING LOCAL BUSINESSES ============ -->
  <section class="py-20 lg:py-28 bg-white/50 border-y border-indigo-100/30" id="about">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        <div class="scroll-reveal-left">
          <span class="text-[#4f46e5] font-bold text-xs tracking-[0.2em] uppercase">Local Business Transformation</span>
          <h2 class="text-3xl md:text-5xl font-extrabold mt-3 leading-tight text-[#1e1b4b]">Helping Businesses <span class="text-gradient-primary">Go Digital</span></h2>
          <p class="text-[#4b5563] text-lg mt-4 leading-relaxed">
            Whether you own a retail store, clinic, restaurant, gym, salon, manufacturing unit, educational institute, or professional service—we help you establish a high-converting digital presence and reach more customers.
          </p>
          <p class="text-[#4b5563] text-base mt-4 leading-relaxed border-l-2 border-indigo-400/30 pl-4">
            At CodeKrupa Technologies, we eliminate technical roadblocks by creating modern websites, online booking systems, eCommerce stores, billing portals, ERP solutions, CRM software, and custom business applications.
          </p>
          <div class="grid grid-cols-2 gap-3 mt-8">
            <div class="flex items-center gap-2 text-sm text-[#1e1b4b] font-medium"><span class="text-[#4f46e5] font-bold">✔</span> Business Website</div>
            <div class="flex items-center gap-2 text-sm text-[#1e1b4b] font-medium"><span class="text-[#4f46e5] font-bold">✔</span> Online Store</div>
            <div class="flex items-center gap-2 text-sm text-[#1e1b4b] font-medium"><span class="text-[#4f46e5] font-bold">✔</span> Booking System</div>
            <div class="flex items-center gap-2 text-sm text-[#1e1b4b] font-medium"><span class="text-[#4f46e5] font-bold">✔</span> Billing Software</div>
            <div class="flex items-center gap-2 text-sm text-[#1e1b4b] font-medium"><span class="text-[#4f46e5] font-bold">✔</span> Inventory Management</div>
            <div class="flex items-center gap-2 text-sm text-[#1e1b4b] font-medium"><span class="text-[#4f46e5] font-bold">✔</span> ERP Solution</div>
            <div class="flex items-center gap-2 text-sm text-[#1e1b4b] font-medium"><span class="text-[#4f46e5] font-bold">✔</span> CRM Solution</div>
            <div class="flex items-center gap-2 text-sm text-[#1e1b4b] font-medium"><span class="text-[#4f46e5] font-bold">✔</span> Android & iOS Apps</div>
          </div>
        </div>
        <div class="relative scroll-reveal flex justify-center">
          <div class="relative w-full max-w-md">
            <div class="glass-premium rounded-3xl p-6 border border-white/60 shadow-soft">
              <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=600&q=80" alt="local business digital" class="rounded-2xl w-full h-auto object-cover" />
              <div class="absolute -bottom-4 -left-4 bg-white/95 backdrop-blur-md p-4 rounded-2xl border border-white/60 flex items-center gap-3 shadow-soft">
                <span class="text-3xl">🏪</span>
                <div><p class="text-xs font-bold text-[#1e1b4b]">Offline → Digital</p><p class="text-[10px] text-[#4b5563]">Fast Transformation</p></div>
              </div>
              <div class="absolute -top-4 -right-4 bg-indigo-100/90 backdrop-blur-md p-3 rounded-2xl border border-indigo-200/50 shadow-sm"><span class="text-2xl">🚀</span></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ WHAT WE DO ============ -->
  <section class="py-20 lg:py-28 bg-[#faf5ff]" id="services">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
      <div class="text-center max-w-3xl mx-auto scroll-reveal">
        <span class="text-[#4f46e5] font-bold text-xs tracking-[0.25em] uppercase">What We Do</span>
        <h2 class="text-3xl md:text-5xl font-extrabold mt-3 text-[#1e1b4b]">Complete Digital Solutions <span class="text-gradient-primary">Under One Roof</span></h2>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mt-16">
        <div class="glass-premium rounded-2xl p-6 border border-white/60 card-hover scroll-reveal"><span class="text-3xl block">🌐</span><h4 class="text-lg font-bold mt-3 text-[#1e1b4b]">Website Development</h4><p class="text-[#4b5563] text-sm mt-1">Corporate, Business, Portfolio, Landing Pages</p></div>
        <div class="glass-premium rounded-2xl p-6 border border-white/60 card-hover scroll-reveal" style="transition-delay:60ms"><span class="text-3xl block">🛒</span><h4 class="text-lg font-bold mt-3 text-[#1e1b4b]">eCommerce Development</h4><p class="text-[#4b5563] text-sm mt-1">Online stores with secure payment integration</p></div>
        <div class="glass-premium rounded-2xl p-6 border border-white/60 card-hover scroll-reveal" style="transition-delay:120ms"><span class="text-3xl block">🏢</span><h4 class="text-lg font-bold mt-3 text-[#1e1b4b]">ERP Development</h4><p class="text-[#4b5563] text-sm mt-1">Inventory, HR, Sales, Accounting</p></div>
        <div class="glass-premium rounded-2xl p-6 border border-white/60 card-hover scroll-reveal" style="transition-delay:180ms"><span class="text-3xl block">💻</span><h4 class="text-lg font-bold mt-3 text-[#1e1b4b]">Custom Software</h4><p class="text-[#4b5563] text-sm mt-1">Tailor-made business applications</p></div>
        <div class="glass-premium rounded-2xl p-6 border border-white/60 card-hover scroll-reveal" style="transition-delay:240ms"><span class="text-3xl block">📱</span><h4 class="text-lg font-bold mt-3 text-[#1e1b4b]">Mobile App Development</h4><p class="text-[#4b5563] text-sm mt-1">Android & iOS Apps</p></div>
        <div class="glass-premium rounded-2xl p-6 border border-white/60 card-hover scroll-reveal" style="transition-delay:300ms"><span class="text-3xl block">👥</span><h4 class="text-lg font-bold mt-3 text-[#1e1b4b]">CRM Development</h4><p class="text-[#4b5563] text-sm mt-1">Customer management systems</p></div>
        <div class="glass-premium rounded-2xl p-6 border border-white/60 card-hover scroll-reveal" style="transition-delay:360ms"><span class="text-3xl block">🎨</span><h4 class="text-lg font-bold mt-3 text-[#1e1b4b]">UI/UX Design</h4><p class="text-[#4b5563] text-sm mt-1">Modern responsive interfaces</p></div>
        <div class="glass-premium rounded-2xl p-6 border border-white/60 card-hover scroll-reveal" style="transition-delay:420ms"><span class="text-3xl block">🔗</span><h4 class="text-lg font-bold mt-3 text-[#1e1b4b]">API Integration</h4><p class="text-[#4b5563] text-sm mt-1">Payment Gateways, WhatsApp, Zoho, Google APIs</p></div>
      </div>
    </div>
  </section>

  <!-- ============ PORTFOLIO ============ -->
  <section class="py-20 lg:py-28 bg-white/50 border-y border-indigo-100/30" id="portfolio">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
      <div class="text-center max-w-3xl mx-auto scroll-reveal">
        <span class="text-[#4f46e5] font-bold text-xs tracking-[0.25em] uppercase">Selected Work</span>
        <h2 class="text-3xl md:text-5xl font-extrabold mt-3 text-[#1e1b4b]">Impact <span class="text-gradient-primary">Showcase</span></h2>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-16">
        <div class="glass-premium rounded-2xl overflow-hidden border border-white/60 card-hover scroll-reveal">
          <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&q=80" class="w-full h-56 object-cover" alt="FinCore project" />
          <div class="p-5"><span class="text-xs text-[#4f46e5] font-bold">Laravel · React · Node</span><h4 class="text-xl font-bold mt-1 text-[#1e1b4b]">FinCore Platform</h4></div>
        </div>
        <div class="glass-premium rounded-2xl overflow-hidden border border-white/60 card-hover scroll-reveal" style="transition-delay:60ms">
          <img src="https://images.unsplash.com/photo-1559136555-9303baea8ebd?w=600&q=80" class="w-full h-56 object-cover" alt="HealthSync project" />
          <div class="p-5"><span class="text-xs text-[#4f46e5] font-bold">Flutter · Firebase · Cloud</span><h4 class="text-xl font-bold mt-1 text-[#1e1b4b]">HealthSync Healthcare</h4></div>
        </div>
        <div class="glass-premium rounded-2xl overflow-hidden border border-white/60 card-hover scroll-reveal" style="transition-delay:120ms">
          <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=600&q=80" class="w-full h-56 object-cover" alt="Nova Analytics project" />
          <div class="p-5"><span class="text-xs text-[#4f46e5] font-bold">Python · AI · Automation</span><h4 class="text-xl font-bold mt-1 text-[#1e1b4b]">Nova Analytics</h4></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ GET IN TOUCH / QUOTE ============ -->
  <section class="py-20 lg:py-28 bg-[#faf5ff]" id="contact">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
        <div class="scroll-reveal-left">
          <span class="text-[#4f46e5] font-bold text-xs tracking-[0.2em] uppercase">Get In Touch</span>
          <h2 class="text-3xl md:text-5xl font-extrabold mt-3 leading-tight text-[#1e1b4b]">Let’s Build <span class="text-gradient-primary">Together</span></h2>
          <p class="text-[#4b5563] text-lg mt-4 leading-relaxed">Ready to turn your idea into a market‑leading product? Reach out to our engineering team directly.</p>

          <div class="mt-8 space-y-4">
            <div class="flex items-center gap-4 p-4 glass-premium rounded-2xl border border-white/60">
              <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center text-[#4f46e5]">
                <span class="material-symbols-outlined text-2xl">call</span>
              </div>
              <div>
                <p class="text-xs font-semibold text-[#4b5563] uppercase tracking-wider">Direct Phone</p>
                <a href="tel:8767152209" class="text-lg font-extrabold text-[#1e1b4b] hover:text-[#4f46e5] transition tracking-wide">8767152209</a>
              </div>
            </div>

            <div class="flex items-center gap-4 p-4 glass-premium rounded-2xl border border-white/60">
              <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center text-[#25D366]">
                <svg class="whatsapp-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" style="width:24px;height:24px;fill:#25D366;"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
              </div>
              <div>
                <p class="text-xs font-semibold text-[#4b5563] uppercase tracking-wider">WhatsApp</p>
                <a href="https://wa.me/918767152209?text=Hi%20CodeKrupa%20team!" target="_blank" class="text-lg font-extrabold text-[#25D366] hover:underline">8767152209</a>
              </div>
            </div>

            <div class="flex items-center gap-4 p-4 glass-premium rounded-2xl border border-white/60">
              <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center text-[#4f46e5]">
                <span class="material-symbols-outlined text-2xl">mail</span>
              </div>
              <div>
                <p class="text-xs font-semibold text-[#4b5563] uppercase tracking-wider">Email</p>
                <a href="mailto:support@codekrupa.com" class="font-bold text-[#1e1b4b] hover:text-[#4f46e5]">support@codekrupa.com</a>
              </div>
            </div>

            <div class="flex items-center gap-4 p-4 glass-premium rounded-2xl border border-white/60">
              <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center text-[#4f46e5]">
                <span class="material-symbols-outlined text-2xl">location_on</span>
              </div>
              <div>
                <p class="text-xs font-semibold text-[#4b5563] uppercase tracking-wider">Address</p>
                <p class="font-semibold text-[#1e1b4b] text-sm leading-snug">53, Gajanan Nagar, behind Vidarbha Celebration, Dighori, Nagpur, Maharashtra, India</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Form -->
        <div class="glass-premium rounded-3xl p-8 md:p-10 border border-white/60 shadow-soft scroll-reveal" id="quote">
          <div class="flex items-center justify-between mb-2">
            <h3 class="text-2xl font-bold text-[#1e1b4b]">Connect With Us</h3>
            <span class="text-xs px-3 py-1 bg-indigo-100 text-[#4f46e5] font-bold rounded-full">Fast Response</span>
          </div>
          <p class="text-[#4b5563] text-sm mb-6">Fill the form below and our software consultant will connect with you within 24 hours.</p>

          @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-300 rounded-2xl text-emerald-800 flex items-start gap-3 shadow-sm">
              <span class="material-symbols-outlined text-emerald-600 mt-0.5">check_circle</span>
              <div>
                <p class="font-bold text-sm">Submission Successful!</p>
                <p class="text-xs mt-0.5">{{ session('success') }}</p>
              </div>
            </div>
          @endif

          @if($errors->any())
            <div class="mb-6 p-4 bg-rose-50 border border-rose-300 rounded-2xl text-rose-800 flex items-start gap-3 shadow-sm">
              <span class="material-symbols-outlined text-rose-600 mt-0.5">error</span>
              <div>
                <p class="font-bold text-sm">Please correct the errors below:</p>
                <ul class="text-xs list-disc list-inside mt-1 space-y-0.5">
                  @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            </div>
          @endif

          <form action="{{ route('inquiries.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-bold text-[#1e1b4b] mb-1">Your Name *</label>
                <input type="text" name="name" required value="{{ old('name') }}" class="w-full bg-white/80 border border-indigo-100/60 rounded-xl p-3.5 text-sm text-[#1e1b4b] placeholder-[#94a3b8] focus:ring-2 focus:ring-[#4f46e5] focus:border-[#4f46e5] outline-none transition" placeholder="John Doe" />
              </div>
              <div>
                <label class="block text-xs font-bold text-[#1e1b4b] mb-1">Email Address *</label>
                <input type="email" name="email" required value="{{ old('email') }}" class="w-full bg-white/80 border border-indigo-100/60 rounded-xl p-3.5 text-sm text-[#1e1b4b] placeholder-[#94a3b8] focus:ring-2 focus:ring-[#4f46e5] focus:border-[#4f46e5] outline-none transition" placeholder="john@example.com" />
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-bold text-[#1e1b4b] mb-1">Mobile / Phone Number *</label>
                <input type="tel" name="phone" required value="{{ old('phone') }}" class="w-full bg-white/80 border border-indigo-100/60 rounded-xl p-3.5 text-sm text-[#1e1b4b] placeholder-[#94a3b8] focus:ring-2 focus:ring-[#4f46e5] focus:border-[#4f46e5] outline-none transition" placeholder="e.g. 8767152209" />
              </div>
              <div>
                <label class="block text-xs font-bold text-[#1e1b4b] mb-1">Company Name (Optional)</label>
                <input type="text" name="company" value="{{ old('company') }}" class="w-full bg-white/80 border border-indigo-100/60 rounded-xl p-3.5 text-sm text-[#1e1b4b] placeholder-[#94a3b8] focus:ring-2 focus:ring-[#4f46e5] focus:border-[#4f46e5] outline-none transition" placeholder="Your Business / Shop" />
              </div>
            </div>

            <div>
              <label class="block text-xs font-bold text-[#1e1b4b] mb-1">Project Details / Message</label>
              <textarea name="message" rows="3" class="w-full bg-white/80 border border-indigo-100/60 rounded-xl p-3.5 text-sm text-[#1e1b4b] placeholder-[#94a3b8] focus:ring-2 focus:ring-[#4f46e5] focus:border-[#4f46e5] outline-none transition" placeholder="Tell us about the software, website, or app you want to build...">{{ old('message') }}</textarea>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-[#4f46e5] to-[#7c3aed] py-4 rounded-xl text-white font-bold shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/35 transition hover:-translate-y-0.5 flex items-center justify-center gap-2 text-sm tracking-wide">
              <span>Submit & Connect Us</span>
              <span class="material-symbols-outlined text-base">send</span>
            </button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ FOOTER ============ -->
  <footer class="bg-white/85 backdrop-blur-md text-[#1e1b4b] pt-20 pb-12 border-t border-indigo-100/40">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 grid grid-cols-1 md:grid-cols-4 gap-10 pb-12">
      <div>
        <div class="flex items-center gap-3">
          <div class="w-9 h-9 bg-gradient-to-br from-[#4f46e5] to-[#7c3aed] rounded-xl flex items-center justify-center shadow-md shadow-indigo-500/20"><span class="text-white font-black text-sm">CK</span></div>
          <span class="text-xl font-extrabold">CodeKrupa</span>
        </div>
        <p class="text-[#4b5563] text-sm mt-4 leading-relaxed">Premium software engineering and custom digital solutions for ambitious brands.</p>
        <div class="mt-4 flex items-center gap-3 text-[#4b5563] text-sm font-semibold">
          <a href="https://wa.me/918767152209?text=Hi%20CodeKrupa%20team!" target="_blank" class="hover:text-[#25D366] flex items-center gap-1.5 transition">
            <span class="material-symbols-outlined text-base text-[#25D366]">chat</span> WhatsApp Us
          </a>
        </div>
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
          @guest
            <li><a href="{{ route('login') }}" class="hover:text-[#4f46e5] text-xs text-indigo-400 font-medium transition">Admin Login</a></li>
          @endguest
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

  <!-- SCRIPTS -->
  <script>
    const menuBtn = document.getElementById('menuBtn');
    const closeDrawer = document.getElementById('closeDrawer');
    const drawer = document.getElementById('drawer');
    const drawerContent = drawer.querySelector('div');
    const drawerLinks = document.querySelectorAll('.drawer-link');

    const openMenu = () => {
      drawer.classList.remove('opacity-0','pointer-events-none');
      drawerContent.classList.remove('translate-x-full');
    };
    const hideMenu = () => {
      drawer.classList.add('opacity-0','pointer-events-none');
      drawerContent.classList.add('translate-x-full');
    };

    menuBtn.addEventListener('click', openMenu);
    closeDrawer.addEventListener('click', hideMenu);
    drawer.addEventListener('click', (e) => {
      if (e.target === drawer) hideMenu();
    });
    drawerLinks.forEach(link => link.addEventListener('click', hideMenu));

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(e => { if(e.isIntersecting) e.target.classList.add('active'); });
    }, { threshold:0.12, rootMargin:'0px 0px -40px 0px' });
    document.querySelectorAll('.scroll-reveal, .scroll-reveal-left').forEach(el => observer.observe(el));
  </script>
</body>
</html>