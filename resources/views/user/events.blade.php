@extends('layouts.app')

@section('content')
        <div class="mx-auto max-w-[928px]">
          <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">
            Events
          </p>
          <h1
            class="mt-2 font-display text-4xl font-extrabold leading-tight tracking-[-0.03em] sm:text-[40px]"
          >
            Upcoming Running Events
          </h1>
          <p class="mt-3 max-w-[580px] leading-6 text-muted">
            From fun runs to full marathons — find your next start line and
            register right here on Runnity.
          </p>

          <div class="mt-8 rounded-[28px] border border-line bg-white p-3">
            <label class="block"
              ><span class="sr-only">Search events</span>
              <input
                id="q"
                type="search"
                placeholder="Search by event name or location (e.g. Bandung, Monas)..."
                class="h-12 w-full rounded-2xl bg-paper px-5 text-base outline-none transition placeholder:text-muted focus:ring-2 focus:ring-brand/30"
            /></label>
          </div>

          <section id="up-sec" class="mt-10">
            <h2
              class="flex items-center gap-3 font-display text-2xl font-bold tracking-[-0.02em]"
            >
              Upcoming
              <span
                id="up-n"
                class="grid h-6 min-w-6 place-items-center rounded-full bg-brand-tint px-2 text-xs font-bold text-brand-dark"
                >1</span
              >
            </h2>
            <div id="up" class="mt-5 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
              <article
                class="flex flex-col overflow-hidden rounded-3xl border border-line bg-white"
              >
                <a
                  href="eventDetails.html?id=bogor-morning-run"
                  class="relative block h-[165px] bg-gradient-to-br from-brand-tint to-brand/20"
                  ><span
                    class="absolute left-3 top-3 flex w-[54px] flex-col items-center rounded-2xl bg-white py-1.5 shadow-sm"
                    ><span
                      class="text-[10px] font-bold leading-4 tracking-[0.1em] text-brand"
                      >NOV</span
                    ><span
                      class="font-display text-2xl font-extrabold leading-6"
                      >14</span
                    ><span class="mt-0.5 text-[10px] leading-4 text-muted"
                      >SAT</span
                    ></span
                  ><span
                    class="absolute right-3 top-3 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold"
                    >Upcoming</span
                  ></a
                >
                <div class="flex flex-1 flex-col p-5">
                  <p class="flex items-center gap-1.5 text-xs text-ink/60">
                    Kebun Raya Bogor, Bogor &middot; 05:30
                  </p>
                  <h3
                    class="mt-2 font-display text-lg font-bold leading-7 tracking-[-0.02em]"
                  >
                    Bogor Morning Run
                  </h3>
                  <p
                    class="mt-1.5 line-clamp-2 text-sm leading-[23px] text-muted"
                  >
                    Start your weekend with a refreshing run through the
                    botanical gardens.
                  </p>
                  <div
                    class="mt-auto flex items-center justify-between gap-2 pt-6"
                  >
                    <span
                      class="inline-flex items-center gap-1.5 rounded-full bg-brand-tint px-2.5 py-1 text-xs font-semibold text-brand-dark"
                      >14 Nov 2026</span
                    ><a
                      href="eventDetails.html?id=bogor-morning-run"
                      class="inline-flex h-10 items-center gap-2 rounded-full bg-ink px-5 text-sm font-semibold text-white transition hover:bg-black"
                      >View Details</a
                    >
                  </div>
                </div>
              </article>
            </div>
          </section>
          <section id="past-sec" class="mt-14">
            <h2
              class="flex items-center gap-3 font-display text-2xl font-bold tracking-[-0.02em]"
            >
              Past events
              <span id="past-n" class="text-sm font-semibold text-ink/60"
                >1</span
              >
            </h2>
            <div
              id="past"
              class="mt-5 grid gap-6 md:grid-cols-2 xl:grid-cols-3"
            >
              <article
                class="flex flex-col overflow-hidden rounded-3xl border border-line bg-white/70"
              >
                <a
                  href="eventDetails.html?id=jakarta-city-run"
                  class="relative block h-[165px] bg-gradient-to-br from-brand-tint to-brand/20"
                  ><span
                    class="absolute left-3 top-3 flex w-[54px] flex-col items-center rounded-2xl bg-white py-1.5 shadow-sm"
                    ><span
                      class="text-[10px] font-bold leading-4 tracking-[0.1em] text-brand"
                      >AUG</span
                    ><span
                      class="font-display text-2xl font-extrabold leading-6"
                      >10</span
                    ><span class="mt-0.5 text-[10px] leading-4 text-muted"
                      >SUN</span
                    ></span
                  ><span
                    class="absolute right-3 top-3 rounded-full bg-ink/80 px-2.5 py-1 text-xs font-semibold text-white"
                    >Past event</span
                  ></a
                >
                <div class="flex flex-1 flex-col p-5">
                  <p class="flex items-center gap-1.5 text-xs text-ink/60">
                    Gelora Bung Karno, Jakarta &middot; 06:00
                  </p>
                  <h3
                    class="mt-2 font-display text-lg font-bold leading-7 tracking-[-0.02em]"
                  >
                    Jakarta City Run
                  </h3>
                  <p
                    class="mt-1.5 line-clamp-2 text-sm leading-[23px] text-muted"
                  >
                    A community run through the heart of Jakarta.
                  </p>
                  <div
                    class="mt-auto flex items-center justify-between gap-2 pt-6"
                  >
                    <span
                      class="rounded-full bg-paper px-2.5 py-1 text-xs font-semibold text-ink/60"
                      >Past event</span
                    ><a
                      href="eventDetails.html?id=jakarta-city-run"
                      class="inline-flex h-10 items-center gap-2 rounded-full border border-line bg-white px-5 text-sm font-semibold text-ink transition hover:border-ink/30"
                      >View Details</a
                    >
                  </div>
                </div>
              </article>
            </div>
          </section>
        </div>
@endsection