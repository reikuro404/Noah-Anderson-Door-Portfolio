@extends('layouts.app')
@section('title', 'Enquiries Inbox — Noah Anderson')
@section('content')
<section class="py-16 sm:py-20 border-b border-[var(--line)]">
  <div class="shell">
    <p class="font-mono-meta text-xs uppercase tracking-wider text-[var(--muted)] mb-3">Admin · SQLite</p>
    <h1 class="font-display text-4xl sm:text-5xl font-medium tracking-[-0.03em]">Enquiries Inbox</h1>
    <p class="text-sm text-[var(--muted)] mt-2">{{ $enquiries->count() }} total submission(s) stored in the Laravel database.</p>
  </div>
</section>
<section class="py-12 sm:py-16">
  <div class="shell">
    @if ($enquiries->isEmpty())
      <p class="text-sm text-[var(--muted)]">No enquiries yet. Submit the <a href="/contact" class="underline">contact</a> or <a href="/audit" class="underline">audit</a> form to test the database pipeline.</p>
    @else
      <div class="grid gap-4">
        @foreach ($enquiries as $e)
          <article class="p-6 rounded-2xl border border-[var(--line)] bg-[var(--panel)]">
            <div class="flex flex-wrap justify-between gap-2 text-xs font-mono-meta text-[var(--muted)] mb-2">
              <span class="uppercase">{{ $e->type }} · {{ $e->service ?? 'General' }} {{ $e->budget ? '· ' . $e->budget : '' }}</span>
              <span>{{ $e->created_at->diffForHumans() }}</span>
            </div>
            <h2 class="font-display text-xl font-medium">{{ $e->name }} <span class="text-sm font-normal text-[var(--muted)]">&lt;{{ $e->email }}&gt;</span></h2>
            @if ($e->store_url)
              <p class="text-xs font-mono-meta mt-1" style="color: var(--accent)">{{ $e->store_url }}</p>
            @endif
            <p class="text-sm text-[var(--muted)] mt-3 leading-relaxed">{{ $e->message }}</p>
          </article>
        @endforeach
      </div>
    @endif
  </div>
</section>
@endsection
