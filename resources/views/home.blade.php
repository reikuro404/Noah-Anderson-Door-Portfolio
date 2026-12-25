@extends('layouts.app')

@section('content')
{{-- Hero --}}
<section class="border-b border-[var(--line)] overflow-hidden">
  <div class="shell grid grid-cols-1 lg:grid-cols-[1.15fr_0.85fr] gap-10 lg:gap-12 items-end pt-12 sm:pt-16 lg:pt-20">
    <div class="pb-12 lg:pb-20">
      <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-[var(--line)] bg-[var(--panel)] font-mono-meta text-[0.7rem] mb-6">
        <i class="w-2 h-2 rounded-full bg-[#4ADE80]" aria-hidden="true"></i>
        <span>Accepting 2 client stores for Q1</span>
      </div>
      <h1 class="font-display text-5xl sm:text-6xl lg:text-7xl font-medium tracking-[-0.04em] leading-[0.98] max-w-[13ch]">
        SEO, paid ads &amp; Shopify that grow revenue
      </h1>
      <p class="text-base sm:text-lg text-[var(--muted)] leading-relaxed max-w-xl mt-6">
        I'm Abdul Manan. One operator across technical SEO, Meta Ads, Google Ads, and Shopify store management — built around net profit and blended MER, not vanity dashboards.
      </p>
      <div class="flex flex-wrap items-center gap-3 mt-8">
        <a href="/audit" class="uv-btn">Free 5-min store audit →</a>
        <a href="/results" class="btn-outline">View case studies</a>
      </div>
    </div>

    <div class="flex justify-center lg:justify-end">
      <img
        src="/images/abdul-manan-bw.webp"
        alt="Abdul Manan"
        width="824"
        height="1004"
        fetchpriority="high"
        class="w-[min(100%,26rem)] h-auto block object-contain object-bottom"
      />
    </div>
  </div>
</section>

{{-- 4 Interactive Painted Doors (React 19 Island) --}}
<section id="works" class="py-16 sm:py-24 border-b border-[var(--line)] bg-[var(--surface)]">
  <div class="shell">
    <div class="flex flex-wrap justify-between items-end gap-4 mb-10 sm:mb-14">
      <div>
        <p class="font-mono-meta text-xs uppercase tracking-wider text-[var(--muted)] mb-2">Four doors</p>
        <h2 class="font-display text-3xl sm:text-5xl font-medium tracking-[-0.03em] leading-[1.04]">Results built behind the doors</h2>
      </div>
      <p class="text-sm text-[var(--muted)] max-w-sm">Hover any door to crack it open, or click to inspect deliverables and outcomes.</p>
    </div>
    <div id="doors-root" data-props='@json($services)'></div>
  </div>
</section>

{{-- Selected Work Editorial Ledger (React 19 Island) --}}
<section id="results" class="py-16 sm:py-24 border-b border-[var(--line)]">
  <div class="shell">
    <div class="flex flex-wrap justify-between items-end gap-4 mb-10">
      <div>
        <p class="font-mono-meta text-xs uppercase tracking-wider text-[var(--muted)] mb-2">Selected work</p>
        <h2 class="font-display text-3xl sm:text-5xl font-medium tracking-[-0.03em] leading-[1.04]">Measured revenue, not vanity metrics</h2>
      </div>
      <a href="/results" class="text-sm font-medium border-b border-[var(--fg)] pb-0.5">All case studies →</a>
    </div>
    <div id="results-root" data-props='@json($caseStudies)'></div>
  </div>
</section>

{{-- Dark Manifesto Statement Band --}}
<section class="bg-[#1A1818] text-[#E8E4E0] py-20 sm:py-28 border-b border-white/10">
  <div class="shell">
    <p class="font-mono-meta text-xs uppercase tracking-wider text-white/50 mb-5">One operator, four levers</p>
    <p class="font-display text-3xl sm:text-5xl font-medium tracking-[-0.035em] leading-[1.08] max-w-[20ch]">
      Search, paid social, search ads, and storefront — run by one person who reads the P&amp;L.
    </p>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mt-14 pt-8 border-t border-white/15">
      <div><b class="font-display text-3xl sm:text-4xl font-medium tnum">$1.2M+</b><span class="block font-mono-meta text-xs text-white/55 mt-1">Ad spend managed</span></div>
      <div><b class="font-display text-3xl sm:text-4xl font-medium tnum">4.1×</b><span class="block font-mono-meta text-xs text-white/55 mt-1">Peak Meta ROAS</span></div>
      <div><b class="font-display text-3xl sm:text-4xl font-medium tnum">5.2×</b><span class="block font-mono-meta text-xs text-white/55 mt-1">Google Ads MER</span></div>
      <div><b class="font-display text-3xl sm:text-4xl font-medium tnum">1.4s</b><span class="block font-mono-meta text-xs text-white/55 mt-1">Target mobile LCP</span></div>
    </div>
  </div>
