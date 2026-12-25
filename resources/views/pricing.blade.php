@extends('layouts.app')
@section('title', 'Pricing & Retainers — Abdul Manan')
@section('content')
<section class="py-16 sm:py-20 border-b border-[var(--line)]">
  <div class="shell">
    <p class="font-mono-meta text-xs uppercase tracking-wider text-[var(--muted)] mb-3">Pricing</p>
    <h1 class="font-display text-4xl sm:text-6xl font-medium tracking-[-0.035em] leading-[1.02] max-w-[16ch]">Straightforward retainers, built for net profit</h1>
    <p class="text-base sm:text-lg text-[var(--muted)] max-w-2xl mt-4">Work directly with one senior operator. Switch between monthly and quarterly (−15%) billing below.</p>
  </div>
</section>
<section class="py-14 sm:py-20">
  <div class="shell">
    <div id="pricing-root" data-props='@json($plans)'></div>
  </div>
</section>
@endsection
