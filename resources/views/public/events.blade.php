@extends('layouts.landing')


@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/components-public.css') }}" />
@endpush

@section('body')
<main class="mx-auto w-full max-w-[1280px] flex-1 px-8 pb-24 pt-12">
  <p class="eyebrow">Events</p>
      <h1 class="h1 mt-3">Upcoming Running Events</h1>
      <p class="mt-3 max-w-[540px] text-base leading-6 text-muted">
        From fun runs to full marathons — find your next start line and register
        right here on Runnity.
      </p>

      <div class="mt-9 rounded-3xl border border-line bg-white p-3">
        <label class="relative block">
          <svg class="pointer-events-none absolute left-5 top-1/2 size-4 -translate-y-1/2 text-muted">
            <use href="#i-search" />
          </svg>
          <input id="q" type="search" placeholder="Search by event name or location (e.g. Bandung, Monas)…" class="field pl-12" />
        </label>
      </div>

      <section id="upcoming-section" class="mt-12">
        <h2 class="flex items-center gap-3 font-display text-xl font-bold tracking-[-0.01em]">
          Upcoming
          <span id="up-count" class="rounded-full bg-brand-tint px-2 py-0.5 text-xs font-bold text-brand-dark">5</span>
        </h2>
        <div class="mt-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          <article class="event-card flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl">
            <a href="{{ route('events') }}" class="relative block h-[200px] bg-gradient-to-br from-stone-500 to-stone-800">
              <div class="absolute left-3 top-3 flex w-[52px] flex-col items-center rounded-2xl bg-white py-1.5 shadow-sm">
                <span class="text-[10px] font-bold uppercase leading-[15px] tracking-[0.1em] text-brand">Nov</span>
                <span class="font-display text-2xl font-extrabold leading-6">14</span>
                <span class="mt-0.5 text-[10px] font-medium leading-[15px] text-muted">Sat</span>
              </div>
              <span class="absolute right-3 top-3 rounded-full px-2.5 py-1 text-xs font-semibold backdrop-blur bg-white/90 text-ink">Upcoming</span>
            </a>
            <div class="flex flex-1 flex-col p-5">
              <p class="flex items-center gap-1.5 text-xs text-ink/60">
                <svg class="size-3.5 text-brand"><use href="#i-pin" /></svg><span>Kebun Raya Bogor, Bogor</span><span class="size-1 rounded-full bg-line"></span><span>05:30</span>
              </p>
              <h3 class="mt-2 font-display text-lg font-bold leading-7 tracking-[-0.02em]">
                Bogor Morning Run
              </h3>
              <p class="mt-1.5 text-sm leading-[22.75px] text-muted">
                Fresh air, misty hills and a scenic loop around Kebun Raya.
              </p>
              <div class="mt-auto flex items-center justify-between pt-5">
                <span class="inline-flex items-center gap-1 rounded-full bg-brand-tint px-2.5 py-1 text-xs font-semibold text-brand-dark"><span class="size-1.5 rounded-full bg-brand"></span>9d 21h
                  left</span><a href="{{ route('events') }}" class="btn btn-sm btn-dark">View Details
                  <svg class="size-3.5"><use href="#i-arrow" /></svg></a>
              </div>
            </div>
          </article>
          <article class="event-card flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl">
            <a href="{{ route('events') }}" class="relative block h-[200px] bg-gradient-to-br from-sky-400 to-blue-700">
              <div class="absolute left-3 top-3 flex w-[52px] flex-col items-center rounded-2xl bg-white py-1.5 shadow-sm">
                <span class="text-[10px] font-bold uppercase leading-[15px] tracking-[0.1em] text-brand">Nov</span>
                <span class="font-display text-2xl font-extrabold leading-6">21</span>
                <span class="mt-0.5 text-[10px] font-medium leading-[15px] text-muted">Sat</span>
              </div>
              <span class="absolute right-3 top-3 rounded-full px-2.5 py-1 text-xs font-semibold backdrop-blur bg-white/90 text-ink">Upcoming</span>
            </a>
            <div class="flex flex-1 flex-col p-5">
              <p class="flex items-center gap-1.5 text-xs text-ink/60">
                <svg class="size-3.5 text-brand"><use href="#i-pin" /></svg><span>Summarecon Mall Bekasi, Bekasi</span><span class="size-1 rounded-full bg-line"></span><span>06:00</span>
              </p>
              <h3 class="mt-2 font-display text-lg font-bold leading-7 tracking-[-0.02em]">
                Bekasi Fun Run
              </h3>
              <p class="mt-1.5 text-sm leading-[22.75px] text-muted">
                A friendly 5K for first-timers, families and running buddies.
              </p>
              <div class="mt-auto flex items-center justify-between pt-5">
                <span class="inline-flex items-center gap-1 rounded-full bg-brand-tint px-2.5 py-1 text-xs font-semibold text-brand-dark"><span class="size-1.5 rounded-full bg-brand"></span>16d 21h
                  left</span><a href="{{ route('login') }}" class="btn btn-sm btn-dark">View Details
                  <svg class="size-3.5"><use href="#i-arrow" /></svg></a>
              </div>
            </div>
          </article>
          <article class="event-card flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl">
            <a href="{{ route('login') }}" class="relative block h-[200px] bg-gradient-to-br from-neutral-500 to-neutral-800">
              <div class="absolute left-3 top-3 flex w-[52px] flex-col items-center rounded-2xl bg-white py-1.5 shadow-sm">
                <span class="text-[10px] font-bold uppercase leading-[15px] tracking-[0.1em] text-brand">Nov</span>
                <span class="font-display text-2xl font-extrabold leading-6">28</span>
                <span class="mt-0.5 text-[10px] font-medium leading-[15px] text-muted">Sat</span>
              </div>
              <span class="absolute right-3 top-3 rounded-full px-2.5 py-1 text-xs font-semibold backdrop-blur bg-white/90 text-ink">Upcoming</span>
            </a>
            <div class="flex flex-1 flex-col p-5">
              <p class="flex items-center gap-1.5 text-xs text-ink/60">
                <svg class="size-3.5 text-brand"><use href="#i-pin" /></svg><span>Monumen Nasional (Monas), Jakarta</span><span class="size-1 rounded-full bg-line"></span><span>05:00</span>
              </p>
              <h3 class="mt-2 font-display text-lg font-bold leading-7 tracking-[-0.02em]">
                Jakarta City Run
              </h3>
              <p class="mt-1.5 text-sm leading-[22.75px] text-muted">
                Run the capital car-free, from Monas to Bundaran HI.
              </p>
              <div class="mt-auto flex items-center justify-between pt-5">
                <span class="inline-flex items-center gap-1 rounded-full bg-brand-tint px-2.5 py-1 text-xs font-semibold text-brand-dark"><span class="size-1.5 rounded-full bg-brand"></span>23d 20h
                  left</span><a href="{{ route('login') }}" class="btn btn-sm btn-dark">View Details
                  <svg class="size-3.5"><use href="#i-arrow" /></svg></a>
              </div>
            </div>
          </article>
          <article class="event-card flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl">
            <a href="{{ route('login') }}" class="relative block h-[200px] bg-gradient-to-br from-neutral-800 to-black">
              <div class="absolute left-3 top-3 flex w-[52px] flex-col items-center rounded-2xl bg-white py-1.5 shadow-sm">
                <span class="text-[10px] font-bold uppercase leading-[15px] tracking-[0.1em] text-brand">Dec</span>
                <span class="font-display text-2xl font-extrabold leading-6">12</span>
                <span class="mt-0.5 text-[10px] font-medium leading-[15px] text-muted">Sat</span>
              </div>
              <span class="absolute right-3 top-3 rounded-full px-2.5 py-1 text-xs font-semibold backdrop-blur bg-white/90 text-ink">Upcoming</span>
            </a>
            <div class="flex flex-1 flex-col p-5">
              <p class="flex items-center gap-1.5 text-xs text-ink/60">
                <svg class="size-3.5 text-brand"><use href="#i-pin" /></svg><span>Gedung Sate, Bandung</span><span class="size-1 rounded-full bg-line"></span><span>19:00</span>
              </p>
              <h3 class="mt-2 font-display text-lg font-bold leading-7 tracking-[-0.02em]">
                Bandung Night Run
              </h3>
              <p class="mt-1.5 text-sm leading-[22.75px] text-muted">
                Glow through the cool Bandung night past Gedung Sate.
              </p>
              <div class="mt-auto flex items-center justify-between pt-5">
                <span class="inline-flex items-center gap-1 rounded-full bg-brand-tint px-2.5 py-1 text-xs font-semibold text-brand-dark"><span class="size-1.5 rounded-full bg-brand"></span>38d 10h
                  left</span><a href="{{ route('login') }}" class="btn btn-sm btn-dark">View Details
                  <svg class="size-3.5"><use href="#i-arrow" /></svg></a>
              </div>
            </div>
          </article>
          <article class="event-card flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl">
            <a href="{{ route('login') }}" class="relative block h-[200px] bg-gradient-to-br from-emerald-700 to-stone-700">
              <div class="absolute left-3 top-3 flex w-[52px] flex-col items-center rounded-2xl bg-white py-1.5 shadow-sm">
                <span class="text-[10px] font-bold uppercase leading-[15px] tracking-[0.1em] text-brand">Jan</span>
                <span class="font-display text-2xl font-extrabold leading-6">3</span>
                <span class="mt-0.5 text-[10px] font-medium leading-[15px] text-muted">Sun</span>
              </div>
              <span class="absolute right-3 top-3 rounded-full px-2.5 py-1 text-xs font-semibold backdrop-blur bg-white/90 text-ink">Upcoming</span>
            </a>
            <div class="flex flex-1 flex-col p-5">
              <p class="flex items-center gap-1.5 text-xs text-ink/60">
                <svg class="size-3.5 text-brand"><use href="#i-pin" /></svg><span>Kompleks Candi Prambanan, Yogyakarta</span><span class="size-1 rounded-full bg-line"></span><span>05:00</span>
              </p>
              <h3 class="mt-2 font-display text-lg font-bold leading-7 tracking-[-0.02em]">
                Yogyakarta Running Festival
              </h3>
              <p class="mt-1.5 text-sm leading-[22.75px] text-muted">
                Sunrise over Prambanan — a running festival with heritage views.
              </p>
              <div class="mt-auto flex items-center justify-between pt-5">
                <span class="inline-flex items-center gap-1 rounded-full bg-brand-tint px-2.5 py-1 text-xs font-semibold text-brand-dark"><span class="size-1.5 rounded-full bg-brand"></span>59d 20h
                  left</span><a href="{{ route('login') }}" class="btn btn-sm btn-dark">View Details
                  <svg class="size-3.5"><use href="#i-arrow" /></svg></a>
              </div>
            </div>
          </article>
        </div>
      </section>

      <section id="past-section" class="mt-16">
        <h2 class="flex items-center gap-3 font-display text-xl font-bold tracking-[-0.01em]">
          Past events
          <span id="past-count" class="rounded-full bg-white px-2 py-0.5 text-xs font-bold text-ink/60">1</span>
        </h2>
        <div class="mt-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          <article class="event-card flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl">
            <a href="{{ route('login') }}" class="relative block h-[200px] bg-gradient-to-br from-stone-400 to-stone-600">
              <div class="absolute left-3 top-3 flex w-[52px] flex-col items-center rounded-2xl bg-white py-1.5 shadow-sm">
                <span class="text-[10px] font-bold uppercase leading-[15px] tracking-[0.1em] text-brand">Oct</span>
                <span class="font-display text-2xl font-extrabold leading-6">23</span>
                <span class="mt-0.5 text-[10px] font-medium leading-[15px] text-muted">Fri</span>
              </div>
              <span class="absolute right-3 top-3 rounded-full px-2.5 py-1 text-xs font-semibold backdrop-blur bg-ink/80 text-white">Past event</span>
            </a>
            <div class="flex flex-1 flex-col p-5">
              <p class="flex items-center gap-1.5 text-xs text-ink/60">
                <svg class="size-3.5 text-brand"><use href="#i-pin" /></svg><span>Tugu Pahlawan, Surabaya</span><span class="size-1 rounded-full bg-line"></span><span>05:30</span>
              </p>
              <h3 class="mt-2 font-display text-lg font-bold leading-7 tracking-[-0.02em]">
                Surabaya Heroes Run
              </h3>
              <p class="mt-1.5 text-sm leading-[22.75px] text-muted">
                A tribute run through the City of Heroes.
              </p>
              <div class="mt-auto flex items-center justify-between pt-5">
                <span class="inline-flex items-center rounded-full bg-paper px-2.5 py-1 text-xs font-semibold text-ink/60">Past event</span><a href="{{ route('login') }}" class="btn btn-sm btn-outline">View Details
                  <svg class="size-3.5"><use href="#i-arrow" /></svg></a>
              </div>
            </div>
          </article>
        </div>
      </section>

      <p id="empty" class="mt-10 hidden rounded-3xl border border-dashed border-line bg-white p-10 text-center text-muted">
        No events match your search. Try a different name or location.
      </p>
</main>
@endsection