</section>

{{-- Sticky Scroll-Stop Core Disciplines --}}
<section class="py-16 sm:py-24 border-b border-[var(--line)]">
  <div class="shell grid grid-cols-1 lg:grid-cols-[0.8fr_1.2fr] gap-12 lg:gap-20 items-start">
    <div class="lg:sticky lg:top-24">
      <p class="font-mono-meta text-xs uppercase tracking-wider text-[var(--muted)]">Core disciplines</p>
      <div id="stopNum" class="font-display text-7xl sm:text-9xl font-medium tracking-[-0.06em] leading-[0.88] tnum my-3">01</div>
      <p id="stopCap" class="font-mono-meta text-xs text-[var(--muted)] pt-3 border-t border-[var(--line)] max-w-[26ch]">Technical SEO &amp; collection architecture</p>
      <div class="mt-4 h-[1.5px] w-48 bg-[var(--line)] overflow-hidden">
        <div id="stopBar" class="h-full bg-[var(--fg)] origin-left transition-transform duration-300" style="transform: scaleX(0.25)"></div>
      </div>
    </div>

    <div>
      @foreach ($services as $i => $s)
        <article class="stop-panel py-12 lg:py-20 border-t border-[var(--line)] last:border-b transition-opacity duration-300 {{ $i === 0 ? 'opacity-100' : 'opacity-40' }}" data-idx="{{ $i + 1 }}" data-cap="{{ $s['short'] }}">
          <h3 class="font-display text-2xl sm:text-4xl font-medium tracking-tight">{{ $s['name'] }}</h3>
          <p class="text-[var(--muted)] text-base leading-relaxed max-w-lg mt-3">{{ $s['lead'] }}</p>
          <a href="/{{ $s['slug'] }}" class="inline-flex items-center gap-1.5 text-sm font-medium mt-5 border-b border-[var(--fg)] pb-0.5">Open {{ $s['name'] }} →</a>
        </article>
      @endforeach
    </div>
  </div>
</section>

{{-- Pricing Preview (React 19 Island) --}}
<section id="pricing" class="py-16 sm:py-24 border-b border-[var(--line)] bg-[var(--surface)]">
  <div class="shell">
    <div class="flex flex-wrap justify-between items-end gap-4 mb-10">
      <div>
        <p class="font-mono-meta text-xs uppercase tracking-wider text-[var(--muted)] mb-2">Retainers</p>
        <h2 class="font-display text-3xl sm:text-5xl font-medium tracking-[-0.03em] leading-[1.04]">Transparent pricing, cancel anytime</h2>
      </div>
      <a href="/pricing" class="text-sm font-medium border-b border-[var(--fg)] pb-0.5">Full comparison →</a>
    </div>
    <div id="pricing-root" data-props='@json($plans)'></div>
  </div>
</section>

{{-- FAQ --}}
<section class="py-16 sm:py-24">
  <div class="shell grid grid-cols-1 lg:grid-cols-[0.8fr_1.2fr] gap-10 lg:gap-20 items-start">
    <div>
      <h2 class="font-display text-3xl sm:text-4xl font-medium tracking-tight">Common questions</h2>
      <p class="text-sm text-[var(--muted)] mt-2.5 max-w-xs">Straight answers before you request an audit or start a retainer.</p>
      <a href="/audit" class="btn-outline mt-5">Request free 5-min audit</a>
    </div>
    <div class="am-faq border-t border-[var(--line)]">
      <details open><summary>Is ad spend included in the retainer?</summary><p>No — you pay Meta and Google directly from your own ad account so you always keep full ownership of data, pixels, and spend history.</p></details>
      <details><summary>Are there long-term lock-in contracts?</summary><p>Monthly retainers are month-to-month with 14 days' notice. Quarterly billing saves 15% and aligns cleanly with a 90-day scaling roadmap.</p></details>
      <details><summary>Do you work directly on my live Shopify theme?</summary><p>Never without staging first. All speed, Liquid, and conversion updates are built and QA'd on a duplicate preview theme before publishing.</p></details>
      <details><summary>How quickly do you reply?</summary><p>Within one business day via email, Slack, or WhatsApp — with direct access to the operator doing the work.</p></details>
    </div>
  </div>
</section>
@endsection
