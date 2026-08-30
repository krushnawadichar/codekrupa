<!DOCTYPE html>
<html class="scroll-smooth" lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Engineering Services & Digital Solutions · CodeKrupa Technologies</title>
  
  <!-- Primary Meta Tags -->
  <meta name="title" content="Engineering Services & Digital Solutions · CodeKrupa Technologies" />
  <meta name="description" content="Explore CodeKrupa's full spectrum of software services: Custom Software, Cloud ERP/CRM Systems, eCommerce Stores, Mobile Apps, Cloud Engineering & Business Automation in Nagpur, Maharashtra." />
  <meta name="keywords" content="software engineering services, custom ERP development Nagpur, web development services, Flutter mobile apps, eCommerce website development, cloud automation, CRM software Nagpur" />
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
  <meta property="og:title" content="Engineering Services & Digital Solutions · CodeKrupa Technologies" />
  <meta property="og:description" content="Explore CodeKrupa's software services: Custom Software, Cloud ERP/CRM, eCommerce, Mobile Apps, and Cloud Engineering." />
  <meta property="og:image" content="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1200&q=80" />
  <meta property="og:locale" content="en_IN" />

  <!-- Twitter / X -->
  <meta property="twitter:card" content="summary_large_image" />
  <meta property="twitter:url" content="{{ url()->current() }}" />
  <meta property="twitter:title" content="Engineering Services & Digital Solutions · CodeKrupa Technologies" />
  <meta property="twitter:description" content="Explore CodeKrupa's software services: Custom Software, Cloud ERP/CRM, eCommerce, Mobile Apps, and Cloud Engineering." />
  <meta property="twitter:image" content="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1200&q=80" />

  <!-- Schema.org JSON-LD Structured Data -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Custom Software & Cloud ERP Development",
    "provider": {
      "@@type": "LocalBusiness",
      "name": "CodeKrupa Technologies",
      "telephone": "+91-8767152209",
      "email": "support@codekrupa.com",
      "address": {
        "@@type": "PostalAddress",
        "streetAddress": "53, Gajanan Nagar, behind Vidarbha Celebration, Dighori",
        "addressLocality": "Nagpur",
        "addressRegion": "Maharashtra",
        "addressCountry": "IN"
      }
    },
    "areaServed": "India",
    "hasOfferCatalog": {
      "@@type": "OfferCatalog",
      "name": "Software Engineering Services",
      "itemListElement": [
        {"@@type": "Offer", "itemOffered": {"@@type": "Service", "name": "Custom Software Development"}},
        {"@@type": "Offer", "itemOffered": {"@@type": "Service", "name": "Enterprise ERP & CRM Systems"}},
        {"@@type": "Offer", "itemOffered": {"@@type": "Service", "name": "eCommerce Store Architecture"}},
        {"@@type": "Offer", "itemOffered": {"@@type": "Service", "name": "Mobile Application Development"}}
      ]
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
    .card-hover { transition: all 0.35s cubic-bezier(0.25,0.46,0.45,0.94); }
    .card-hover:hover { transform: translateY(-6px); box-shadow: 0 30px 60px -15px rgba(79,70,229,0.18); }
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
        <a class="text-[#4f46e5] font-bold border-b-2 border-[#4f46e5] pb-0.5 transition" href="{{ route('services') }}">Services</a>
        <a class="text-[#4b5563] hover:text-[#4f46e5] transition" href="{{ route('portfolio') }}">Portfolio</a>
        <a class="text-[#4b5563] hover:text-[#4f46e5] transition" href="{{ route('about') }}">About</a>
        <a class="text-[#4b5563] hover:text-[#4f46e5] transition" href="{{ route('blogs.index') }}">Blogs</a>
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

        <button class="lg:hidden p-2 text-[#1e1b4b]" id="menuBtn" aria-label="Open Navigation">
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
      <a class="flex items-center gap-3 p-3 bg-gradient-to-r from-[#4f46e5] to-[#7c3aed] text-white rounded-xl font-bold" href="{{ route('services') }}"><span class="material-symbols-outlined text-xl">settings_suggest</span> Services</a>
      <a class="flex items-center gap-3 p-3 text-[#1e1b4b] hover:bg-indigo-50 rounded-xl transition" href="{{ route('portfolio') }}"><span class="material-symbols-outlined text-xl">deployed_code</span> Portfolio</a>
      <a class="flex items-center gap-3 p-3 text-[#1e1b4b] hover:bg-indigo-50 rounded-xl transition" href="{{ route('about') }}"><span class="material-symbols-outlined text-xl">info</span> About</a>
      <a class="flex items-center gap-3 p-3 text-[#1e1b4b] hover:bg-indigo-50 rounded-xl transition" href="{{ route('blogs.index') }}"><span class="material-symbols-outlined text-xl">article</span> Blogs</a>
      <a class="flex items-center gap-3 p-3 text-[#1e1b4b] hover:bg-indigo-50 rounded-xl transition" href="{{ route('contact') }}"><span class="material-symbols-outlined text-xl">contact_mail</span> Contact</a>

      <div class="pt-4 border-t border-indigo-100 flex flex-col gap-2.5 mt-2">
        <a href="tel:8767152209" class="flex items-center justify-center gap-2 p-3 bg-indigo-50 text-[#4f46e5] border border-indigo-200 rounded-xl font-bold">
          <span class="material-symbols-outlined text-lg">call</span> 8767152209
        </a>
        <a href="{{ route('contact') }}" class="flex items-center justify-center gap-2 p-3 bg-gradient-to-r from-[#4f46e5] to-[#7c3aed] text-white rounded-xl font-bold shadow-md shadow-indigo-500/20">
          Connect Us <span class="material-symbols-outlined text-sm">arrow_forward</span>
        </a>
      </div>
    </div>
  </div>

  <!-- HERO SECTION -->
  <section class="pt-36 pb-20 hero-gradient-vibrant border-b border-indigo-100/50 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 text-center relative z-10">
      <div class="inline-flex items-center gap-2 bg-white/80 backdrop-blur-sm border border-indigo-200/60 rounded-full px-5 py-2 text-xs font-semibold text-[#4f46e5] mb-5 shadow-sm">
        <span class="material-symbols-outlined text-base">miscellaneous_services</span> End-to-End Software Engineering & Automation
      </div>
      <h1 class="text-3xl md:text-5xl lg:text-6xl font-extrabold text-[#1e1b4b] tracking-tight leading-tight max-w-4xl mx-auto">
        High-Performance Solutions Built to <br /><span class="text-gradient-primary">Accelerate Business Growth</span>
      </h1>
      <p class="text-[#4b5563] text-base md:text-lg max-w-3xl mx-auto mt-5 leading-relaxed">
        From custom cloud applications and automated ERP suites to high-converting eCommerce stores and cross-platform mobile apps, we design scalable digital assets tailored to your business model.
      </p>
      <div class="flex flex-wrap items-center justify-center gap-4 mt-8">
        <a href="{{ route('contact') }}" class="px-8 py-4 bg-gradient-to-r from-[#4f46e5] to-[#7c3aed] text-white font-bold rounded-2xl shadow-xl shadow-indigo-500/20 hover:shadow-indigo-500/30 transition hover:-translate-y-0.5 flex items-center gap-2 text-sm">
          <span>Request Custom Consultation</span>
          <span class="material-symbols-outlined text-base">arrow_forward</span>
        </a>
        <a href="tel:8767152209" class="px-7 py-4 bg-white/90 border border-indigo-200/70 text-[#1e1b4b] font-bold rounded-2xl hover:bg-white transition hover:-translate-y-0.5 flex items-center gap-2 text-sm shadow-sm">
          <span class="material-symbols-outlined text-[#4f46e5]">call</span> Talk with Architect: 8767152209
        </a>
      </div>
    </div>
  </section>

  <!-- DETAILED SERVICES CATALOG -->
  <section class="py-20 flex-1">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
      <div class="text-center max-w-3xl mx-auto mb-16">
        <span class="text-[#4f46e5] font-bold text-xs tracking-[0.25em] uppercase">Core Capabilities</span>
        <h2 class="text-3xl md:text-5xl font-extrabold mt-3 text-[#1e1b4b]">Full-Cycle <span class="text-gradient-primary">Technology Offerings</span></h2>
        <p class="text-[#4b5563] text-sm md:text-base mt-3">We engineer reliable digital software solutions built on robust architecture, modern UI, and top-tier security standards.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <!-- 1. Custom Software -->
        <div class="glass-premium rounded-3xl p-8 border border-white/80 card-hover flex flex-col justify-between">
          <div>
            <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-[#4f46e5] flex items-center justify-center mb-6 shadow-sm">
              <span class="material-symbols-outlined text-3xl">terminal</span>
            </div>
            <h3 class="text-xl font-extrabold text-[#1e1b4b] mb-3">Custom Software Development</h3>
            <p class="text-[#4b5563] text-sm leading-relaxed mb-6">
              Tailor-made software applications engineered precisely around your proprietary business workflows, eliminating SaaS bloat and user seat fees.
            </p>
            <ul class="space-y-2 text-xs font-semibold text-[#1e1b4b]">
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Bespoke Business SaaS Platforms</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Automated Operational Workflows</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Zero Recurring License Overhead</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Complete Intellectual Property Ownership</li>
            </ul>
          </div>
          <a href="{{ route('contact') }}" class="mt-8 text-xs font-extrabold text-[#4f46e5] hover:text-[#7c3aed] flex items-center gap-1">
            Inquire About Custom Software <span class="material-symbols-outlined text-sm">arrow_forward</span>
          </a>
        </div>

        <!-- 2. ERP Systems -->
        <div class="glass-premium rounded-3xl p-8 border border-white/80 card-hover flex flex-col justify-between">
          <div>
            <div class="w-14 h-14 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center mb-6 shadow-sm">
              <span class="material-symbols-outlined text-3xl">apartment</span>
            </div>
            <h3 class="text-xl font-extrabold text-[#1e1b4b] mb-3">Enterprise ERP Development</h3>
            <p class="text-[#4b5563] text-sm leading-relaxed mb-6">
              Unified enterprise resource planning suites designed for manufacturing, retail, trading, and logistics enterprises.
            </p>
            <ul class="space-y-2 text-xs font-semibold text-[#1e1b4b]">
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Real-Time Multi-Warehouse Inventory</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Automated GST Invoicing & Accounting</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> HR, Attendance & Payroll Management</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Supplier & Purchase Order Tracking</li>
            </ul>
          </div>
          <a href="{{ route('contact') }}" class="mt-8 text-xs font-extrabold text-[#4f46e5] hover:text-[#7c3aed] flex items-center gap-1">
            Build Your Custom ERP <span class="material-symbols-outlined text-sm">arrow_forward</span>
          </a>
        </div>

        <!-- 3. CRM Solutions -->
        <div class="glass-premium rounded-3xl p-8 border border-white/80 card-hover flex flex-col justify-between">
          <div>
            <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mb-6 shadow-sm">
              <span class="material-symbols-outlined text-3xl">groups</span>
            </div>
            <h3 class="text-xl font-extrabold text-[#1e1b4b] mb-3">CRM & Lead Automation</h3>
            <p class="text-[#4b5563] text-sm leading-relaxed mb-6">
              Supercharge your sales team with automated pipelines, follow-up reminders, WhatsApp bot integration, and performance dashboards.
            </p>
            <ul class="space-y-2 text-xs font-semibold text-[#1e1b4b]">
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Multi-Channel Lead Ingestion</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Automated WhatsApp & Email Sequences</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Sales Rep KPIs & Conversion Tracking</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Customer Support & Helpdesk Portals</li>
            </ul>
          </div>
          <a href="{{ route('contact') }}" class="mt-8 text-xs font-extrabold text-[#4f46e5] hover:text-[#7c3aed] flex items-center gap-1">
            Deploy Custom CRM <span class="material-symbols-outlined text-sm">arrow_forward</span>
          </a>
        </div>

        <!-- 4. Mobile Apps -->
        <div class="glass-premium rounded-3xl p-8 border border-white/80 card-hover flex flex-col justify-between">
          <div>
            <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mb-6 shadow-sm">
              <span class="material-symbols-outlined text-3xl">phone_android</span>
            </div>
            <h3 class="text-xl font-extrabold text-[#1e1b4b] mb-3">Mobile App Development</h3>
            <p class="text-[#4b5563] text-sm leading-relaxed mb-6">
              Native and cross-platform mobile apps for Android & iOS that deliver silky 60fps animations, offline capabilities, and instant push notifications.
            </p>
            <ul class="space-y-2 text-xs font-semibold text-[#1e1b4b]">
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Flutter & React Native Cross-Platform</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Payment Gateways & Biometric Login</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Live GPS Tracking & Firebase Sync</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Play Store & App Store Publishing</li>
            </ul>
          </div>
          <a href="{{ route('contact') }}" class="mt-8 text-xs font-extrabold text-[#4f46e5] hover:text-[#7c3aed] flex items-center gap-1">
            Create Mobile App <span class="material-symbols-outlined text-sm">arrow_forward</span>
          </a>
        </div>

        <!-- 5. eCommerce -->
        <div class="glass-premium rounded-3xl p-8 border border-white/80 card-hover flex flex-col justify-between">
          <div>
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-6 shadow-sm">
              <span class="material-symbols-outlined text-3xl">shopping_cart</span>
            </div>
            <h3 class="text-xl font-extrabold text-[#1e1b4b] mb-3">eCommerce Platforms</h3>
            <p class="text-[#4b5563] text-sm leading-relaxed mb-6">
              Lightning-fast online stores engineered for maximum conversions, automated inventory deductions, coupon engines, and shipping integrations.
            </p>
            <ul class="space-y-2 text-xs font-semibold text-[#1e1b4b]">
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Custom Direct-to-Consumer (D2C) Stores</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Razorpay, Stripe & PhonePe Gateways</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Abandoned Cart Recovery Automation</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Shiprocket & Delhivery Logistics APIs</li>
            </ul>
          </div>
          <a href="{{ route('contact') }}" class="mt-8 text-xs font-extrabold text-[#4f46e5] hover:text-[#7c3aed] flex items-center gap-1">
            Launch eCommerce Store <span class="material-symbols-outlined text-sm">arrow_forward</span>
          </a>
        </div>

        <!-- 6. Website Development -->
        <div class="glass-premium rounded-3xl p-8 border border-white/80 card-hover flex flex-col justify-between">
          <div>
            <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-[#4f46e5] flex items-center justify-center mb-6 shadow-sm">
              <span class="material-symbols-outlined text-3xl">language</span>
            </div>
            <h3 class="text-xl font-extrabold text-[#1e1b4b] mb-3">Modern Corporate Websites</h3>
            <p class="text-[#4b5563] text-sm leading-relaxed mb-6">
              High-converting websites crafted with ultra-fast page speeds, SEO best practices, rich interactive animations, and rock-solid hosting.
            </p>
            <ul class="space-y-2 text-xs font-semibold text-[#1e1b4b]">
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Corporate & Enterprise Portals</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> High-Conversion Sales Funnels</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> 95+ Google PageSpeed Optimization</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> CMS for Instant Content Updates</li>
            </ul>
          </div>
          <a href="{{ route('contact') }}" class="mt-8 text-xs font-extrabold text-[#4f46e5] hover:text-[#7c3aed] flex items-center gap-1">
            Get Website Quote <span class="material-symbols-outlined text-sm">arrow_forward</span>
          </a>
        </div>

        <!-- 7. Cloud & API -->
        <div class="glass-premium rounded-3xl p-8 border border-white/80 card-hover flex flex-col justify-between">
          <div>
            <div class="w-14 h-14 rounded-2xl bg-cyan-50 text-cyan-600 flex items-center justify-center mb-6 shadow-sm">
              <span class="material-symbols-outlined text-3xl">cloud_sync</span>
            </div>
            <h3 class="text-xl font-extrabold text-[#1e1b4b] mb-3">Cloud, DevOps & API Hubs</h3>
            <p class="text-[#4b5563] text-sm leading-relaxed mb-6">
              Bridge disparate software ecosystems through REST/GraphQL APIs, webhook pipelines, automated cloud backups, and zero-downtime CI/CD.
            </p>
            <ul class="space-y-2 text-xs font-semibold text-[#1e1b4b]">
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> WhatsApp Official Cloud API Integrations</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Zoho, Tally, Salesforce & Google APIs</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> AWS / DigitalOcean Cloud Architecture</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> SSL, WAF & Automated Threat Protection</li>
            </ul>
          </div>
          <a href="{{ route('contact') }}" class="mt-8 text-xs font-extrabold text-[#4f46e5] hover:text-[#7c3aed] flex items-center gap-1">
            Consult on Cloud & APIs <span class="material-symbols-outlined text-sm">arrow_forward</span>
          </a>
        </div>

        <!-- 8. Local Business Transformation -->
        <div class="glass-premium rounded-3xl p-8 border border-white/80 card-hover flex flex-col justify-between">
          <div>
            <div class="w-14 h-14 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mb-6 shadow-sm">
              <span class="material-symbols-outlined text-3xl">storefront</span>
            </div>
            <h3 class="text-xl font-extrabold text-[#1e1b4b] mb-3">Local Business Digitalization</h3>
            <p class="text-[#4b5563] text-sm leading-relaxed mb-6">
              Dedicated package for shops, doctors, restaurants, institutes, and local manufacturers in Nagpur & Maharashtra to dominate local search.
            </p>
            <ul class="space-y-2 text-xs font-semibold text-[#1e1b4b]">
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Online Booking & Appointment Schedules</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Quick Billing & Mobile Invoicing</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Google Business Profile #1 Ranking SEO</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> QR Code Menus & Direct WhatsApp Orders</li>
            </ul>
          </div>
          <a href="{{ route('contact') }}" class="mt-8 text-xs font-extrabold text-[#4f46e5] hover:text-[#7c3aed] flex items-center gap-1">
            Transform Your Local Business <span class="material-symbols-outlined text-sm">arrow_forward</span>
          </a>
        </div>

        <!-- 9. Maintenance & Support -->
        <div class="glass-premium rounded-3xl p-8 border border-white/80 card-hover flex flex-col justify-between">
          <div>
            <div class="w-14 h-14 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center mb-6 shadow-sm">
              <span class="material-symbols-outlined text-3xl">security_update_good</span>
            </div>
            <h3 class="text-xl font-extrabold text-[#1e1b4b] mb-3">Maintenance & 24/7 SLA</h3>
            <p class="text-[#4b5563] text-sm leading-relaxed mb-6">
              Ensure 99.9% uptime, regular database security patches, performance tuning, and immediate on-call engineering assistance.
            </p>
            <ul class="space-y-2 text-xs font-semibold text-[#1e1b4b]">
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> 24/7 Server Health Monitoring</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Daily Cloud Backups & Disaster Recovery</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Security Audits & Vulnerability Patching</li>
              <li class="flex items-center gap-2"><span class="text-[#4f46e5]">✔</span> Direct Senior Developer WhatsApp Line</li>
            </ul>
          </div>
          <a href="{{ route('contact') }}" class="mt-8 text-xs font-extrabold text-[#4f46e5] hover:text-[#7c3aed] flex items-center gap-1">
            Get Maintenance Plan <span class="material-symbols-outlined text-sm">arrow_forward</span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- 5-STEP ENGINEERING PROCESS -->
  <section class="py-20 bg-white/60 border-y border-indigo-100/40">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
      <div class="text-center max-w-3xl mx-auto mb-16">
        <span class="text-[#4f46e5] font-bold text-xs tracking-[0.25em] uppercase">Execution Framework</span>
        <h2 class="text-3xl md:text-5xl font-extrabold mt-3 text-[#1e1b4b]">Our 5-Step <span class="text-gradient-primary">Engineering Process</span></h2>
        <p class="text-[#4b5563] text-sm md:text-base mt-3">From ideation to continuous deployment, we follow a transparent, milestone-driven development workflow.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
        <div class="glass-premium p-6 rounded-3xl border border-white/80 text-center relative">
          <div class="w-12 h-12 mx-auto rounded-2xl bg-indigo-600 text-white font-black text-lg flex items-center justify-center shadow-md mb-4">1</div>
          <h4 class="font-extrabold text-sm text-[#1e1b4b]">Discovery & Scope</h4>
          <p class="text-xs text-[#4b5563] mt-2 leading-relaxed">Understanding exact business requirements, user stories, and architecture blueprints.</p>
        </div>

        <div class="glass-premium p-6 rounded-3xl border border-white/80 text-center relative">
          <div class="w-12 h-12 mx-auto rounded-2xl bg-indigo-600 text-white font-black text-lg flex items-center justify-center shadow-md mb-4">2</div>
          <h4 class="font-extrabold text-sm text-[#1e1b4b]">UI/UX Architecture</h4>
          <p class="text-xs text-[#4b5563] mt-2 leading-relaxed">Crafting high-fidelity prototypes and seamless user journey flows for approval.</p>
        </div>

        <div class="glass-premium p-6 rounded-3xl border border-white/80 text-center relative">
          <div class="w-12 h-12 mx-auto rounded-2xl bg-indigo-600 text-white font-black text-lg flex items-center justify-center shadow-md mb-4">3</div>
          <h4 class="font-extrabold text-sm text-[#1e1b4b]">Agile Development</h4>
          <p class="text-xs text-[#4b5563] mt-2 leading-relaxed">Clean, modular code sprints with bi-weekly client demo milestones.</p>
        </div>

        <div class="glass-premium p-6 rounded-3xl border border-white/80 text-center relative">
          <div class="w-12 h-12 mx-auto rounded-2xl bg-indigo-600 text-white font-black text-lg flex items-center justify-center shadow-md mb-4">4</div>
          <h4 class="font-extrabold text-sm text-[#1e1b4b]">QA & Security</h4>
          <p class="text-xs text-[#4b5563] mt-2 leading-relaxed">Automated regression testing, cross-device QA, load tests, and security hardening.</p>
        </div>

        <div class="glass-premium p-6 rounded-3xl border border-white/80 text-center relative">
          <div class="w-12 h-12 mx-auto rounded-2xl bg-indigo-600 text-white font-black text-lg flex items-center justify-center shadow-md mb-4">5</div>
          <h4 class="font-extrabold text-sm text-[#1e1b4b]">Go-Live & Support</h4>
          <p class="text-xs text-[#4b5563] mt-2 leading-relaxed">Cloud deployment, staff onboarding, and 24/7 priority maintenance.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- TECH STACK MATRIX -->
  <section class="py-20 bg-[#faf5ff]">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
      <div class="text-center max-w-3xl mx-auto mb-14">
        <span class="text-[#4f46e5] font-bold text-xs tracking-[0.25em] uppercase">Enterprise Technology</span>
        <h2 class="text-3xl md:text-5xl font-extrabold mt-3 text-[#1e1b4b]">Built with <span class="text-gradient-primary">Modern Tech Stacks</span></h2>
      </div>

      <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-4">
        <div class="glass-premium p-4 rounded-2xl text-center border border-white/70">
          <span class="text-2xl block">🔥</span>
          <p class="text-xs font-bold text-[#1e1b4b] mt-1">Laravel 12 / PHP</p>
          <span class="text-[10px] text-slate-500">Backend & APIs</span>
        </div>
        <div class="glass-premium p-4 rounded-2xl text-center border border-white/70">
          <span class="text-2xl block">⚛️</span>
          <p class="text-xs font-bold text-[#1e1b4b] mt-1">React & Vue</p>
          <span class="text-[10px] text-slate-500">Frontend SPAs</span>
        </div>
        <div class="glass-premium p-4 rounded-2xl text-center border border-white/70">
          <span class="text-2xl block">📱</span>
          <p class="text-xs font-bold text-[#1e1b4b] mt-1">Flutter & Dart</p>
          <span class="text-[10px] text-slate-500">Mobile Apps</span>
        </div>
        <div class="glass-premium p-4 rounded-2xl text-center border border-white/70">
          <span class="text-2xl block">🐍</span>
          <p class="text-xs font-bold text-[#1e1b4b] mt-1">Python & AI</p>
          <span class="text-[10px] text-slate-500">Analytics & ML</span>
        </div>
        <div class="glass-premium p-4 rounded-2xl text-center border border-white/70">
          <span class="text-2xl block">☁️</span>
          <p class="text-xs font-bold text-[#1e1b4b] mt-1">AWS & Cloud</p>
          <span class="text-[10px] text-slate-500">Scalable Infra</span>
        </div>
        <div class="glass-premium p-4 rounded-2xl text-center border border-white/70">
          <span class="text-2xl block">🐬</span>
          <p class="text-xs font-bold text-[#1e1b4b] mt-1">Postgres / MySQL</p>
          <span class="text-[10px] text-slate-500">Data Architecture</span>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA BANNER -->
  <section class="py-16 bg-white/70 border-t border-indigo-100/50">
    <div class="max-w-5xl mx-auto px-6 text-center">
      <div class="glass-premium rounded-3xl p-8 md:p-12 border border-white/80 shadow-soft bg-gradient-to-r from-indigo-50/80 via-white/80 to-purple-50/80">
        <h3 class="text-2xl md:text-4xl font-extrabold text-[#1e1b4b]">Ready to Automate & Scale Your Business?</h3>
        <p class="text-[#4b5563] text-base max-w-xl mx-auto mt-3">Connect with our senior software architects today. We analyze your requirements and provide a detailed roadmap.</p>
        <div class="flex flex-wrap items-center justify-center gap-4 mt-6">
          <a href="{{ route('contact') }}" class="px-7 py-3.5 bg-gradient-to-r from-[#4f46e5] to-[#7c3aed] text-white font-bold rounded-2xl shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/35 transition hover:-translate-y-0.5 flex items-center gap-2 text-sm">
            <span>Connect Us Now</span>
            <span class="material-symbols-outlined text-base">arrow_forward</span>
          </a>
          <a href="tel:8767152209" class="px-7 py-3.5 bg-white border border-indigo-200/80 text-[#1e1b4b] font-bold rounded-2xl hover:bg-indigo-50 transition hover:-translate-y-0.5 flex items-center gap-2 text-sm">
            <span class="material-symbols-outlined text-[#4f46e5]">call</span> Direct Call: 8767152209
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
        <div class="mt-4 flex items-center gap-3 text-[#4b5563] text-sm font-semibold">
          <a href="https://wa.me/918767152209?text=Hi%20CodeKrupa%20team!" target="_blank" class="hover:text-[#25D366] flex items-center gap-1.5 transition">
            <span class="material-symbols-outlined text-base text-[#25D366]">chat</span> WhatsApp: 8767152209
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

  <!-- FLOATING CALL & WHATSAPP -->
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
