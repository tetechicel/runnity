@extends('layouts.landing')


@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/components-public.css') }}" />
@endpush

@section('body')
<main class="mx-auto w-full max-w-[1280px] flex-1 px-8 pb-24 pt-12">
  <p class="eyebrow">Communities</p>
      <h1 class="h1 mt-3">Find Your Running Community</h1>
      <p class="mt-3 max-w-[540px] text-base leading-6 text-muted">
        Browse running clubs across Indonesia. Search by name or filter by city
        to find your crew.
      </p>

      <!-- search bar -->
      <div
        class="mt-9 flex flex-col gap-3 rounded-3xl border border-line bg-white p-3 md:flex-row md:items-center"
      >
        <label class="relative flex-1">
          <svg
            class="pointer-events-none absolute left-5 top-1/2 size-4 -translate-y-1/2 text-muted"
          >
            <use href="#i-search" />
          </svg>
          <input
            id="q"
            type="search"
            placeholder="Search communities by name…"
            class="field pl-12"
          />
        </label>
        <label class="relative md:w-[250px]">
          <select
            id="city"
            class="field cursor-pointer appearance-none pr-10 font-medium"
          >
            <option>All cities</option>
            <option>Bandung</option>
            <option>Bekasi</option>
            <option>Bogor</option>
            <option>Jakarta</option>
            <option>Surabaya</option>
            <option>Yogyakarta</option>
          </select>
          <svg
            class="pointer-events-none absolute right-4 top-1/2 size-4 -translate-y-1/2 text-ink/50"
          >
            <use href="#i-chevron" />
          </svg>
        </label>
        <a
          href="{{ route('login') }}"
          class="inline-flex h-12 items-center justify-center gap-2 rounded-2xl px-6 text-sm font-semibold text-ink/60 transition hover:text-brand"
        >
          <svg class="size-4"><use href="#i-reset" /></svg>Reset
        </a>
      </div>

      <!-- chips -->
      <div class="mt-5 flex flex-wrap gap-2.5" id="chips">
        <a
          href="{{ route('login') }}"
          class="chip rounded-full border border-ink bg-ink px-4 py-2 text-sm font-semibold text-white transition"
        >
          All cities
        </a>
        <a
          href="{{ route('login') }}"
          class="chip rounded-full border border-line bg-white px-4 py-2 text-sm font-semibold text-ink transition hover:border-ink/30"
        >
          Bandung
        </a>
        <a
          href="{{ route('login') }}"
          class="chip rounded-full border border-line bg-white px-4 py-2 text-sm font-semibold text-ink transition hover:border-ink/30"
        >
          Bekasi
        </a>
        <a
          href="{{ route('login') }}"
          class="chip rounded-full border border-line bg-white px-4 py-2 text-sm font-semibold text-ink transition hover:border-ink/30"
        >
          Bogor
        </a>
        <a
          href="{{ route('login') }}"
          class="chip rounded-full border border-line bg-white px-4 py-2 text-sm font-semibold text-ink transition hover:border-ink/30"
        >
          Jakarta
        </a>
        <a
          href="{{ route('login') }}"
          class="chip rounded-full border border-line bg-white px-4 py-2 text-sm font-semibold text-ink transition hover:border-ink/30"
        >
          Surabaya
        </a>
        <a
          href="{{ route('login') }}"
          class="chip rounded-full border border-line bg-white px-4 py-2 text-sm font-semibold text-ink transition hover:border-ink/30"
        >
          Yogyakarta
        </a>
      </div>

      <p class="mt-7 text-sm text-muted">
        Showing <b id="shown" class="font-bold text-ink">7</b> of 7 communities
      </p>

      <div id="grid" class="mt-5 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        <article
          class="community-card group flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl"
        >
          <a
            href="{{ route('login') }}"
            class="relative block h-[220px] bg-gradient-to-br from-stone-300 to-stone-500"
          >
            <span
              class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold backdrop-blur"
              ><svg class="size-3"><use href="#i-pin" /></svg>Jakarta</span
            >
          </a>
          <div class="flex flex-1 flex-col p-5">
            <p class="text-xs font-bold uppercase tracking-[0.05em] text-brand">
              Road Running
            </p>
            <h3
              class="mt-1.5 font-display text-lg font-bold leading-7 tracking-[-0.02em]"
            >
              Jakarta Running Club
            </h3>
            <p class="mt-2 text-sm leading-[22.75px] text-muted">
              Weekday tempo sessions and weekend long runs around the Senayan
              sports complex.
            </p>
            <div class="mt-auto flex items-center justify-between pt-5">
              <span
                class="inline-flex items-center gap-1.5 text-xs font-medium text-ink/60"
                ><svg class="size-3.5"><use href="#i-users" /></svg>1.240
                members</span
              >
              <a href="{{ route('login') }}" class="btn btn-sm btn-outline"
                >View Details <svg class="size-3.5"><use href="#i-arrow" /></svg></a>
            </div>
          </div>
        </article>
        <article
          class="community-card group flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl"
        >
          <a
            href="{{ route('login') }}"
            class="relative block h-[220px] bg-gradient-to-br from-emerald-900 to-neutral-900"
          >
            <span
              class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold backdrop-blur"
              ><svg class="size-3"><use href="#i-pin" /></svg>Bogor</span
            >
          </a>
          <div class="flex flex-1 flex-col p-5">
            <p class="text-xs font-bold uppercase tracking-[0.05em] text-brand">
              Trail &amp; Nature
            </p>
            <h3
              class="mt-1.5 font-display text-lg font-bold leading-7 tracking-[-0.02em]"
            >
              Bogor Runners
            </h3>
            <p class="mt-2 text-sm leading-[22.75px] text-muted">
              Cool-morning runs through Kebun Raya and weekend trails at the
              foot of Mount Salak.
            </p>
            <div class="mt-auto flex items-center justify-between pt-5">
              <span
                class="inline-flex items-center gap-1.5 text-xs font-medium text-ink/60"
                ><svg class="size-3.5"><use href="#i-users" /></svg>680
                members</span
              >
              <a href="{{ route('login') }}" class="btn btn-sm btn-outline"
                >View Details <svg class="size-3.5"><use href="#i-arrow" /></svg></a>
            </div>
          </div>
        </article>
        <article
          class="community-card group flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl"
        >
          <a
            href="{{ route('login') }}"
            class="relative block h-[220px] bg-gradient-to-br from-amber-400 to-stone-700"
          >
            <span
              class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold backdrop-blur"
              ><svg class="size-3"><use href="#i-pin" /></svg>Bekasi</span
            >
          </a>
          <div class="flex flex-1 flex-col p-5">
            <p class="text-xs font-bold uppercase tracking-[0.05em] text-brand">
              Social Run
            </p>
            <h3
              class="mt-1.5 font-display text-lg font-bold leading-7 tracking-[-0.02em]"
            >
              Bekasi Run Together
            </h3>
            <p class="mt-2 text-sm leading-[22.75px] text-muted">
              A no-pressure social running group for commuters who want to start
              running together.
            </p>
            <div class="mt-auto flex items-center justify-between pt-5">
              <span
                class="inline-flex items-center gap-1.5 text-xs font-medium text-ink/60"
                ><svg class="size-3.5"><use href="#i-users" /></svg>520
                members</span
              >
              <a href="{{ route('login') }}" class="btn btn-sm btn-outline"
                >View Details <svg class="size-3.5"><use href="#i-arrow" /></svg></a>
            </div>
          </div>
        </article>
        <article
          class="community-card group flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl"
        >
          <a
            href="{{ route('login') }}"
            class="relative block h-[220px] bg-gradient-to-br from-amber-500 to-orange-900"
          >
            <span
              class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold backdrop-blur"
              ><svg class="size-3"><use href="#i-pin" /></svg>Bandung</span
            >
          </a>
          <div class="flex flex-1 flex-col p-5">
            <p class="text-xs font-bold uppercase tracking-[0.05em] text-brand">
              Road &amp; Hills
            </p>
            <h3
              class="mt-1.5 font-display text-lg font-bold leading-7 tracking-[-0.02em]"
            >
              Bandung Running Community
            </h3>
            <p class="mt-2 text-sm leading-[22.75px] text-muted">
              Hill training on Dago, city runs at Gedung Sate, and a strong
              half-marathon crew.
            </p>
            <div class="mt-auto flex items-center justify-between pt-5">
              <span
                class="inline-flex items-center gap-1.5 text-xs font-medium text-ink/60"
                ><svg class="size-3.5"><use href="#i-users" /></svg>910
                members</span
              >
              <a href="{{ route('login') }}" class="btn btn-sm btn-outline"
                >View Details <svg class="size-3.5"><use href="#i-arrow" /></svg></a>
            </div>
          </div>
        </article>
        <article
          class="community-card group flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl"
        >
          <a
            href="{{ route('login') }}"
            class="relative block h-[220px] bg-gradient-to-br from-amber-200 to-amber-400"
          >
            <span
              class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold backdrop-blur"
              ><svg class="size-3"><use href="#i-pin" /></svg>Yogyakarta</span
            >
          </a>
          <div class="flex flex-1 flex-col p-5">
            <p class="text-xs font-bold uppercase tracking-[0.05em] text-brand">
              Heritage Runs
            </p>
            <h3
              class="mt-1.5 font-display text-lg font-bold leading-7 tracking-[-0.02em]"
            >
              Jogja Runners
            </h3>
            <p class="mt-2 text-sm leading-[22.75px] text-muted">
              Sunrise runs past Tugu, Malioboro and the Kraton — culture and
              kilometres in one.
            </p>
            <div class="mt-auto flex items-center justify-between pt-5">
              <span
                class="inline-flex items-center gap-1.5 text-xs font-medium text-ink/60"
                ><svg class="size-3.5"><use href="#i-users" /></svg>760
                members</span
              >
              <a href="{{ route('login') }}" class="btn btn-sm btn-outline"
                >View Details <svg class="size-3.5"><use href="#i-arrow" /></svg></a>
            </div>
          </div>
        </article>
        <article
          class="community-card group flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl"
        >
          <a
            href="{{ route('login') }}"
            class="relative block h-[220px] bg-gradient-to-br from-slate-700 to-neutral-950"
          >
            <span
              class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold backdrop-blur"
              ><svg class="size-3"><use href="#i-pin" /></svg>Jakarta</span
            >
          </a>
          <div class="flex flex-1 flex-col p-5">
            <p class="text-xs font-bold uppercase tracking-[0.05em] text-brand">
              Night Running
            </p>
            <h3
              class="mt-1.5 font-display text-lg font-bold leading-7 tracking-[-0.02em]"
            >
              Senayan Night Runners
            </h3>
            <p class="mt-2 text-sm leading-[22.75px] text-muted">
              After-work runs for Jakartans who prefer city lights over sunrise
              alarms.
            </p>
            <div class="mt-auto flex items-center justify-between pt-5">
              <span
                class="inline-flex items-center gap-1.5 text-xs font-medium text-ink/60"
                ><svg class="size-3.5"><use href="#i-users" /></svg>430
                members</span
              >
              <a href="{{ route('login') }}" class="btn btn-sm btn-outline"
                >View Details <svg class="size-3.5"><use href="#i-arrow" /></svg></a>
            </div>
          </div>
        </article>
        <article
          class="community-card group flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl"
        >
          <a
            href="{{ route('login') }}"
            class="relative block h-[220px] bg-gradient-to-br from-lime-700 to-emerald-900"
          >
            <span
              class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold backdrop-blur"
              ><svg class="size-3"><use href="#i-pin" /></svg>Surabaya</span
            >
          </a>
          <div class="flex flex-1 flex-col p-5">
            <p class="text-xs font-bold uppercase tracking-[0.05em] text-brand">
              Road Running
            </p>
            <h3
              class="mt-1.5 font-display text-lg font-bold leading-7 tracking-[-0.02em]"
            >
              Surabaya Run Club
            </h3>
            <p class="mt-2 text-sm leading-[22.75px] text-muted">
              Fast-paced road sessions along Taman Bungkul and the Suramadu
              approach.
            </p>
            <div class="mt-auto flex items-center justify-between pt-5">
              <span
                class="inline-flex items-center gap-1.5 text-xs font-medium text-ink/60"
                ><svg class="size-3.5"><use href="#i-users" /></svg>590
                members</span
              >
              <a href="{{ route('login') }}" class="btn btn-sm btn-outline"
                >View Details <svg class="size-3.5"><use href="#i-arrow" /></svg></a>
            </div>
          </div>
        </article>
      </div>

      <p
        id="empty"
        class="mt-10 hidden rounded-3xl border border-dashed border-line bg-white p-10 text-center text-muted"
      >
        No communities match your search. Try a different name or city.
      </p>
  </main>
@endsection