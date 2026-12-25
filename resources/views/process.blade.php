@extends('layouts.app')
@section('title', '90-Day Growth Roadmap — Abdul Manan')
@section('content')
<section class="py-16 sm:py-20 border-b border-[var(--line)]">
  <div class="shell">
    <p class="font-mono-meta text-xs uppercase tracking-wider text-[var(--muted)] mb-3">90-Day Roadmap</p>
    <h1 class="font-display text-4xl sm:text-6xl font-medium tracking-[-0.035em] leading-[1.02]">Exact sequence, zero guesswork</h1>
    <p class="text-base sm:text-lg text-[var(--muted)] max-w-2xl mt-4">Every engagement follows the same order so we stop leaking money before scaling spend.</p>
  </div>
</section>
<section class="py-14 sm:py-20">
  <div class="shell grid grid-cols-1 md:grid-cols-2 gap-5">
    @foreach ([
      ['Phase 01 · Days 1–7', 'Tracking & Technical Audit', 'Verify Meta Pixel, CAPI deduplication, GA4 enhanced conversions, Merchant Center feeds, and SEO crawl blockers.'],
      ['Phase 02 · Weeks 2–3', 'Shopify Speed & CRO', 'Strip redundant apps, tighten mobile product pages, and stage bundle offers safely on a duplicate preview theme.'],
      ['Phase 03 · Weeks 4–8', 'Meta & Google Ads Scale', 'Weekly Meta creative testing sprints alongside segmented Search, Shopping, and PMax tied to blended MER.'],
      ['Phase 04 · Months 2–6', 'Compounding Organic SEO', 'Keyword-mapped collection copy, structured schema, and internal linking hubs that reduce reliance on paid clicks.'],
    ] as [$k, $t, $d])
      <article class="p-7 rounded-2xl border border-[var(--line)] bg-[var(--panel)]">
        <span class="font-mono-meta text-xs uppercase tracking-wider" style="color: var(--accent)">{{ $k }}</span>
        <h2 class="font-display text-2xl font-medium tracking-tight mt-2">{{ $t }}</h2>
        <p class="text-sm text-[var(--muted)] leading-relaxed mt-3">{{ $d }}</p>
      </article>
    @endforeach
  </div>
</section>
@endsection
