@extends('layouts.app')
@section('title', 'About — Abdul Manan')
@section('content')
<section class="py-16 sm:py-24 border-b border-[var(--line)]">
  <div class="shell grid grid-cols-1 lg:grid-cols-[1.15fr_0.85fr] gap-12 items-center">
    <div>
      <p class="font-mono-meta text-xs uppercase tracking-wider text-[var(--muted)] mb-3">About</p>
      <h1 class="font-display text-4xl sm:text-6xl font-medium tracking-[-0.035em] leading-[1.02]">One operator across search, paid ads and Shopify</h1>
      <p class="text-base sm:text-lg text-[var(--muted)] leading-relaxed mt-5 max-w-xl">Most brands split SEO, Meta Ads, Google Ads, and Shopify dev across four disconnected freelancers. I connect all four so tracking stays clean, stores convert faster, and ad spend compounds.</p>
      <div class="flex flex-wrap gap-3 mt-8">
        <a href="/audit" class="uv-btn">Request free 5-min audit →</a>
        <a href="/results" class="btn-outline">See case studies</a>
      </div>
    </div>
    <div class="flex justify-center lg:justify-end">
      <img src="/images/abdul-manan-colour.webp" alt="Abdul Manan" width="824" height="1004" class="w-[min(100%,22rem)] h-auto rounded-2xl border border-[var(--line)] bg-[var(--panel)]" />
    </div>
  </div>
</section>
<section class="py-14 sm:py-20">
  <div class="shell max-w-3xl">
    <h2 class="font-display text-2xl sm:text-3xl font-medium mb-8">Experience timeline</h2>
    @foreach ([
      ['2025 – Present', 'Independent Growth Consultant', 'Full-stack e-commerce partner across SEO, Meta Ads, Google Ads, and Shopify CRO.'],
      ['2024', 'Shopify Store Manager & Ads Lead', 'Scaled DTC skincare and apparel brands with CAPI deduplication, bundles, and mobile speed work.'],
      ['2023', 'Technical & On-Page SEO Expert', 'Delivered technical audits, schema markup, keyword clusters, and internal linking hubs.'],
      ['2021 – 2022', 'Digital Marketing Foundations', 'Hands-on search optimization, paid social creatives, GA4, and early Shopify storefront builds.'],
    ] as [$y, $role, $desc])
      <div class="grid grid-cols-1 sm:grid-cols-[9rem_1fr] gap-2 sm:gap-8 py-6 border-t border-[var(--line)] last:border-b">
        <span class="font-mono-meta text-xs text-[var(--muted)] mt-1">{{ $y }}</span>
        <div>
          <h3 class="font-display text-xl font-medium">{{ $role }}</h3>
          <p class="text-sm text-[var(--muted)] mt-1.5 leading-relaxed">{{ $desc }}</p>
        </div>
      </div>
    @endforeach
  </div>
</section>
@endsection
