@extends('layouts.app')
@section('content')
      <main class="min-w-0 px-4 py-8 sm:px-8 lg:px-8 lg:py-10">
        <div class="mx-auto max-w-[928px]">
          <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
              <p
                class="text-xs font-bold uppercase tracking-[0.16em] text-brand"
              >
                Training
              </p>
              <h1
                class="mt-2 font-display text-4xl font-extrabold leading-tight tracking-[-0.03em] sm:text-[40px]"
              >
                My Training Schedule
              </h1>
              <p class="mt-3 text-muted">
                Plan your runs, mark them complete and keep your streak going.
              </p>
            </div>
            <a
              href="{{ route('user.addTraining') }}"
              class="btn-primary mt-3 h-12 px-6"
              ><svg class="size-4"><use href="#i-calendar-plus" /></svg> Add
              Schedule</a
            >
          </div>

          <p
            id="schedule-error"
            class="mt-4 hidden rounded-2xl bg-red-50 p-3 text-sm font-medium text-red-700"
            role="alert"
          ></p>
          <div class="mt-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="rounded-[28px] bg-ink p-5 text-white">
              <div class="flex items-center gap-3">
                <span class="grid size-9 place-items-center rounded-xl bg-brand"
                  ><svg class="size-[18px]"><use href="#i-flame" /></svg
                ></span>
                <p class="text-sm">Current streak</p>
              </div>
              <p
                class="mt-5 font-display text-[40px] font-extrabold leading-none tracking-[-0.03em]"
              >
                1<span class="ml-1.5 text-xl font-bold text-white/60">day</span>
              </p>
              <p class="mt-3 text-xs text-white/60">3 active days this week</p>
            </div>
            <div class="rounded-[28px] border border-line bg-white p-5">
              <div class="flex items-center gap-3">
                <span
                  class="grid size-9 place-items-center rounded-xl bg-brand-tint text-brand"
                  ><svg class="size-[18px]"><use href="#i-circle-check" /></svg
                ></span>
                <p class="text-sm text-ink/60">Completed sessions</p>
              </div>
              <p
                class="mt-5 font-display text-[40px] font-extrabold leading-none tracking-[-0.03em]"
              >
                1
              </p>
            </div>
            <div class="rounded-[28px] border border-line bg-white p-5">
              <div class="flex items-center gap-3">
                <span
                  class="grid size-9 place-items-center rounded-xl bg-brand-tint text-brand"
                  ><svg class="size-[18px]"><use href="#i-calendar" /></svg
                ></span>
                <p class="text-sm text-ink/60">Planned sessions</p>
              </div>
              <p
                class="mt-5 font-display text-[40px] font-extrabold leading-none tracking-[-0.03em]"
              >
                1
              </p>
            </div>
            <div class="rounded-[28px] border border-line bg-white p-5">
              <div class="flex items-center gap-3">
                <span
                  class="grid size-9 place-items-center rounded-xl bg-brand-tint text-brand"
                  ><svg class="size-[18px]"><use href="#i-trophy" /></svg
                ></span>
                <p class="text-sm text-ink/60">Best streak</p>
              </div>
              <p
                class="mt-5 font-display text-[40px] font-extrabold leading-none tracking-[-0.03em]"
              >
                1<span class="ml-1.5 text-xl font-bold text-ink/50">day</span>
              </p>
            </div>
          </div>
          <p class="mt-4 text-xs text-muted">
            Streaks count consecutive calendar days on which you marked at least
            one session as completed. Completion is based on your own check-in.
          </p>

          <div
            id="tabs"
            role="tablist"
            aria-label="Filter sessions"
            class="mt-7 inline-flex gap-1 rounded-full border border-line bg-white p-1"
          >
            <span
              class="rounded-full bg-ink px-4 py-2 text-sm font-semibold text-white"
              >All sessions</span
            ><span
              class="rounded-full px-4 py-2 text-sm font-semibold text-ink/60"
              >Planned</span
            ><span
              class="rounded-full px-4 py-2 text-sm font-semibold text-ink/60"
              >Completed</span
            >
          </div>

          <section id="planned-sec" class="mt-8">
            <h2 class="font-display text-xl font-bold tracking-[-0.02em]">
              Planned
              <span id="planned-n" class="ml-1 text-base font-medium text-muted"
                >(1)</span
              >
            </h2>
            <ul id="planned" class="mt-4 space-y-4">
              <li
                class="flex flex-wrap items-center justify-between gap-4 rounded-[28px] border border-line bg-white p-5"
              >
                <div class="flex min-w-0 flex-1 gap-4">
                  <span
                    class="flex size-16 shrink-0 flex-col items-center justify-center rounded-2xl bg-paper"
                    ><span
                      class="text-[10px] font-bold leading-4 tracking-[0.1em] text-brand"
                      >NOV</span
                    ><span
                      class="font-display text-2xl font-extrabold leading-6"
                      >16</span
                    ><span class="text-[10px] leading-4 text-muted"
                      >MON</span
                    ></span
                  >
                  <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                      <span
                        class="rounded-full bg-brand-tint px-2.5 py-1 text-xs font-bold text-brand-dark"
                        >Tempo Run</span
                      ><span
                        class="rounded-full bg-paper px-2.5 py-1 text-xs font-semibold text-ink/70"
                        >Planned</span
                      >
                    </div>
                    <p
                      class="mt-2.5 flex flex-wrap items-center gap-x-5 gap-y-1 text-[15px] text-ink/70"
                    >
                      <span
                        ><strong class="font-bold text-ink">5 km</strong></span
                      ><span>06:30</span><span>Monday, 16 November</span>
                    </p>
                    <p class="mt-1.5 text-sm text-muted">
                      Easy warm-up followed by steady tempo intervals.
                    </p>
                  </div>
                </div>
                <a
                  href="editTrainingSchedule.html"
                  aria-label="Edit session"
                  class="grid size-10 place-items-center rounded-full border border-line bg-white transition hover:border-ink/30"
                  ><svg class="size-4"><use href="#i-pencil" /></svg
                ></a>
              </li>
            </ul>
          </section>
          <section id="done-sec" class="mt-10">
            <h2 class="font-display text-xl font-bold tracking-[-0.02em]">
              Completed
              <span id="done-n" class="ml-1 text-base font-medium text-muted"
                >(1)</span
              >
            </h2>
            <ul id="done" class="mt-4 space-y-4">
              <li
                class="flex flex-wrap items-center justify-between gap-4 rounded-[28px] border border-line bg-white/70 p-5"
              >
                <div class="flex min-w-0 flex-1 gap-4">
                  <span
                    class="flex size-16 shrink-0 flex-col items-center justify-center rounded-2xl bg-emerald-50"
                    ><span
                      class="text-[10px] font-bold leading-4 tracking-[0.1em] text-emerald-600"
                      >NOV</span
                    ><span
                      class="font-display text-2xl font-extrabold leading-6 text-emerald-700"
                      >12</span
                    ><span class="text-[10px] leading-4 text-muted"
                      >WED</span
                    ></span
                  >
                  <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                      <span
                        class="rounded-full bg-sky-100 px-2.5 py-1 text-xs font-bold text-sky-700"
                        >Easy Run</span
                      ><span
                        class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700"
                        >Completed</span
                      >
                    </div>
                    <p
                      class="mt-2.5 flex flex-wrap items-center gap-x-5 gap-y-1 text-[15px] text-ink/70"
                    >
                      <span
                        ><strong class="font-bold text-ink">4 km</strong></span
                      ><span>07:00</span><span>Wednesday, 12 November</span>
                    </p>
                    <p class="mt-1.5 text-xs font-medium text-emerald-700">
                      Completed after a steady morning run.
                    </p>
                  </div>
                </div>
              </li>
            </ul>
          </section>
        </div>
      </main>
@endsection
