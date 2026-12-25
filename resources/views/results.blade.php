@extends('layouts.app')
@section('title', 'Results & Case Studies — Abdul Manan')
@section('content')
<section class="py-16 sm:py-20 border-b border-[var(--line)]">
  <div class="shell">
    <p class="font-mono-meta text-xs uppercase tracking-wider text-[var(--muted)] mb-3">Results</p>
    <h1 class="font-display text-4xl sm:text-6xl font-medium tracking-[-0.035em] leading-[1.02]">Proof over promises</h1>
    <p class="text-base sm:text-lg text-[var(--muted)] max-w-2xl mt-4">Filter by channel and click any row to open the full problem, execution, and outcome breakdown.</p>
  </div>
</section>
<section class="py-14 sm:py-20">
  <div class="shell">
    <div id="results-root" data-props='@json($caseStudies)'></div>
  </div>
</section>
@endsection
