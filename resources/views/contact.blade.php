@extends('layouts.app')
@section('title', 'Contact — Abdul Manan')
@section('content')
<section class="py-16 sm:py-20 border-b border-[var(--line)]">
  <div class="shell">
    <p class="font-mono-meta text-xs uppercase tracking-wider text-[var(--muted)] mb-3">Contact</p>
    <h1 class="font-display text-4xl sm:text-6xl font-medium tracking-[-0.035em] leading-[1.02]">Tell me about your store</h1>
    <p class="text-base sm:text-lg text-[var(--muted)] max-w-2xl mt-4">Submissions are saved directly via Laravel into SQLite and visible inside <a href="/admin/enquiries" class="underline">/admin/enquiries</a>.</p>
  </div>
</section>
<section class="py-14 sm:py-20">
  <div class="shell max-w-2xl">
    <form method="POST" action="{{ route('enquiries.store') }}" class="grid gap-5">
      @csrf
      <input type="hidden" name="type" value="contact" />
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <label class="grid gap-1.5 text-sm font-medium">
          <span>Your name</span>
          <input type="text" name="name" required value="{{ old('name') }}" class="am-input" />
        </label>
        <label class="grid gap-1.5 text-sm font-medium">
          <span>Email</span>
          <input type="email" name="email" required value="{{ old('email') }}" class="am-input" />
        </label>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <label class="grid gap-1.5 text-sm font-medium">
          <span>Primary channel</span>
          <select name="service" class="am-input">
            @foreach ($services as $s)
              <option value="{{ $s['name'] }}">{{ $s['name'] }}</option>
            @endforeach
            <option value="Full-Stack Growth">Full-Stack Growth</option>
          </select>
        </label>
        <label class="grid gap-1.5 text-sm font-medium">
          <span>Monthly budget</span>
          <select name="budget" class="am-input">
            <option value="$950 / mo">$950 / mo</option>
            <option value="$1,850 / mo">$1,850 / mo</option>
            <option value="$2,900 / mo">$2,900 / mo</option>
            <option value="One-time project">One-time project</option>
          </select>
        </label>
      </div>
      <label class="grid gap-1.5 text-sm font-medium">
        <span>Message</span>
        <textarea name="message" required rows="5" class="am-input" placeholder="Share your store URL, main bottleneck, and goals...">{{ old('message') }}</textarea>
      </label>
      @if ($errors->any())
        <div class="p-4 rounded-xl border border-red-500/40 text-sm text-red-700 dark:text-red-300">
          {{ $errors->first() }}
        </div>
      @endif
      <div>
        <button type="submit" class="uv-btn">Send message →</button>
      </div>
    </form>
  </div>
</section>
@endsection
