@extends('layouts.landing')

@section('body')
      <!-- ============ HERO ============ -->
    <section>
        <div
          class="mx-auto grid max-w-[1280px] items-center gap-12 px-8 pb-24 pt-14 lg:grid-cols-[1.05fr_1fr] lg:pb-28"
        >
          <!-- left -->
          <div>
            <div
              class="inline-flex items-center gap-1 rounded-full bg-brand-tint py-1.5 pl-1.5 pr-3"
            >
              <span
                class="rounded-full bg-brand px-2 py-0.5 text-[10px] font-semibold text-white"
                >NEW</span
              >
              <span class="text-xs font-semibold text-brand-dark"
                >Register for events right inside Runnity</span
              >
            </div>

            <h1
              class="mt-7 font-display text-[56px] font-extrabold leading-[0.95] tracking-[-0.04em] sm:text-7xl lg:text-[84px]"
            >
              Find Your Running Community<span class="text-brand">.</span>
            </h1>

            <p class="mt-6 max-w-[512px] text-lg leading-[1.625] text-ink/65">
              Discover running communities, join exciting events, and build your
              running consistency with Runnity.
            </p>

            <div class="mt-9 flex flex-wrap gap-3">
              <a href="{{ route('register') }}" class="btn btn-lg btn-primary"
                >Get Started <svg class="size-4"><use href="#i-arrow" /></svg
              ></a>
              <a href="#communities" class="btn btn-lg btn-dark"
                >Explore Communities</a
              >
              <a href="#events" class="btn btn-lg btn-outline"
                >Explore Events</a
              >
            </div>

            <div class="mt-10 flex items-center gap-4">
              <div class="flex">
                <span
                  class="-mr-2.5 grid size-10 place-items-center rounded-full border-[1.6px] border-paper bg-brand font-display text-xs font-bold text-white"
                  >PA</span
                >
                <span
                  class="-mr-2.5 grid size-10 place-items-center rounded-full border-[1.6px] border-paper bg-ink font-display text-xs font-bold text-white"
                  >DS</span
                >
                <span
                  class="-mr-2.5 grid size-10 place-items-center rounded-full border-[1.6px] border-paper bg-brand-soft font-display text-xs font-bold text-white"
                  >AL</span
                >
                <span
                  class="grid size-10 place-items-center rounded-full border-[1.6px] border-paper bg-ink-soft font-display text-xs font-bold text-white"
                  >BW</span
                >
              </div>
              <div>
                <div class="flex items-center gap-2">
                  <span
                    class="inline-flex items-center gap-0.5 align-middle"
                    role="img"
                    aria-label="4.5 out of 5 stars"
                    ><span class="relative inline-block size-3.5"
                      ><svg
                        class="absolute inset-0 size-3.5 text-[#e3e1dc]"
                        aria-hidden="true"
                      >
                        <use href="#i-star" /></svg
                      ><span
                        class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                        ><svg class="size-3.5" aria-hidden="true">
                          <use href="#i-star" /></svg></span></span
                    ><span class="relative inline-block size-3.5"
                      ><svg
                        class="absolute inset-0 size-3.5 text-[#e3e1dc]"
                        aria-hidden="true"
                      >
                        <use href="#i-star" /></svg
                      ><span
                        class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                        ><svg class="size-3.5" aria-hidden="true">
                          <use href="#i-star" /></svg></span></span
                    ><span class="relative inline-block size-3.5"
                      ><svg
                        class="absolute inset-0 size-3.5 text-[#e3e1dc]"
                        aria-hidden="true"
                      >
                        <use href="#i-star" /></svg
                      ><span
                        class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                        ><svg class="size-3.5" aria-hidden="true">
                          <use href="#i-star" /></svg></span></span
                    ><span class="relative inline-block size-3.5"
                      ><svg
                        class="absolute inset-0 size-3.5 text-[#e3e1dc]"
                        aria-hidden="true"
                      >
                        <use href="#i-star" /></svg
                      ><span
                        class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                        ><svg class="size-3.5" aria-hidden="true">
                          <use href="#i-star" /></svg></span></span
                    ><span class="relative inline-block size-3.5"
                      ><svg
                        class="absolute inset-0 size-3.5 text-[#e3e1dc]"
                        aria-hidden="true"
                      >
                        <use href="#i-star" /></svg
                      ><span
                        class="absolute inset-y-0 left-0 overflow-hidden text-brand w-1/2"
                        ><svg class="size-3.5" aria-hidden="true">
                          <use href="#i-star" /></svg></span></span
                  ></span>
                  <span class="text-sm font-bold">4.5</span>
                </div>
                <p class="text-sm text-muted">Rated by 12 runners</p>
              </div>
            </div>
          </div>

          <!-- right -->
          <div class="relative mx-auto w-full max-w-[570px] lg:mx-0">
            <div
              class="relative h-[520px] overflow-hidden rounded-[36px] bg-gradient-to-b from-[#0a6fd8] to-[#0b2a4a] sm:h-[620px] lg:h-[712px]"
            >
              <div
                class="absolute inset-0 bg-gradient-to-t from-ink/70 via-transparent via-50% to-transparent"
              ></div>
              <div class="absolute inset-x-6 bottom-6">
                <p
                  class="text-xs font-semibold uppercase tracking-[0.1em] text-white/70"
                >
                  Running together in
                </p>
                <p
                  class="mt-1 font-display text-xl font-bold leading-7 text-white"
                >
                  Bandung · Bekasi · Bogor · Jakarta · Surabaya · Yogyakarta
                </p>
              </div>
            </div>

            <!-- next event card -->
            <a
              href="{{ route('login') }}"
              class="absolute -top-4 left-4 w-64 rounded-3xl border border-line bg-white p-4 shadow-[0_24px_25px_-12px_rgba(0,0,0,0.35)] lg:-left-8"
            >
              <div class="flex items-center justify-between">
                <span
                  class="text-xs font-bold uppercase tracking-[0.05em] text-brand"
                  >Next event</span
                >
                <svg class="size-4 text-ink/60"><use href="#i-ticket" /></svg>
              </div>
              <p class="mt-1 font-display text-base font-bold">
                Bogor Morning Run
              </p>
              <div class="mt-3 grid grid-cols-4 gap-1.5">
                <div class="countdown-cell bg-paper">
                  <span class="font-display text-lg font-extrabold leading-7"
                    >09</span
                  ><span
                    class="text-[10px] font-semibold uppercase tracking-[0.05em] text-muted"
                    >Days</span
                  >
                </div>
                <div class="countdown-cell bg-paper">
                  <span class="font-display text-lg font-extrabold leading-7"
                    >21</span
                  ><span
                    class="text-[10px] font-semibold uppercase tracking-[0.05em] text-muted"
                    >Hours</span
                  >
                </div>
                <div class="countdown-cell bg-paper">
                  <span class="font-display text-lg font-extrabold leading-7"
                    >08</span
                  ><span
                    class="text-[10px] font-semibold uppercase tracking-[0.05em] text-muted"
                    >Min</span
                  >
                </div>
                <div class="countdown-cell bg-paper">
                  <span class="font-display text-lg font-extrabold leading-7"
                    >34</span
                  ><span
                    class="text-[10px] font-semibold uppercase tracking-[0.05em] text-muted"
                    >Sec</span
                  >
                </div>
              </div>
            </a>

            <!-- streak chip -->
            <div
              class="absolute -right-3 bottom-28 flex items-center gap-3 rounded-2xl bg-ink py-3 pl-3 pr-5 shadow-[0_20px_12px_-8px_rgba(0,0,0,0.25)] lg:-right-6"
            >
              <span
                class="grid size-10 place-items-center rounded-xl bg-brand text-white"
                ><svg class="size-5"><use href="#i-flame" /></svg
              ></span>
              <div>
                <p
                  class="font-display text-lg font-extrabold leading-[18px] text-white"
                >
                  5-day
                </p>
                <p class="mt-0.5 text-xs text-white/60">training streak</p>
              </div>
            </div>
          </div>
        </div>

        <!-- stats -->
        <div class="mx-auto max-w-[1280px] px-8">
          <div
            class="grid grid-cols-2 gap-px overflow-hidden rounded-3xl border border-line bg-line lg:grid-cols-4"
          >
            <div class="bg-white p-6">
              <p class="font-display text-[30px] font-extrabold leading-9">7</p>
              <p class="mt-1 text-sm text-muted">Running communities</p>
            </div>
            <div class="bg-white p-6">
              <p class="font-display text-[30px] font-extrabold leading-9">6</p>
              <p class="mt-1 text-sm text-muted">Indonesian cities</p>
            </div>
            <div class="bg-white p-6">
              <p class="font-display text-[30px] font-extrabold leading-9">5</p>
              <p class="mt-1 text-sm text-muted">Upcoming events</p>
            </div>
            <div class="bg-white p-6">
              <p class="font-display text-[30px] font-extrabold leading-9">
                4.5
              </p>
              <p class="mt-1 text-sm text-muted">Average website rating</p>
            </div>
          </div>
        </div>
    </section>

      <!-- ============ FEATURED COMMUNITIES ============ -->
    <section id="communities" class="mx-auto max-w-[1280px] px-8 py-24">
        <div class="flex flex-wrap items-end justify-between gap-4">
          <div class="max-w-[576px]">
            <p class="eyebrow">Featured communities</p>
            <h2 class="h2 mt-3">Run with people who get it.</h2>
            <p class="mt-3 text-base leading-6 text-muted">
              From sunrise heritage runs in Yogyakarta to hill repeats in
              Bandung — there's a crew for every pace.
            </p>
          </div>
          <a href="{{ route('communities') }}" class="section-link"
            >View all communities
            <svg class="size-4"><use href="#i-arrow" /></svg
          ></a>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          <!-- card -->
          <article
            class="group flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl"
          >
            <div
              class="relative h-[242px] bg-gradient-to-br from-stone-300 to-stone-500"
            >
              <span
                class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold backdrop-blur"
                ><svg class="size-3"><use href="#i-pin" /></svg>Jakarta</span
              >
            </div>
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
                  >View Details
                  <svg class="size-3.5"><use href="#i-arrow" /></svg
                ></a>
              </div>
            </div>
          </article>

          <article
            class="group flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl"
          >
            <div
              class="relative h-[242px] bg-gradient-to-br from-emerald-900 to-neutral-900"
            >
              <span
                class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold backdrop-blur"
                ><svg class="size-3"><use href="#i-pin" /></svg>Bogor</span
              >
            </div>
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
                  >View Details
                  <svg class="size-3.5"><use href="#i-arrow" /></svg
                ></a>
              </div>
            </div>
          </article>

          <article
            class="group flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl md:col-span-2 lg:col-span-1"
          >
            <div
              class="relative h-[242px] bg-gradient-to-br from-amber-400 to-stone-700"
            >
              <span
                class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold backdrop-blur"
                ><svg class="size-3"><use href="#i-pin" /></svg>Bekasi</span
              >
            </div>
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
              <p class="mt-2 text-sm leading-[22.75px] text-muted">
                A no-pressure social running group for commuters who want to
                start running together.
              </p>
              <div class="mt-auto flex items-center justify-between pt-5">
                <span
                  class="inline-flex items-center gap-1.5 text-xs font-medium text-ink/60"
                  ><svg class="size-3.5"><use href="#i-users" /></svg>520
                  members</span
                >
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline"
                  >View Details
                  <svg class="size-3.5"><use href="#i-arrow" /></svg
                ></a>
              </div>
            </div>
          </article>
        </div>
    </section>

      <!-- ============ UPCOMING EVENTS ============ -->
    <section id="events" class="bg-white">
        <div class="mx-auto max-w-[1280px] px-8 py-24">
          <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
              <p class="eyebrow">Upcoming events</p>
              <h2 class="h2 mt-3">Your next start line.</h2>
            </div>
            <a href="{{ route('events') }}" class="section-link"
              >View all events <svg class="size-4"><use href="#i-arrow" /></svg
            ></a>
          </div>

          <div class="mt-10 grid gap-6 lg:grid-cols-[1.15fr_1fr]">
            <!-- featured -->
            <a
              href="{{ route('login') }}"
              class="relative flex min-h-[420px] flex-col justify-end overflow-hidden rounded-[32px] bg-gradient-to-br from-stone-500 to-ink p-7"
            >
              <div
                class="absolute inset-0 bg-gradient-to-t from-ink via-ink/40 via-50% to-transparent"
              ></div>
              <div class="relative">
                <span
                  class="mb-4 inline-flex rounded-full bg-brand-tint px-2.5 py-1 text-xs font-semibold text-brand-dark"
                  >Featured</span
                >
                <h3
                  class="font-display text-[30px] font-extrabold leading-9 tracking-[-0.02em] text-white"
                >
                  Bogor Morning Run
                </h3>
                <p class="mt-2 flex items-center gap-1.5 text-sm text-white/75">
                  <svg class="size-4"><use href="#i-pin" /></svg>Jl. Ir. H.
                  Juanda No.13, Bogor · Saturday, 14 November 2026
                </p>
                <div
                  class="mt-6 grid max-w-[384px] grid-cols-4 gap-1.5 text-center"
                >
                  <div class="countdown-cell bg-white/[0.12] backdrop-blur">
                    <span
                      class="font-display text-lg font-extrabold leading-7 text-white"
                      >09</span
                    ><span
                      class="text-[10px] font-semibold uppercase tracking-[0.05em] text-white/70"
                      >Days</span
                    >
                  </div>
                  <div class="countdown-cell bg-white/[0.12] backdrop-blur">
                    <span
                      class="font-display text-lg font-extrabold leading-7 text-white"
                      >21</span
                    ><span
                      class="text-[10px] font-semibold uppercase tracking-[0.05em] text-white/70"
                      >Hours</span
                    >
                  </div>
                  <div class="countdown-cell bg-white/[0.12] backdrop-blur">
                    <span
                      class="font-display text-lg font-extrabold leading-7 text-white"
                      >08</span
                    ><span
                      class="text-[10px] font-semibold uppercase tracking-[0.05em] text-white/70"
                      >Min</span
                    >
                  </div>
                  <div class="countdown-cell bg-white/[0.12] backdrop-blur">
                    <span
                      class="font-display text-lg font-extrabold leading-7 text-white"
                      >34</span
                    ><span
                      class="text-[10px] font-semibold uppercase tracking-[0.05em] text-white/70"
                      >Sec</span
                    >
                  </div>
                </div>
              </div>
            </a>

            <!-- list -->
            <div class="flex flex-col gap-3">
              <div
                class="flex items-center gap-4 rounded-3xl border border-line bg-paper py-3 pl-3 pr-4"
              >
                <div
                  class="flex w-14 shrink-0 flex-col items-center rounded-2xl bg-white py-2"
                >
                  <span
                    class="text-[10px] font-bold uppercase leading-[15px] tracking-[0.1em] text-brand"
                    >Nov</span
                  ><span class="font-display text-2xl font-extrabold leading-6"
                    >21</span
                  ><span
                    class="mt-0.5 text-[10px] font-medium leading-[15px] text-muted"
                    >Sat</span
                  >
                </div>
                <div class="min-w-0 flex-1">
                  <p
                    class="truncate font-display text-base font-bold leading-6"
                  >
                    Bekasi Fun Run
                  </p>
                  <p class="text-sm leading-5 text-muted">Bekasi · 06:00</p>
                  <span
                    class="mt-1.5 inline-flex items-center gap-1 rounded-full bg-brand-tint px-2.5 py-1 text-xs font-semibold text-brand-dark"
                    ><span class="size-1.5 rounded-full bg-brand"></span>16d 21h
                    left</span
                  >
                </div>
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline"
                  >View Event</a
                >
              </div>

              <div
                class="flex items-center gap-4 rounded-3xl border border-line bg-paper py-3 pl-3 pr-4"
              >
                <div
                  class="flex w-14 shrink-0 flex-col items-center rounded-2xl bg-white py-2"
                >
                  <span
                    class="text-[10px] font-bold uppercase leading-[15px] tracking-[0.1em] text-brand"
                    >Nov</span
                  ><span class="font-display text-2xl font-extrabold leading-6"
                    >28</span
                  ><span
                    class="mt-0.5 text-[10px] font-medium leading-[15px] text-muted"
                    >Sat</span
                  >
                </div>
                <div class="min-w-0 flex-1">
                  <p
                    class="truncate font-display text-base font-bold leading-6"
                  >
                    Jakarta City Run
                  </p>
                  <p class="text-sm leading-5 text-muted">Jakarta · 05:00</p>
                  <span
                    class="mt-1.5 inline-flex items-center gap-1 rounded-full bg-brand-tint px-2.5 py-1 text-xs font-semibold text-brand-dark"
                    ><span class="size-1.5 rounded-full bg-brand"></span>23d 20h
                    left</span
                  >
                </div>
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline"
                  >View Event</a
                >
              </div>

              <div
                class="flex items-center gap-4 rounded-3xl border border-line bg-paper py-3 pl-3 pr-4"
              >
                <div
                  class="flex w-14 shrink-0 flex-col items-center rounded-2xl bg-white py-2"
                >
                  <span
                    class="text-[10px] font-bold uppercase leading-[15px] tracking-[0.1em] text-brand"
                    >Dec</span
                  ><span class="font-display text-2xl font-extrabold leading-6"
                    >12</span
                  ><span
                    class="mt-0.5 text-[10px] font-medium leading-[15px] text-muted"
                    >Sat</span
                  >
                </div>
                <div class="min-w-0 flex-1">
                  <p
                    class="truncate font-display text-base font-bold leading-6"
                  >
                    Bandung Night Run
                  </p>
                  <p class="text-sm leading-5 text-muted">Bandung · 19:00</p>
                  <span
                    class="mt-1.5 inline-flex items-center gap-1 rounded-full bg-brand-tint px-2.5 py-1 text-xs font-semibold text-brand-dark"
                    ><span class="size-1.5 rounded-full bg-brand"></span>38d 10h
                    left</span
                  >
                </div>
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline"
                  >View Event</a
                >
              </div>

              <div
                class="flex items-center gap-4 rounded-3xl border border-line bg-paper py-3 pl-3 pr-4"
              >
                <div
                  class="flex w-14 shrink-0 flex-col items-center rounded-2xl bg-white py-2"
                >
                  <span
                    class="text-[10px] font-bold uppercase leading-[15px] tracking-[0.1em] text-brand"
                    >Jan</span
                  ><span class="font-display text-2xl font-extrabold leading-6"
                    >3</span
                  ><span
                    class="mt-0.5 text-[10px] font-medium leading-[15px] text-muted"
                    >Sun</span
                  >
                </div>
                <div class="min-w-0 flex-1">
                  <p
                    class="truncate font-display text-base font-bold leading-6"
                  >
                    Yogyakarta Running Festival
                  </p>
                  <p class="text-sm leading-5 text-muted">Yogyakarta · 05:00</p>
                  <span
                    class="mt-1.5 inline-flex items-center gap-1 rounded-full bg-brand-tint px-2.5 py-1 text-xs font-semibold text-brand-dark"
                    ><span class="size-1.5 rounded-full bg-brand"></span>59d 20h
                    left</span
                  >
                </div>
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline"
                  >View Event</a
                >
              </div>
            </div>
          </div>
        </div>
    </section>

      <!-- ============ ABOUT ============ -->
    <section class="mx-auto grid max-w-[1280px] items-center gap-12 px-8 py-24 lg:grid-cols-2">
        <div class="relative">
          <div
            class="relative h-[360px] overflow-hidden rounded-[32px] bg-gradient-to-br from-sky-300 to-stone-500 sm:h-[467px]"
          ></div>
          <div
            class="absolute -bottom-6 left-10 rounded-2xl bg-brand p-5 shadow-[0_20px_12px_-8px_rgba(0,0,0,0.25)]"
          >
            <p
              class="font-display text-[30px] font-extrabold leading-9 text-white"
            >
              5,000+
            </p>
            <p class="text-sm text-white/85">runners in our communities</p>
          </div>
        </div>

        <div>
          <p class="eyebrow">About Runnity</p>
          <h2 class="h2 mt-3">Built for every kind of runner.</h2>
          <p class="mt-4 text-base leading-[26px] text-ink/65">
            Runnity started with a simple question: why is it so hard to find
            people to run with? We bring Indonesia's running clubs, events and
            your own training plan into one place — so you spend less time
            searching and more time running.
          </p>

          <ol class="mt-8 space-y-4">
            <li class="flex gap-4">
              <span
                class="grid size-9 shrink-0 place-items-center rounded-full bg-ink font-display text-sm font-bold text-white"
                >1</span
              >
              <div>
                <p class="font-display text-base font-bold leading-6">
                  Beginner runners
                </p>
                <p class="text-sm leading-5 text-muted">
                  Find beginner-friendly groups and plan your first 3K with
                  confidence.
                </p>
              </div>
            </li>
            <li class="flex gap-4">
              <span
                class="grid size-9 shrink-0 place-items-center rounded-full bg-ink font-display text-sm font-bold text-white"
                >2</span
              >
              <div>
                <p class="font-display text-base font-bold leading-6">
                  Casual runners
                </p>
                <p class="text-sm leading-5 text-muted">
                  Join social runs and fun events that fit around work and
                  family.
                </p>
              </div>
            </li>
            <li class="flex gap-4">
              <span
                class="grid size-9 shrink-0 place-items-center rounded-full bg-ink font-display text-sm font-bold text-white"
                >3</span
              >
              <div>
                <p class="font-display text-base font-bold leading-6">
                  Experienced runners
                </p>
                <p class="text-sm leading-5 text-muted">
                  Track consistency, chase streaks and sign up for your next
                  race.
                </p>
              </div>
            </li>
          </ol>
        </div>
    </section>

      <!-- ============ WHY RUNNITY ============ -->
    <section class="bg-ink">
        <div class="mx-auto max-w-[1280px] px-8 py-24">
          <div class="max-w-[576px]">
            <p class="eyebrow">Why Runnity</p>
            <h2 class="h2 mt-3 text-white">
              Everything you need to keep showing up.
            </h2>
          </div>

          <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6">
              <span
                class="grid size-12 place-items-center rounded-2xl bg-brand text-white"
                ><svg class="size-5"><use href="#i-compass" /></svg
              ></span>
              <h3
                class="mt-6 font-display text-lg font-bold leading-7 tracking-[-0.02em] text-white"
              >
                Discover by city
              </h3>
              <p class="mt-2 text-sm leading-[22.75px] text-white/60">
                Search and filter communities across Indonesian cities in
                seconds.
              </p>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6">
              <span
                class="grid size-12 place-items-center rounded-2xl bg-brand text-white"
                ><svg class="size-5"><use href="#i-ticket" /></svg
              ></span>
              <h3
                class="mt-6 font-display text-lg font-bold leading-7 tracking-[-0.02em] text-white"
              >
                Register in-app
              </h3>
              <p class="mt-2 text-sm leading-[22.75px] text-white/60">
                Sign up for events directly in Runnity — no hopping between
                websites.
              </p>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6">
              <span
                class="grid size-12 place-items-center rounded-2xl bg-brand text-white"
                ><svg class="size-5"><use href="#i-calendar" /></svg
              ></span>
              <h3
                class="mt-6 font-display text-lg font-bold leading-7 tracking-[-0.02em] text-white"
              >
                Plan your training
              </h3>
              <p class="mt-2 text-sm leading-[22.75px] text-white/60">
                Create, edit and complete training sessions in a simple
                schedule.
              </p>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6">
              <span
                class="grid size-12 place-items-center rounded-2xl bg-brand text-white"
                ><svg class="size-5"><use href="#i-flame" /></svg
              ></span>
              <h3
                class="mt-6 font-display text-lg font-bold leading-7 tracking-[-0.02em] text-white"
              >
                Build your streak
              </h3>
              <p class="mt-2 text-sm leading-[22.75px] text-white/60">
                Mark sessions complete and watch your running streak grow.
              </p>
            </div>
          </div>
        </div>
    </section>

      <!-- ============ TESTIMONIALS ============ -->
    <section class="mx-auto max-w-[1280px] px-8 py-24">
        <p class="eyebrow">What runners say</p>
        <h2 class="h2 mt-3">Loved by our community.</h2>

        <div class="mt-10 grid gap-6 lg:grid-cols-[360px_1fr]">
          <!-- rating summary -->
          <div class="rounded-[32px] border border-line bg-white p-7">
            <p class="font-display text-[60px] font-extrabold leading-[60px]">
              4.5
            </p>
            <div class="mt-2">
              <span
                class="inline-flex items-center gap-0.5 align-middle"
                role="img"
                aria-label="4.5 out of 5 stars"
                ><span class="relative inline-block size-6"
                  ><svg
                    class="absolute inset-0 size-6 text-[#e3e1dc]"
                    aria-hidden="true"
                  >
                    <use href="#i-star" /></svg
                  ><span
                    class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                    ><svg class="size-6" aria-hidden="true">
                      <use href="#i-star" /></svg></span></span
                ><span class="relative inline-block size-6"
                  ><svg
                    class="absolute inset-0 size-6 text-[#e3e1dc]"
                    aria-hidden="true"
                  >
                    <use href="#i-star" /></svg
                  ><span
                    class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                    ><svg class="size-6" aria-hidden="true">
                      <use href="#i-star" /></svg></span></span
                ><span class="relative inline-block size-6"
                  ><svg
                    class="absolute inset-0 size-6 text-[#e3e1dc]"
                    aria-hidden="true"
                  >
                    <use href="#i-star" /></svg
                  ><span
                    class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                    ><svg class="size-6" aria-hidden="true">
                      <use href="#i-star" /></svg></span></span
                ><span class="relative inline-block size-6"
                  ><svg
                    class="absolute inset-0 size-6 text-[#e3e1dc]"
                    aria-hidden="true"
                  >
                    <use href="#i-star" /></svg
                  ><span
                    class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                    ><svg class="size-6" aria-hidden="true">
                      <use href="#i-star" /></svg></span></span
                ><span class="relative inline-block size-6"
                  ><svg
                    class="absolute inset-0 size-6 text-[#e3e1dc]"
                    aria-hidden="true"
                  >
                    <use href="#i-star" /></svg
                  ><span
                    class="absolute inset-y-0 left-0 overflow-hidden text-brand w-1/2"
                    ><svg class="size-6" aria-hidden="true">
                      <use href="#i-star" /></svg></span></span
              ></span>
            </div>
            <p class="mt-2 text-sm text-muted">Based on 12 ratings</p>

            <div class="mt-6 space-y-2" id="rating-bars">
              <div class="flex items-center gap-3">
                <span
                  class="flex w-6 items-center gap-0.5 text-sm font-semibold"
                  >5<svg class="size-3 text-brand"><use href="#i-star" /></svg
                ></span>
                <div class="h-2 flex-1 overflow-hidden rounded-full bg-paper">
                  <div class="h-full rounded-full bg-brand w-7/12"></div>
                </div>
                <span class="w-6 text-right text-sm text-muted">7</span>
              </div>
              <div class="flex items-center gap-3">
                <span
                  class="flex w-6 items-center gap-0.5 text-sm font-semibold"
                  >4<svg class="size-3 text-brand"><use href="#i-star" /></svg
                ></span>
                <div class="h-2 flex-1 overflow-hidden rounded-full bg-paper">
                  <div class="h-full rounded-full bg-brand w-1/3"></div>
                </div>
                <span class="w-6 text-right text-sm text-muted">4</span>
              </div>
              <div class="flex items-center gap-3">
                <span
                  class="flex w-6 items-center gap-0.5 text-sm font-semibold"
                  >3<svg class="size-3 text-brand"><use href="#i-star" /></svg
                ></span>
                <div class="h-2 flex-1 overflow-hidden rounded-full bg-paper">
                  <div class="h-full rounded-full bg-brand w-1/12"></div>
                </div>
                <span class="w-6 text-right text-sm text-muted">1</span>
              </div>
              <div class="flex items-center gap-3">
                <span
                  class="flex w-6 items-center gap-0.5 text-sm font-semibold"
                  >2<svg class="size-3 text-brand"><use href="#i-star" /></svg
                ></span>
                <div class="h-2 flex-1 overflow-hidden rounded-full bg-paper">
                  <div class="h-full rounded-full bg-brand w-0"></div>
                </div>
                <span class="w-6 text-right text-sm text-muted">0</span>
              </div>
              <div class="flex items-center gap-3">
                <span
                  class="flex w-6 items-center gap-0.5 text-sm font-semibold"
                  >1<svg class="size-3 text-brand"><use href="#i-star" /></svg
                ></span>
                <div class="h-2 flex-1 overflow-hidden rounded-full bg-paper">
                  <div class="h-full rounded-full bg-brand w-0"></div>
                </div>
                <span class="w-6 text-right text-sm text-muted">0</span>
              </div>
            </div>

            <a
              href="{{ route('login') }}"
              class="btn btn-primary mt-7 h-11 w-full px-5 text-sm"
              ><svg class="size-4"><use href="#i-star" /></svg>Rate Runnity</a
            >
            <p class="mt-3 text-center text-xs text-muted">
              You'll be asked to log in first.
            </p>
          </div>

          <!-- quotes -->
          <div class="grid gap-4 md:grid-cols-3">
            <figure
              class="flex flex-col rounded-[32px] border border-line bg-white p-6"
            >
              <svg class="size-6 text-brand"><use href="#i-quote" /></svg>
              <blockquote
                class="mt-4 flex-1 text-base leading-[26px] text-ink/80"
              >
                Found my running group in Bogor within a day. The event
                registration is super smooth!
              </blockquote>
              <figcaption
                class="mt-6 flex items-center justify-between border-t border-line pt-4"
              >
                <span class="text-sm font-bold">Putri Anggraini</span
                ><span
                  class="inline-flex items-center gap-0.5 align-middle"
                  role="img"
                  aria-label="5.0 out of 5 stars"
                  ><span class="relative inline-block size-3.5"
                    ><svg
                      class="absolute inset-0 size-3.5 text-[#e3e1dc]"
                      aria-hidden="true"
                    >
                      <use href="#i-star" /></svg
                    ><span
                      class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                      ><svg class="size-3.5" aria-hidden="true">
                        <use href="#i-star" /></svg></span></span
                  ><span class="relative inline-block size-3.5"
                    ><svg
                      class="absolute inset-0 size-3.5 text-[#e3e1dc]"
                      aria-hidden="true"
                    >
                      <use href="#i-star" /></svg
                    ><span
                      class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                      ><svg class="size-3.5" aria-hidden="true">
                        <use href="#i-star" /></svg></span></span
                  ><span class="relative inline-block size-3.5"
                    ><svg
                      class="absolute inset-0 size-3.5 text-[#e3e1dc]"
                      aria-hidden="true"
                    >
                      <use href="#i-star" /></svg
                    ><span
                      class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                      ><svg class="size-3.5" aria-hidden="true">
                        <use href="#i-star" /></svg></span></span
                  ><span class="relative inline-block size-3.5"
                    ><svg
                      class="absolute inset-0 size-3.5 text-[#e3e1dc]"
                      aria-hidden="true"
                    >
                      <use href="#i-star" /></svg
                    ><span
                      class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                      ><svg class="size-3.5" aria-hidden="true">
                        <use href="#i-star" /></svg></span></span
                  ><span class="relative inline-block size-3.5"
                    ><svg
                      class="absolute inset-0 size-3.5 text-[#e3e1dc]"
                      aria-hidden="true"
                    >
                      <use href="#i-star" /></svg
                    ><span
                      class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                      ><svg class="size-3.5" aria-hidden="true">
                        <use href="#i-star" /></svg></span></span
                ></span>
              </figcaption>
            </figure>
            <figure
              class="flex flex-col rounded-[32px] border border-line bg-white p-6"
            >
              <svg class="size-6 text-brand"><use href="#i-quote" /></svg>
              <blockquote
                class="mt-4 flex-1 text-base leading-[26px] text-ink/80"
              >
                The streak feature keeps me honest. Five weeks in and still
                going.
              </blockquote>
              <figcaption
                class="mt-6 flex items-center justify-between border-t border-line pt-4"
              >
                <span class="text-sm font-bold">Dimas Saputra</span
                ><span
                  class="inline-flex items-center gap-0.5 align-middle"
                  role="img"
                  aria-label="5.0 out of 5 stars"
                  ><span class="relative inline-block size-3.5"
                    ><svg
                      class="absolute inset-0 size-3.5 text-[#e3e1dc]"
                      aria-hidden="true"
                    >
                      <use href="#i-star" /></svg
                    ><span
                      class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                      ><svg class="size-3.5" aria-hidden="true">
                        <use href="#i-star" /></svg></span></span
                  ><span class="relative inline-block size-3.5"
                    ><svg
                      class="absolute inset-0 size-3.5 text-[#e3e1dc]"
                      aria-hidden="true"
                    >
                      <use href="#i-star" /></svg
                    ><span
                      class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                      ><svg class="size-3.5" aria-hidden="true">
                        <use href="#i-star" /></svg></span></span
                  ><span class="relative inline-block size-3.5"
                    ><svg
                      class="absolute inset-0 size-3.5 text-[#e3e1dc]"
                      aria-hidden="true"
                    >
                      <use href="#i-star" /></svg
                    ><span
                      class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                      ><svg class="size-3.5" aria-hidden="true">
                        <use href="#i-star" /></svg></span></span
                  ><span class="relative inline-block size-3.5"
                    ><svg
                      class="absolute inset-0 size-3.5 text-[#e3e1dc]"
                      aria-hidden="true"
                    >
                      <use href="#i-star" /></svg
                    ><span
                      class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                      ><svg class="size-3.5" aria-hidden="true">
                        <use href="#i-star" /></svg></span></span
                  ><span class="relative inline-block size-3.5"
                    ><svg
                      class="absolute inset-0 size-3.5 text-[#e3e1dc]"
                      aria-hidden="true"
                    >
                      <use href="#i-star" /></svg
                    ><span
                      class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                      ><svg class="size-3.5" aria-hidden="true">
                        <use href="#i-star" /></svg></span></span
                ></span>
              </figcaption>
            </figure>
            <figure
              class="flex flex-col rounded-[32px] border border-line bg-white p-6"
            >
              <svg class="size-6 text-brand"><use href="#i-quote" /></svg>
              <blockquote
                class="mt-4 flex-1 text-base leading-[26px] text-ink/80"
              >
                Clean and easy to use. Would love more communities in Bali.
              </blockquote>
              <figcaption
                class="mt-6 flex items-center justify-between border-t border-line pt-4"
              >
                <span class="text-sm font-bold">Ayu Lestari</span
                ><span
                  class="inline-flex items-center gap-0.5 align-middle"
                  role="img"
                  aria-label="4.0 out of 5 stars"
                  ><span class="relative inline-block size-3.5"
                    ><svg
                      class="absolute inset-0 size-3.5 text-[#e3e1dc]"
                      aria-hidden="true"
                    >
                      <use href="#i-star" /></svg
                    ><span
                      class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                      ><svg class="size-3.5" aria-hidden="true">
                        <use href="#i-star" /></svg></span></span
                  ><span class="relative inline-block size-3.5"
                    ><svg
                      class="absolute inset-0 size-3.5 text-[#e3e1dc]"
                      aria-hidden="true"
                    >
                      <use href="#i-star" /></svg
                    ><span
                      class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                      ><svg class="size-3.5" aria-hidden="true">
                        <use href="#i-star" /></svg></span></span
                  ><span class="relative inline-block size-3.5"
                    ><svg
                      class="absolute inset-0 size-3.5 text-[#e3e1dc]"
                      aria-hidden="true"
                    >
                      <use href="#i-star" /></svg
                    ><span
                      class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                      ><svg class="size-3.5" aria-hidden="true">
                        <use href="#i-star" /></svg></span></span
                  ><span class="relative inline-block size-3.5"
                    ><svg
                      class="absolute inset-0 size-3.5 text-[#e3e1dc]"
                      aria-hidden="true"
                    >
                      <use href="#i-star" /></svg
                    ><span
                      class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                      ><svg class="size-3.5" aria-hidden="true">
                        <use href="#i-star" /></svg></span></span
                  ><span class="relative inline-block size-3.5"
                    ><svg
                      class="absolute inset-0 size-3.5 text-[#e3e1dc]"
                      aria-hidden="true"
                    >
                      <use href="#i-star" /></svg
                    ><span
                      class="absolute inset-y-0 left-0 overflow-hidden text-brand w-0"
                      ><svg class="size-3.5" aria-hidden="true">
                        <use href="#i-star" /></svg></span></span
                ></span>
              </figcaption>
            </figure>
          </div>
        </div>
    </section>

      <!-- ============ CTA ============ -->
    <section class="mx-auto max-w-[1280px] px-8 pb-24">
        <div class="relative overflow-hidden rounded-[36px] bg-brand">
          <div
            class="relative flex flex-col items-start justify-between gap-8 px-8 py-14 md:flex-row md:items-center md:px-14"
          >
            <div class="max-w-[576px]">
              <h2
                class="font-display text-4xl font-extrabold leading-none tracking-[-0.02em] text-white md:text-5xl"
              >
                Ready for your next run?
              </h2>
              <p class="mt-3 text-base leading-6 text-white/85">
                Create a free account to register for events, plan your training
                and build your streak.
              </p>
            </div>
            <div class="flex flex-wrap gap-3">
              <a href="{{ route('register') }}" class="btn btn-lg btn-dark"
                >Get Started <svg class="size-4"><use href="#i-arrow" /></svg
              ></a>
              <a
                href="{{ route('login') }}"
                class="btn btn-lg bg-white text-ink hover:bg-paper"
                ><svg class="size-4"><use href="#i-users" /></svg>Login</a
              >
            </div>
          </div>
        </div>
    </section>
@endsection