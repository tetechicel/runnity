@extends('layouts.app')
@section('content')
      <main class="min-w-0 px-4 py-8 sm:px-8 lg:px-8 lg:py-10">
        <div class="mx-auto max-w-[928px]">
          <a
            href="trainingSchedule.html"
            class="inline-flex items-center gap-2 text-sm font-semibold text-ink/60 transition hover:text-ink"
            ><svg class="size-4"><use href="#i-back" /></svg> Back to My
            Schedule</a
          >
          <p
            class="mt-6 text-xs font-bold uppercase tracking-[0.16em] text-brand"
          >
            New Schedule
          </p>
          <h1
            class="mt-2 font-display text-4xl font-extrabold leading-tight tracking-[-0.03em] sm:text-[40px]"
          >
            Add Training Schedule
          </h1>
          <p class="mt-2 text-muted">
            Plan a run and we’ll add it to your schedule.
          </p>

          <div class="mt-8 grid gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">
            <div
              id="form"
              class="rounded-[32px] border border-line bg-white p-8"
            >
              <div class="grid gap-x-4 gap-y-6 sm:grid-cols-2">
                <div>
                  <label for="date" class="lbl">Training Date</label
                  ><input id="date" type="date" class="field" />
                  <p class="err hidden" role="alert"></p>
                </div>
                <div>
                  <label for="time" class="lbl">Training Time</label
                  ><input id="time" type="time" class="field" />
                  <p class="err hidden" role="alert"></p>
                </div>
                <div>
                  <label for="type" class="lbl">Training Type</label>
                  <div class="relative">
                    <select
                      id="type"
                      class="field appearance-none bg-paper pr-10 text-base text-ink"
                    >
                      <option value="">Choose a type</option>
                      <option>Easy Run</option>
                      <option>Tempo Run</option>
                      <option>Long Run</option>
                      <option>Recovery Run</option>
                      <option>Interval Run</option></select
                    ><span
                      class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-ink/60"
                      ><svg class="size-4"><use href="#i-chevron" /></svg></span>
                  </div>
                  <p class="err hidden" role="alert"></p>
                </div>
                <div>
                  <label for="km" class="lbl">Target Distance (KM)</label
                  ><input
                    id="km"
                    type="number"
                    inputmode="decimal"
                    min="0.5"
                    max="100"
                    step="0.5"
                    placeholder="e.g. 5"
                    class="field"
                  />
                  <p class="err hidden" role="alert"></p>
                </div>
              </div>
              <div class="mt-6">
                <div class="mb-2 flex items-baseline justify-between">
                  <label for="notes" class="text-sm font-medium">Notes</label
                  ><span class="text-xs text-muted">Optional</span>
                </div>
                <textarea
                  id="notes"
                  rows="4"
                  maxlength="300"
                  placeholder="Pace targets, route, how you want to feel..."
                  class="field"
                ></textarea>
                <p class="mt-3 text-xs text-muted">
                  <span id="count">0</span>/300 characters
                </p>
              </div>
              <p
                id="saved"
                class="mt-4 hidden rounded-2xl bg-red-50 p-3 text-sm font-medium text-red-700"
                role="alert"
              ></p>
              <div
                class="mt-6 flex justify-end gap-3 border-t border-line pt-6"
              >
                <a href="trainingSchedule.html" class="btn-outline">Cancel</a>
                <a href="trainingSchedule.html" class="btn-primary"
                  >Save Schedule</a
                >
              </div>
            </div>

            <aside class="h-fit rounded-[32px] border border-line bg-white p-5">
              <h2
                class="px-3 pt-1 text-xs font-bold uppercase tracking-[0.1em] text-muted"
              >
                Training Types
              </h2>
              <ul class="mt-5 space-y-5">
                <li class="rounded-2xl px-3">
                  <span
                    class="inline-block rounded-full px-2.5 py-0.5 text-xs font-bold bg-green-100 text-green-700"
                    >Easy Run</span
                  >
                  <p class="mt-2 text-xs leading-5 text-muted">
                    Comfortable, conversational pace. Builds aerobic base with
                    low fatigue.
                  </p>
                </li>
                <li class="rounded-2xl px-3">
                  <span
                    class="inline-block rounded-full px-2.5 py-0.5 text-xs font-bold bg-brand-tint text-brand-dark"
                    >Tempo Run</span
                  >
                  <p class="mt-2 text-xs leading-5 text-muted">
                    Comfortably hard effort for 20–40 minutes. Improves lactate
                    threshold.
                  </p>
                </li>
                <li class="rounded-2xl px-3">
                  <span
                    class="inline-block rounded-full px-2.5 py-0.5 text-xs font-bold bg-violet-100 text-violet-700"
                    >Long Run</span
                  >
                  <p class="mt-2 text-xs leading-5 text-muted">
                    Your longest run of the week at an easy pace. Builds
                    endurance.
                  </p>
                </li>
                <li class="rounded-2xl px-3">
                  <span
                    class="inline-block rounded-full px-2.5 py-0.5 text-xs font-bold bg-sky-100 text-sky-700"
                    >Recovery Run</span
                  >
                  <p class="mt-2 text-xs leading-5 text-muted">
                    Very easy and short. Helps your legs recover between harder
                    days.
                  </p>
                </li>
                <li class="rounded-2xl px-3">
                  <span
                    class="inline-block rounded-full px-2.5 py-0.5 text-xs font-bold bg-amber-100 text-amber-700"
                    >Interval Run</span
                  >
                  <p class="mt-2 text-xs leading-5 text-muted">
                    Repeats of fast running with recovery jogs. Boosts speed and
                    VO2 max.
                  </p>
                </li>
              </ul>
            </aside>
          </div>
        </div>
      </main>
@endsection
