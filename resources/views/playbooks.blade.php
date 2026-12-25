@extends('layouts.app')
@section('title', 'Growth Playbooks & Checklists — Abdul Manan')
@section('content')
<section class="py-16 sm:py-20 border-b border-[var(--line)]">
  <div class="shell">
    <p class="font-mono-meta text-xs uppercase tracking-wider text-[var(--muted)] mb-3">Playbooks</p>
    <h1 class="font-display text-4xl sm:text-6xl font-medium tracking-[-0.035em] leading-[1.02]">Checklists you can run today</h1>
    <p class="text-base sm:text-lg text-[var(--muted)] max-w-2xl mt-4">Check items off as you audit your own store — progress persists automatically in your browser.</p>
  </div>
</section>
<section class="py-14 sm:py-20">
  <div class="shell">
    <div id="playbooks-root" data-props='@json($playbooks)'></div>
  </div>
</section>
@endsection
