@extends('layouts.app')

@section('title', $service['name'] . ' — Abdul Manan')
@section('description', $service['lead'])

@section('content')
<section class="py-16 sm:py-24 border-b border-[var(--line)]">
  <div class="shell">
    <div class="inline-flex items-center gap-2 font-mono-meta text-xs uppercase tracking-wider text-[var(--muted)] mb-4">
      <i class="w-2.5 h-2.5 rounded-full" style="background: {{ $service['color'] }}"></i>
      <span>Door {{ $service['num'] }} · {{ $service['name'] }}</span>
    </div>
    <h1 class="font-display text-4xl sm:text-6xl font-medium tracking-[-0.035em] leading-[1.02] max-w-[16ch]">{{ $service['headline'] }}</h1>
    <p class="text-base sm:text-lg text-[var(--muted)] max-w-2xl mt-5 leading-relaxed">{{ $service['lead'] }}</p>
    <div class="flex flex-wrap items-center gap-6 mt-8">
      <div>
        <span class="font-display text-3xl font-medium" style="color: var(--accent)">{{ $service['metric'] }}</span>
        <span class="block font-mono-meta text-xs text-[var(--muted)]">{{ $service['duration'] }}</span>
      </div>
      <a href="/audit" class="uv-btn">Request free {{ $service['name'] }} audit →</a>
    </div>
  </div>
</section>

<section class="py-16 sm:py-20 border-b border-[var(--line)] bg-[var(--panel)]">
  <div class="shell">
    <h2 class="font-display text-2xl sm:text-3xl font-medium tracking-tight mb-8">What is included</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      @foreach ($service['deliverables'] as $i => $d)
        <div class="flex gap-4 p-5 rounded-xl border border-[var(--line)] bg-[var(--bg)]">
          <span class="font-mono-meta text-xs text-[var(--muted)] mt-0.5">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
          <p class="text-sm sm:text-base leading-relaxed">{{ $d }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>

@if (count($caseStudies))
<section class="py-16 sm:py-20 border-b border-[var(--line)]">
  <div class="shell">
    <h2 class="font-display text-2xl sm:text-3xl font-medium tracking-tight mb-8">Related outcome</h2>
    @foreach ($caseStudies as $c)
      <div class="p-7 rounded-2xl border border-[var(--line)] bg-[var(--panel)] max-w-3xl">
        <span class="font-mono-meta text-xs text-[var(--muted)]">{{ $c['badge'] }} · {{ $c['source'] }}</span>
        <h3 class="font-display text-2xl font-medium mt-2">{{ $c['title'] }}</h3>
        <p class="font-display text-3xl font-medium mt-2" style="color: var(--accent)">{{ $c['metric'] }}</p>
        <div class="grid gap-2.5 mt-4 text-sm text-[var(--muted)] leading-relaxed">
          <p><strong class="text-[var(--fg)] font-medium">Problem:</strong> {{ $c['problem'] }}</p>
          <p><strong class="text-[var(--fg)] font-medium">Work:</strong> {{ $c['work'] }}</p>
          <p><strong class="text-[var(--fg)] font-medium">Outcome:</strong> {{ $c['outcome'] }}</p>
        </div>
      </div>
    @endforeach
  </div>
</section>
@endif
@endsection
