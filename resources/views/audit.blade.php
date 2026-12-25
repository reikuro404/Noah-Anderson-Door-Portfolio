@extends('layouts.app')
@section('title', 'Free 5-Min Store & Ad Audit — Abdul Manan')
@section('content')
<section class="py-16 sm:py-20 border-b border-[var(--line)]">
  <div class="shell">
    <p class="font-mono-meta text-xs uppercase tracking-wider text-[var(--muted)] mb-3">Free teardown</p>
    <h1 class="font-display text-4xl sm:text-6xl font-medium tracking-[-0.035em] leading-[1.02]">Get a 5-min store and ad audit</h1>
    <p class="text-base sm:text-lg text-[var(--muted)] max-w-2xl mt-4">No pitch deck. I'll record a quick Loom showing your biggest SEO, tracking, speed, and conversion leaks.</p>
  </div>
</section>
<section class="py-14 sm:py-20">
  <div class="shell max-w-2xl">
    <form method="POST" action="{{ route('enquiries.store') }}" class="grid gap-5">
      @csrf
      <input type="hidden" name="type" value="audit" />
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <label class="grid gap-1.5 text-sm font-medium">
          <span>Your name</span>
          <input type="text" name="name" required value="{{ old('name') }}" class="am-input" />
        </label>
        <label class="grid gap-1.5 text-sm font-medium">
          <span>Work email</span>
          <input type="email" name="email" required value="{{ old('email') }}" class="am-input" />
        </label>
      </div>
      <label class="grid gap-1.5 text-sm font-medium">
        <span>Store URL</span>
        <input type="text" name="store_url" placeholder="https://yourstore.com" value="{{ old('store_url') }}" class="am-input" />
      </label>
      <label class="grid gap-1.5 text-sm font-medium">
        <span>What should I look at first?</span>
        <select name="service" class="am-input">
          @foreach ($services as $s)
            <option value="{{ $s['name'] }}">{{ $s['name'] }}</option>
          @endforeach
          <option value="Full Store + Ads">Full Store + Ads</option>
        </select>
      </label>
      <label class="grid gap-1.5 text-sm font-medium">
        <span>Main bottleneck right now</span>
        <textarea name="message" required rows="4" class="am-input" placeholder="E.g. rising Meta CPA, slow mobile PDP, low organic traffic...">{{ old('message') }}</textarea>
      </label>
      <div>
        <button type="submit" class="uv-btn">Request free Loom audit →</button>
      </div>
    </form>
  </div>
</section>
@endsection
