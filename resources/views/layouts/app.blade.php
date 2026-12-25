<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>@yield('title', 'Noah Anderson — SEO Expert, Meta Ads, Google Ads & Shopify Store Management')</title>
<meta name="description" content="@yield('description', 'Noah Anderson helps brands grow with technical SEO, Meta Ads, Google Ads, and Shopify store management. Remote-first, built around net profit.')" />
<meta name="theme-color" content="#E8E4E0" />
<link rel="icon" href="/images/favicon.ico" sizes="any" />
<link rel="apple-touch-icon" href="/images/apple-touch-icon.png" />
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,600&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" />
<script>try{if(localStorage.getItem('noah-mode')==='dark')document.documentElement.setAttribute('data-mode','dark');}catch(e){}</script>
@vite(['resources/css/app.css', 'resources/js/app.jsx'])
</head>
<body>
<header class="am-hdr">
  <div class="shell flex items-center justify-between gap-4 py-3.5">
    <a href="/" class="inline-flex items-center gap-2.5 font-display font-semibold text-base tracking-tight whitespace-nowrap">
      <svg class="w-5 h-5" viewBox="0 0 28 28" fill="none" aria-hidden="true">
        <rect x="3" y="16" width="5" height="9" rx="1.5" fill="currentColor" opacity=".32" />
        <rect x="11.5" y="10.5" width="5" height="14.5" rx="1.5" fill="currentColor" opacity=".68" />
        <rect x="20" y="3" width="5" height="22" rx="1.5" fill="var(--accent)" />
      </svg>
      <span>Noah Anderson</span>
    </a>

    <nav class="am-nav hidden lg:inline-flex items-center gap-1 p-1 rounded-full border border-[var(--line)] bg-[var(--panel)]" aria-label="Primary">
      <a href="/#works" class="{{ request()->is('/') ? 'is-on' : '' }}">Services</a>
      <a href="/results" class="{{ request()->is('results') ? 'is-on' : '' }}">Results</a>
      <a href="/pricing" class="{{ request()->is('pricing') ? 'is-on' : '' }}">Pricing</a>
      <a href="/process" class="{{ request()->is('process') ? 'is-on' : '' }}">Process</a>
      <a href="/playbooks" class="{{ request()->is('playbooks') ? 'is-on' : '' }}">Playbooks</a>
      <a href="/about" class="{{ request()->is('about') ? 'is-on' : '' }}">About</a>
    </nav>

    <div class="flex items-center gap-2">
      <button type="button" id="modeBtn" aria-label="Toggle dark mode" class="w-9 h-9 rounded-full border border-[var(--line)] bg-[var(--panel)] grid place-items-center text-sm cursor-pointer">◐</button>
      <a href="/audit" class="uv-btn !h-9 !px-4 !text-xs sm:!text-sm">Free audit →</a>
    </div>
  </div>
</header>

<main class="flex-1">
  @if (session('sent'))
    <div class="shell pt-6">
      <div class="p-4 rounded-xl border border-[var(--accent)] bg-[var(--panel)] text-sm font-medium">
        {{ session('sent') }}
      </div>
    </div>
  @endif
  @yield('content')
</main>

<footer class="bg-[#161414] text-[#E8E4E0] border-t border-white/10 mt-auto">
  <div class="shell py-14 sm:py-16">
    <div class="flex flex-wrap justify-between items-end gap-8 pb-12 border-b border-white/10">
      <div>
        <h2 class="font-display text-3xl sm:text-4xl font-medium tracking-tight">Ready to grow your store?</h2>
        <p class="text-sm text-white/65 mt-2 max-w-md">SEO, Meta Ads, Google Ads, and Shopify management under one operator. Replies within one business day.</p>
      </div>
      <div class="flex flex-wrap gap-3">
        <a href="/audit" class="inline-flex items-center gap-2 h-11 px-6 rounded-full bg-[#E8E4E0] text-[#161414] text-sm font-medium hover:opacity-90 transition-opacity">Request free 5-min audit →</a>
        <a href="/contact" class="inline-flex items-center gap-2 h-11 px-6 rounded-full border border-white/20 text-sm font-medium hover:bg-white/10 transition-colors">Contact</a>
      </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 py-10 text-sm">
      <div class="col-span-2 md:col-span-1">
        <p class="font-display font-semibold text-base">Noah Anderson</p>
        <p class="text-white/60 mt-2 leading-relaxed">Built with Laravel, Blade, React, Tailwind CSS, and Vite.</p>
      </div>
      <div>
        <h3 class="font-mono-meta text-[0.7rem] uppercase tracking-wider text-white/45 mb-3">Services</h3>
        <ul class="grid gap-2 text-white/75">
          <li><a href="/seo-expert" class="hover:text-white">SEO Expert</a></li>
          <li><a href="/meta-ads" class="hover:text-white">Meta Ads</a></li>
          <li><a href="/google-ads" class="hover:text-white">Google Ads</a></li>
          <li><a href="/shopify-store-management" class="hover:text-white">Shopify Store</a></li>
        </ul>
      </div>
      <div>
        <h3 class="font-mono-meta text-[0.7rem] uppercase tracking-wider text-white/45 mb-3">Explore</h3>
        <ul class="grid gap-2 text-white/75">
          <li><a href="/results" class="hover:text-white">Results</a></li>
          <li><a href="/pricing" class="hover:text-white">Pricing</a></li>
          <li><a href="/process" class="hover:text-white">90-day process</a></li>
          <li><a href="/playbooks" class="hover:text-white">Playbooks</a></li>
        </ul>
      </div>
      <div>
        <h3 class="font-mono-meta text-[0.7rem] uppercase tracking-wider text-white/45 mb-3">Info</h3>
        <ul class="grid gap-2 text-white/75">
          <li><a href="/about" class="hover:text-white">About</a></li>
          <li><a href="/contact" class="hover:text-white">Contact</a></li>
          <li><a href="/admin/enquiries" class="hover:text-white">Enquiries inbox</a></li>
          <li><a href="/legal" class="hover:text-white">Privacy &amp; terms</a></li>
        </ul>
      </div>
    </div>

    <div class="pt-6 border-t border-white/10 flex flex-wrap justify-between gap-2 text-xs text-white/50">
      <span>© {{ date('Y') }} Noah Anderson</span>
      <span>Remote-first, worldwide</span>
    </div>
  </div>
</footer>

<div id="cmdk-root"></div>
</body>
</html>
