@extends('layouts.app')

@section('content')
        <div class="mx-auto max-w-[928px]">
          <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">
            Communities
          </p>
          <h1
            class="mt-2 font-display text-4xl font-extrabold leading-tight tracking-[-0.03em] sm:text-[40px]"
          >
            Find Your Running Community
          </h1>
          <p class="mt-3 max-w-[560px] leading-6 text-muted">
            Browse running clubs across Indonesia. Search by name or filter by
            city to find your crew.
          </p>

          <div
            id="filters"
            class="mt-8 flex flex-col gap-3 rounded-[28px] border border-line bg-white p-3 sm:flex-row sm:items-center"
          >
            <label class="relative block flex-1"
              ><span class="sr-only">Search communities</span>
              <input
                id="q"
                type="search"
                placeholder="Search communities by name..."
                class="h-12 w-full rounded-2xl bg-paper px-5 text-base text-ink outline-none transition placeholder:text-muted focus:ring-2 focus:ring-brand/30"
            /></label>
            <label class="relative block sm:w-56"
              ><span class="sr-only">City</span>
              <select
                id="city"
                class="h-12 w-full appearance-none rounded-2xl bg-paper px-5 pr-10 text-base text-ink outline-none transition focus:ring-2 focus:ring-brand/30"
              >
                <option value="">All cities</option>
                <option>Bandung</option>
                <option>Bekasi</option>
                <option>Bogor</option>
                <option>Jakarta</option>
                <option>Surabaya</option>
                <option>Yogyakarta</option></select
              ><span
                class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-ink/50"
                ><svg class="size-4"><use href="#i-chevron" /></svg></span
            ></label>
            <a
              href="userDashboard.html"
              class="inline-flex h-12 items-center justify-center gap-2 rounded-2xl px-6 text-sm font-semibold text-ink/60 transition hover:text-ink"
            >
              <svg class="size-4"><use href="#i-reset" /></svg> Reset
            </a>
          </div>

          <div
            id="chips"
            class="mt-5 flex flex-wrap gap-2"
            role="group"
            aria-label="Filter by city"
          >
            <a
              href="userDashboard.html"
              aria-pressed="true"
              class="rounded-full bg-ink px-4 py-2 text-sm font-semibold text-white"
            >
              All cities</a
            ><a
              href="userDashboard.html"
              aria-pressed="false"
              class="rounded-full border border-line bg-white px-4 py-2 text-sm font-semibold text-ink/70 transition hover:border-ink/30"
            >
              Bandung</a
            ><a
              href="userDashboard.html"
              aria-pressed="false"
              class="rounded-full border border-line bg-white px-4 py-2 text-sm font-semibold text-ink/70 transition hover:border-ink/30"
            >
              Bekasi</a
            ><a
              href="userDashboard.html"
              aria-pressed="false"
              class="rounded-full border border-line bg-white px-4 py-2 text-sm font-semibold text-ink/70 transition hover:border-ink/30"
            >
              Bogor</a
            ><a
              href="userDashboard.html"
              aria-pressed="false"
              class="rounded-full border border-line bg-white px-4 py-2 text-sm font-semibold text-ink/70 transition hover:border-ink/30"
            >
              Jakarta</a
            ><a
              href="userDashboard.html"
              aria-pressed="false"
              class="rounded-full border border-line bg-white px-4 py-2 text-sm font-semibold text-ink/70 transition hover:border-ink/30"
            >
              Surabaya</a
            ><a
              href="userDashboard.html"
              aria-pressed="false"
              class="rounded-full border border-line bg-white px-4 py-2 text-sm font-semibold text-ink/70 transition hover:border-ink/30"
            >
              Yogyakarta
            </a>
          </div>
          <p class="mt-7 text-sm text-muted" aria-live="polite">
            Showing <strong id="shown" class="font-bold text-ink">7</strong> of
            7 communities
          </p>

          <div id="grid" class="mt-4 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            <article
              class="community-card flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl"
            >
              <a
                href="communityDetails.html"
                class="relative block h-[182px] bg-gradient-to-br from-stone-300 to-stone-500"
              >
                <span
                  class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold backdrop-blur"
                  ><svg class="size-3"><use href="#i-pin" /></svg>Jakarta</span
                >
              </a>
              <div class="flex flex-1 flex-col p-5">
                <p
                  class="text-xs font-bold uppercase tracking-[0.05em] text-brand"
                >
                  Road Running
                </p>
                <h3
                  class="mt-1.5 font-display text-lg font-bold leading-7 tracking-[-0.02em]"
                >
                  Jakarta Running Club
                </h3>
                <p
                  class="mt-2 line-clamp-2 text-sm leading-[22.75px] text-muted"
                >
                  Weekday tempo sessions and weekend long runs around the
                  Senayan sports complex.
                </p>
                <div
                  class="mt-auto flex items-center justify-between gap-2 pt-5"
                >
                  <span
                    class="inline-flex items-center gap-1.5 text-xs font-medium text-ink/60"
                    ><svg class="size-3.5"><use href="#i-users" /></svg>1.240
                    members</span
                  >
                  <a
                    href="communityDetails.html"
                    class="inline-flex h-9 items-center gap-2 rounded-full border border-line bg-white px-4 text-sm font-semibold transition hover:border-ink/30"
                    >View Details
                    <svg class="size-3.5"><use href="#i-arrow" /></svg></a>
                </div>
              </div>
            </article>
            <article
              class="community-card flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl"
            >
              <a
                href="communityDetails.html"
                class="relative block h-[182px] bg-gradient-to-br from-emerald-900 to-neutral-900"
              >
                <span
                  class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold backdrop-blur"
                  ><svg class="size-3"><use href="#i-pin" /></svg>Bogor</span
                >
              </a>
              <div class="flex flex-1 flex-col p-5">
                <p
                  class="text-xs font-bold uppercase tracking-[0.05em] text-brand"
                >
                  Trail &amp; Nature
                </p>
                <h3
                  class="mt-1.5 font-display text-lg font-bold leading-7 tracking-[-0.02em]"
                >
                  Bogor Runners
                </h3>
                <p
                  class="mt-2 line-clamp-2 text-sm leading-[22.75px] text-muted"
                >
                  Cool-morning runs through Kebun Raya and weekend trails at the
                  foot of Mount Salak.
                </p>
                <div
                  class="mt-auto flex items-center justify-between gap-2 pt-5"
                >
                  <span
                    class="inline-flex items-center gap-1.5 text-xs font-medium text-ink/60"
                    ><svg class="size-3.5"><use href="#i-users" /></svg>680
                    members</span
                  >
                  <a
                    href="communityDetails.html"
                    class="inline-flex h-9 items-center gap-2 rounded-full border border-line bg-white px-4 text-sm font-semibold transition hover:border-ink/30"
                    >View Details
                    <svg class="size-3.5"><use href="#i-arrow" /></svg></a>
                </div>
              </div>
            </article>
            <article
              class="community-card flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl"
            >
              <a
                href="communityDetails.html"
                class="relative block h-[182px] bg-gradient-to-br from-amber-400 to-stone-700"
              >
                <span
                  class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold backdrop-blur"
                  ><svg class="size-3"><use href="#i-pin" /></svg>Bekasi</span
                >
              </a>
              <div class="flex flex-1 flex-col p-5">
                <p
                  class="text-xs font-bold uppercase tracking-[0.05em] text-brand"
                >
                  Social Run
                </p>
                <h3
                  class="mt-1.5 font-display text-lg font-bold leading-7 tracking-[-0.02em]"
                >
                  Bekasi Run Together
                </h3>
                <p
                  class="mt-2 line-clamp-2 text-sm leading-[22.75px] text-muted"
                >
                  A no-pressure social running group for commuters who want to
                  start running together.
                </p>
                <div
                  class="mt-auto flex items-center justify-between gap-2 pt-5"
                >
                  <span
                    class="inline-flex items-center gap-1.5 text-xs font-medium text-ink/60"
                    ><svg class="size-3.5"><use href="#i-users" /></svg>520
                    members</span
                  >
                  <a
                    href="communityDetails.html"
                    class="inline-flex h-9 items-center gap-2 rounded-full border border-line bg-white px-4 text-sm font-semibold transition hover:border-ink/30"
                    >View Details
                    <svg class="size-3.5"><use href="#i-arrow" /></svg></a>
                </div>
              </div>
            </article>
            <article
              class="community-card flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl"
            >
              <a
                href="communityDetails.html"
                class="relative block h-[182px] bg-gradient-to-br from-amber-500 to-orange-900"
              >
                <span
                  class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold backdrop-blur"
                  ><svg class="size-3"><use href="#i-pin" /></svg>Bandung</span
                >
              </a>
              <div class="flex flex-1 flex-col p-5">
                <p
                  class="text-xs font-bold uppercase tracking-[0.05em] text-brand"
                >
                  Road &amp; Hills
                </p>
                <h3
                  class="mt-1.5 font-display text-lg font-bold leading-7 tracking-[-0.02em]"
                >
                  Bandung Running Community
                </h3>
                <p
                  class="mt-2 line-clamp-2 text-sm leading-[22.75px] text-muted"
                >
                  Hill training on Dago, city runs at Gedung Sate, and a strong
                  half-marathon crew.
                </p>
                <div
                  class="mt-auto flex items-center justify-between gap-2 pt-5"
                >
                  <span
                    class="inline-flex items-center gap-1.5 text-xs font-medium text-ink/60"
                    ><svg class="size-3.5"><use href="#i-users" /></svg>910
                    members</span
                  >
                  <a
                    href="communityDetails.html"
                    class="inline-flex h-9 items-center gap-2 rounded-full border border-line bg-white px-4 text-sm font-semibold transition hover:border-ink/30"
                    >View Details
                    <svg class="size-3.5"><use href="#i-arrow" /></svg></a>
                </div>
              </div>
            </article>
            <article
              class="community-card flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl"
            >
              <a
                href="communityDetails.html"
                class="relative block h-[182px] bg-gradient-to-br from-amber-200 to-amber-400"
              >
                <span
                  class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold backdrop-blur"
                  ><svg class="size-3"><use href="#i-pin" /></svg>Yogyakarta</span
                >
              </a>
              <div class="flex flex-1 flex-col p-5">
                <p
                  class="text-xs font-bold uppercase tracking-[0.05em] text-brand"
                >
                  Heritage Runs
                </p>
                <h3
                  class="mt-1.5 font-display text-lg font-bold leading-7 tracking-[-0.02em]"
                >
                  Jogja Runners
                </h3>
                <p
                  class="mt-2 line-clamp-2 text-sm leading-[22.75px] text-muted"
                >
                  Sunrise runs past Tugu, Malioboro and the Kraton — culture and
                  kilometres in one.
                </p>
                <div
                  class="mt-auto flex items-center justify-between gap-2 pt-5"
                >
                  <span
                    class="inline-flex items-center gap-1.5 text-xs font-medium text-ink/60"
                    ><svg class="size-3.5"><use href="#i-users" /></svg>760
                    members</span
                  >
                  <a
                    href="communityDetails.html"
                    class="inline-flex h-9 items-center gap-2 rounded-full border border-line bg-white px-4 text-sm font-semibold transition hover:border-ink/30"
                    >View Details
                    <svg class="size-3.5"><use href="#i-arrow" /></svg></a>
                </div>
              </div>
            </article>
            <article
              class="community-card flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl"
            >
              <a
                href="communityDetails.html"
                class="relative block h-[182px] bg-gradient-to-br from-slate-700 to-neutral-950"
              >
                <span
                  class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold backdrop-blur"
                  ><svg class="size-3"><use href="#i-pin" /></svg>Jakarta</span>
              </a>
              <div class="flex flex-1 flex-col p-5">
                <p
                  class="text-xs font-bold uppercase tracking-[0.05em] text-brand"
                >
                  Night Running
                </p>
                <h3
                  class="mt-1.5 font-display text-lg font-bold leading-7 tracking-[-0.02em]"
                >
                  Senayan Night Runners
                </h3>
                <p
                  class="mt-2 line-clamp-2 text-sm leading-[22.75px] text-muted"
                >
                  After-work runs for Jakartans who prefer city lights over
                  sunrise alarms.
                </p>
                <div
                  class="mt-auto flex items-center justify-between gap-2 pt-5"
                >
                  <span
                    class="inline-flex items-center gap-1.5 text-xs font-medium text-ink/60"
                    ><svg class="size-3.5"><use href="#i-users" /></svg>430
                    members</span
                  >
                  <a
                    href="communityDetails.html"
                    class="inline-flex h-9 items-center gap-2 rounded-full border border-line bg-white px-4 text-sm font-semibold transition hover:border-ink/30"
                    >View Details
                    <svg class="size-3.5"><use href="#i-arrow" /></svg></a>
                </div>
              </div>
            </article>
            <article
              class="community-card flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl"
            >
              <a
                href="communityDetails.html"
                class="relative block h-[182px] bg-gradient-to-br from-lime-700 to-emerald-900"
              >
                <span
                  class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold backdrop-blur"
                  ><svg class="size-3"><use href="#i-pin" /></svg>Surabaya</span
                >
              </a>
              <div class="flex flex-1 flex-col p-5">
                <p
                  class="text-xs font-bold uppercase tracking-[0.05em] text-brand"
                >
                  Road Running
                </p>
                <h3
                  class="mt-1.5 font-display text-lg font-bold leading-7 tracking-[-0.02em]"
                >
                  Surabaya Run Club
                </h3>
                <p
                  class="mt-2 line-clamp-2 text-sm leading-[22.75px] text-muted"
                >
                  Fast-paced road sessions along Taman Bungkul and the Suramadu
                  approach.
                </p>
                <div
                  class="mt-auto flex items-center justify-between gap-2 pt-5"
                >
                  <span
                    class="inline-flex items-center gap-1.5 text-xs font-medium text-ink/60"><svg class="size-3.5"><use href="#i-users" /></svg>590
                    members</span
                  >
                  <a
                    href="communityDetails.html"
                    class="inline-flex h-9 items-center gap-2 rounded-full border border-line bg-white px-4 text-sm font-semibold transition hover:border-ink/30"
                    >View Details
                    <svg class="size-3.5"><use href="#i-arrow" /></svg></a>
                </div>
              </div>
            </article>
          </div>
          <p
            id="empty"
            class="mt-10 hidden rounded-3xl border border-dashed border-line bg-white p-10 text-center text-sm text-muted"
          >
            No communities match your search.
            <a
              href="userDashboard.html"
              class="font-semibold text-brand-dark hover:underline"
            >
              Reset filters
            </a>
          </p>
        </div>
@endsection