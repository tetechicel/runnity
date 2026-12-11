@extends('layouts.app')

@section('content')

        <div class="mx-auto max-w-[928px]">
          <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
              <p id="today" class="text-sm text-muted">&nbsp;</p>
              @php
                  $jam = now()->hour;

                  $adaRaceHariIni = auth()->user()->eventRegistrations()
                      ->where('registration_status', 'approved')
                      ->whereHas('event', function ($query) {
                          $query->whereDate('event_date', today());
                      })
                      ->exists();
                  
                  
                  if ($adaRaceHariIni) {
                      $sapaan = "It's race day";
                      $motivation = "Ready to hop on the podium?";
                  } elseif ($jam < 12) {
                      $sapaan = "Good morning";
                      $motivation = "Feel the morning air and get ready for a run!";
                  } elseif ($jam < 15) {
                      $sapaan = "Good afternoon";
                      $motivation = "Beat some kilometers and you're done!";
                  } elseif ($jam < 20) {
                      $sapaan = "Good evening";
                      $motivation = "Wanna run under the golden sun?";
                  } else {
                      $sapaan = "Good night";
                      $motivation = "Get some rest and recharge your batteries, see you tomorrow!";
                  }
              @endphp
              <h1
                id="greet"
                class="mt-1.5 font-display text-4xl font-extrabold leading-tight tracking-[-0.03em] sm:text-[40px]"
              >
                {{ $sapaan }}, {{ auth()->user()->name }}!
              </h1>
              <p class="mt-2 text-muted">
                {{ $motivation }}
              </p>
            </div>
            <a href="{{ route('user.add.training') }}" class="btn-primary mt-2 h-12 px-6"
              ><svg class="size-4"><use href="#i-calendar-plus" /></svg> Add
              Training</a
            >
          </div>
          <div class="mt-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="rounded-[28px] bg-ink p-5 text-white">
              <div class="flex items-start justify-between gap-2">
                <p class="text-sm">Current streak</p>
                <span
                  class="grid size-9 place-items-center rounded-xl bg-brand text-white"
                  ><svg class="size-[18px]"><use href="#i-flame" /></svg></span>
              </div>
              <p
                class="mt-5 font-display text-[40px] font-extrabold leading-none tracking-[-0.03em]"
              >
                2<span class="ml-1.5 text-xl font-bold text-white/60"
                  >days</span
                >
              </p>
              <p class="mt-2 text-xs leading-4 text-white/70">
                Complete a session today to extend it
              </p>
            </div>
            <div class="rounded-[28px] border border-line bg-white p-5">
              <div class="flex items-start justify-between gap-2">
                <p class="text-sm text-ink/60">Completed sessions</p>
                <span
                  class="grid size-9 place-items-center rounded-xl bg-brand-tint text-brand"
                  ><svg class="size-[18px]"><use href="#i-circle-check" /></svg></span>
              </div>
              <p
                class="mt-5 font-display text-[40px] font-extrabold leading-none tracking-[-0.03em]"
              >
                2
              </p>
              <p class="mt-2 text-xs text-muted">8 km logged in total</p>
            </div>
            <div class="rounded-[28px] border border-line bg-white p-5">
              <div class="flex items-start justify-between gap-2">
                <p class="text-sm text-ink/60">Upcoming events</p>
                <span
                  class="grid size-9 place-items-center rounded-xl bg-brand-tint text-brand"
                  ><svg class="size-[18px]"><use href="#i-calendar" /></svg></span>
              </div>
              <p
                class="mt-5 font-display text-[40px] font-extrabold leading-none tracking-[-0.03em]"
              >
                1
              </p>
              <p class="mt-2 text-xs text-muted">
                Events you’re registered for
              </p>
            </div>
            <div class="rounded-[28px] border border-line bg-white p-5">
              <div class="flex items-start justify-between gap-2">
                <p class="text-sm text-ink/60">Event registrations</p>
                <span
                  class="grid size-9 place-items-center rounded-xl bg-brand-tint text-brand"
                  ><svg class="size-[18px]"><use href="#i-ticket" /></svg></span>
              </div>
              <p
                class="mt-5 font-display text-[40px] font-extrabold leading-none tracking-[-0.03em]"
              >
                1
              </p>
              <p class="mt-2 text-xs text-muted">All-time registrations</p>
            </div>
          </div>

          <div class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_376px]">
            <section
              class="relative flex flex-col overflow-hidden rounded-[32px] bg-ink p-7 text-white"
            >
              <div
                class="relative flex flex-wrap items-center justify-between gap-2"
              >
                <span
                  class="rounded-full bg-brand-tint px-3 py-1 text-xs font-bold text-brand-dark"
                  >Your next event</span
                ><span class="text-xs text-white/70"
                  >Bib code RNT-BMR-4821</span
                >
              </div>
              <h2
                class="relative mt-5 font-display text-[32px] font-extrabold leading-9 tracking-[-0.03em]"
              >
                Bogor Morning Run
              </h2>
              <p
                class="relative mt-3 flex items-center gap-2 text-[15px] text-white/85"
              >
                <span class="text-brand"
                  ><svg class="size-4"><use href="#i-calendar" /></svg></span
                >Saturday, 14 November 2026 · 05:30
              </p>
              <p
                class="relative mt-1.5 flex items-center gap-2 text-[15px] text-white/85"
              >
                <span class="text-brand"
                  ><svg class="size-4"><use href="#i-pin" /></svg></span
                >Jl. Ir. H. Juanda No.13, Bogor
              </p>
              <div class="relative mt-6 grid grid-cols-4 gap-2.5">
                <div
                  class="flex flex-col items-center rounded-2xl bg-white/10 py-3"
                >
                  <span
                    class="font-display text-[22px] font-extrabold leading-7"
                    >00</span
                  ><span
                    class="text-[10px] font-semibold uppercase tracking-[0.05em] text-white/60"
                    >Days</span
                  >
                </div>
                <div
                  class="flex flex-col items-center rounded-2xl bg-white/10 py-3"
                >
                  <span
                    class="font-display text-[22px] font-extrabold leading-7"
                    >00</span
                  ><span
                    class="text-[10px] font-semibold uppercase tracking-[0.05em] text-white/60"
                    >Hours</span
                  >
                </div>
                <div
                  class="flex flex-col items-center rounded-2xl bg-white/10 py-3"
                >
                  <span
                    class="font-display text-[22px] font-extrabold leading-7"
                    >00</span
                  ><span
                    class="text-[10px] font-semibold uppercase tracking-[0.05em] text-white/60"
                    >Min</span
                  >
                </div>
                <div
                  class="flex flex-col items-center rounded-2xl bg-white/10 py-3"
                >
                  <span
                    class="font-display text-[22px] font-extrabold leading-7"
                    >00</span
                  ><span
                    class="text-[10px] font-semibold uppercase tracking-[0.05em] text-white/60"
                    >Sec</span
                  >
                </div>
              </div>
              <a
                href="eventDetails.html?id=bogor-morning-run"
                class="relative mt-6 inline-flex h-12 w-fit items-center gap-2 rounded-full bg-white px-6 text-sm font-semibold text-ink transition hover:bg-paper"
                >View Details <svg class="size-3.5"><use href="#i-arrow" /></svg></a>
            </section>
            <section class="rounded-[32px] border border-line bg-white p-6">
              <div class="flex items-center justify-between">
                <h2 class="font-display text-xl font-bold tracking-[-0.02em]">
                  Next training
                </h2>
                <a
                  href="trainingSchedule.html"
                  class="text-sm font-semibold text-brand-dark hover:underline"
                  >View Schedule</a
                >
              </div>
              <div class="mt-5 flex items-center gap-4">
                <span
                  class="flex size-[72px] shrink-0 flex-col items-center justify-center rounded-2xl bg-ink text-white"
                  ><span
                    id="t-mon"
                    class="text-[10px] font-bold leading-4 tracking-[0.1em] text-brand-soft"
                    >NOV</span
                  ><span
                    id="t-day"
                    class="font-display text-[28px] font-extrabold leading-7"
                    >6</span
                  ><span id="t-dow" class="text-[10px] leading-4 text-white/60"
                    >Fri</span
                  ></span
                >
                <div>
                  <span
                    id="t-rel"
                    class="rounded-full bg-brand-tint px-2.5 py-1 text-xs font-bold text-brand-dark"
                    >In 2 days</span
                  >
                  <p
                    class="mt-2 font-display text-2xl font-bold tracking-[-0.02em]"
                  >
                    Long Run
                  </p>
                </div>
              </div>
              <div class="mt-4 grid grid-cols-3 gap-2.5">
                <div class="rounded-2xl bg-paper p-3">
                  <span class="text-brand"
                    ><svg class="size-4"><use href="#i-calendar" /></svg></span>
                  <p
                    class="mt-2 text-[10px] font-semibold uppercase tracking-[0.08em] text-muted"
                  >
                    Date
                  </p>
                  <p id="t-date" class="text-[15px] font-bold">6 Nov</p>
                </div>
                <div class="rounded-2xl bg-paper p-3">
                  <span class="text-brand"
                    ><svg class="size-4"><use href="#i-clock" /></svg></span>
                  <p
                    class="mt-2 text-[10px] font-semibold uppercase tracking-[0.08em] text-muted"
                  >
                    Time
                  </p>
                  <p id="t-time" class="text-[15px] font-bold">05:15</p>
                </div>
                <div class="rounded-2xl bg-paper p-3">
                  <span class="text-brand"
                    ><svg class="size-4"><use href="#i-sliders" /></svg></span>
                  <p
                    class="mt-2 text-[10px] font-semibold uppercase tracking-[0.08em] text-muted"
                  >
                    Distance
                  </p>
                  <p id="t-km" class="text-[15px] font-bold">8 km</p>
                </div>
              </div>
              <p class="mt-4 text-sm leading-5 text-muted">
                Easy conversational pace. Bring water and gel.
              </p>
              <a
                href="trainingSchedule.html"
                class="mt-4 inline-flex h-11 items-center rounded-full bg-ink px-6 text-sm font-semibold text-white transition hover:bg-black"
                >View Schedule</a
              >
            </section>
          </div>

          <h2 class="mt-10 font-display text-xl font-bold tracking-[-0.02em]">
            Quick actions
          </h2>
          <div class="mt-4 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <a
              href="communities.html"
              class="group rounded-[24px] border border-line bg-white p-5 transition hover:-translate-y-0.5 hover:border-ink/30 hover:shadow-md"
              ><span
                class="grid size-11 place-items-center rounded-2xl bg-paper text-ink/70 transition group-hover:bg-brand-tint group-hover:text-brand"
                ><svg class="size-5"><use href="#i-compass" /></svg></span>
              <p
                class="mt-5 font-display text-base font-bold leading-6 tracking-[-0.01em]"
              >
                Explore Communities
              </p>
              <p class="text-sm text-muted">Find a crew near you</p></a
            ><a
              href="eventDirectory.html"
              class="group rounded-[24px] border border-line bg-white p-5 transition hover:-translate-y-0.5 hover:border-ink/30 hover:shadow-md"
              ><span
                class="grid size-11 place-items-center rounded-2xl bg-paper text-ink/70 transition group-hover:bg-brand-tint group-hover:text-brand"
                ><svg class="size-5"><use href="#i-ticket" /></svg></span>
              <p
                class="mt-5 font-display text-base font-bold leading-6 tracking-[-0.01em]"
              >
                Explore Events
              </p>
              <p class="text-sm text-muted">Register for a race</p></a
            ><a
              href="{{ route('user.add.training') }}"
              class="group rounded-[24px] border border-line bg-white p-5 transition hover:-translate-y-0.5 hover:border-ink/30 hover:shadow-md"
              ><span
                class="grid size-11 place-items-center rounded-2xl bg-paper text-ink/70 transition group-hover:bg-brand-tint group-hover:text-brand"
                ><svg class="size-5"><use href="#i-calendar-plus" /></svg></span>
              <p
                class="mt-5 font-display text-base font-bold leading-6 tracking-[-0.01em]"
              >
                Add Training Schedule
              </p>
              <p class="text-sm text-muted">Plan your next run</p></a
            ><a
              href="trainingSchedule.html"
              class="group rounded-[24px] border border-line bg-white p-5 transition hover:-translate-y-0.5 hover:border-ink/30 hover:shadow-md"
              ><span
                class="grid size-11 place-items-center rounded-2xl bg-paper text-ink/70 transition group-hover:bg-brand-tint group-hover:text-brand"
                ><svg class="size-5"><use href="#i-calendar-check" /></svg></span>
              <p
                class="mt-5 font-display text-base font-bold leading-6 tracking-[-0.01em]"
              >
                View My Schedule
              </p>
              <p class="text-sm text-muted">Track your sessions</p></a
            >
          </div>

          <div class="mt-8 grid gap-6 lg:grid-cols-[minmax(0,1fr)_376px]">
            <section class="rounded-[32px] border border-line bg-white p-6">
              <div class="flex items-center justify-between">
                <h2 class="font-display text-xl font-bold tracking-[-0.02em]">
                  My registrations
                </h2>
                <a
                  href="eventDirectory.html"
                  class="text-sm font-semibold text-brand-dark hover:underline"
                  >Browse events</a
                >
              </div>
              <ul class="mt-6">
                <li class="flex items-center gap-4">
                  <span
                    class="relative block size-12 shrink-0 overflow-hidden rounded-xl bg-gradient-to-br from-stone-500 to-stone-800"
                  ></span>
                  <div class="min-w-0 flex-1">
                    <p class="truncate font-display font-bold">
                      Bogor Morning Run
                    </p>
                    <p class="truncate text-sm text-muted">
                      10K Open · 14 Nov 2026
                    </p>
                  </div>
                  <span
                    class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700"
                    >Confirmed</span
                  >
                  <a
                    href="eventDetails.html?id=bogor-morning-run"
                    class="text-sm font-semibold transition hover:text-brand-dark"
                    >Details</a
                  >
                </li>
              </ul>
            </section>
            <section class="rounded-[32px] border border-line bg-white p-6">
              <h2 class="font-display text-xl font-bold tracking-[-0.02em]">
                Website rating
              </h2>
              <div class="mt-3 flex items-center gap-4">
                <p
                  class="font-display text-[56px] font-extrabold leading-none tracking-[-0.04em]"
                >
                  4.5
                </p>
                <div>
                  <span
                    class="inline-flex gap-0.5 align-middle"
                    role="img"
                    aria-label="4.5 out of 5 stars"
                    ><span class="relative inline-block size-4"
                      ><span class="absolute inset-0 text-[#e3e1dc]"
                        ><svg class="size-4">
                          <use href="#i-star" /></svg></span
                      ><span
                        class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                        ><svg class="size-4">
                          <use href="#i-star" /></svg></span></span
                    ><span class="relative inline-block size-4"
                      ><span class="absolute inset-0 text-[#e3e1dc]"
                        ><svg class="size-4">
                          <use href="#i-star" /></svg></span
                      ><span
                        class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                        ><svg class="size-4">
                          <use href="#i-star" /></svg></span></span
                    ><span class="relative inline-block size-4"
                      ><span class="absolute inset-0 text-[#e3e1dc]"
                        ><svg class="size-4">
                          <use href="#i-star" /></svg></span
                      ><span
                        class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                        ><svg class="size-4">
                          <use href="#i-star" /></svg></span></span
                    ><span class="relative inline-block size-4"
                      ><span class="absolute inset-0 text-[#e3e1dc]"
                        ><svg class="size-4">
                          <use href="#i-star" /></svg></span
                      ><span
                        class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                        ><svg class="size-4">
                          <use href="#i-star" /></svg></span></span
                    ><span class="relative inline-block size-4"
                      ><span class="absolute inset-0 text-[#e3e1dc]"
                        ><svg class="size-4">
                          <use href="#i-star" /></svg></span
                      ><span
                        class="absolute inset-y-0 left-0 overflow-hidden text-brand w-1/2"
                        ><svg class="size-4">
                          <use href="#i-star" /></svg></span></span
                  ></span>
                  <p class="mt-1 text-sm text-muted">12 total ratings</p>
                </div>
              </div>
              <div class="mt-5 rounded-2xl bg-paper p-4">
                <p class="flex items-center gap-2 text-sm font-bold">
                  <span class="text-brand"
                    ><svg class="size-4"><use href="#i-trophy" /></svg></span
                  >No rating submitted yet
                </p>
                <p class="mt-1 text-sm text-muted">
                  Share how Runnity is working for you.
                </p>
              </div>
              <a href="ratingPage.html" class="btn-primary mt-5 h-12 w-full"
                ><svg class="size-3.5"><use href="#i-star" /></svg> Rate
                Runnity</a>
            </section>
          </div>
        </div>
@endsection