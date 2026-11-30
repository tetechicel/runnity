@extends('layouts.app')

@section('content')
      <main class="min-w-0 px-4 py-8 sm:px-8 lg:px-8 lg:py-10">
        <div id="root" class="mx-auto max-w-[928px]">
          <a
            href="eventDirectory.html"
            class="inline-flex items-center gap-2 text-sm font-semibold text-ink/60 transition hover:text-ink"
            ><svg class="size-4"><use href="#i-back" /></svg> Back to Events</a
          >
          <section
            class="relative mt-6 flex h-[320px] items-end overflow-hidden rounded-[32px] bg-gradient-to-br from-brand-tint to-brand/20 sm:h-[416px]"
          >
            <div class="relative p-6 text-ink sm:p-9">
              <span
                class="inline-block rounded-full bg-brand-tint px-3 py-1 text-xs font-semibold text-brand-dark"
                >Upcoming</span
              >
              <h1
                class="mt-3 font-display text-4xl font-extrabold leading-tight tracking-[-0.03em] sm:text-5xl"
              >
                {{ $event->name }}
              </h1>
              <p class="mt-2 text-base text-ink/70">
                {{ $event->description }}
              </p>
            </div>
          </section>
          <div
            class="mt-6 grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_380px]"
          >
            <div class="space-y-6">
              <section class="rounded-[32px] border border-line bg-white p-8">
                <h2 class="font-display text-xl font-bold tracking-[-0.02em]">
                  About this event
                </h2>
                <p class="mt-4 leading-[1.7] text-ink/70">
                  {{ $event->about }}
                </p>
              </section>
              <section class="rounded-[32px] border border-line bg-white p-8">
                <h2 class="font-display text-xl font-bold tracking-[-0.02em]">
                  Event information
                </h2>
                <div class="mt-6 grid gap-3 sm:grid-cols-2">
                  <div class="rounded-2xl bg-paper p-4">
                    <p
                      class="text-[11px] font-semibold uppercase tracking-[0.08em] text-muted"
                    >
                      Race categories
                    </p>
                    <p class="mt-1 text-[15px] font-semibold leading-5">
                      {{ $event->race_categories }}
                    </p>
                  </div>
                  <div class="rounded-2xl bg-paper p-4">
                    <p
                      class="text-[11px] font-semibold uppercase tracking-[0.08em] text-muted"
                    >
                      Start time
                    </p>
                    <p class="mt-1 text-[15px] font-semibold leading-5">
                      {{ $event->start_time }}
                    </p>
                  </div>
                  <div class="rounded-2xl bg-paper p-4">
                    <p
                      class="text-[11px] font-semibold uppercase tracking-[0.08em] text-muted"
                    >
                      Organizer
                    </p>
                    <p class="mt-1 text-[15px] font-semibold leading-5">
                      {{ $event->organizer }}
                    </p>
                  </div>
                  <div class="rounded-2xl bg-paper p-4">
                    <p
                      class="text-[11px] font-semibold uppercase tracking-[0.08em] text-muted"
                    >
                      Participant quota
                    </p>
                    <p class="mt-1 text-[15px] font-semibold leading-5">
                      {{ $event->participant_quota }}
                    </p>
                  </div>
                </div>
              </section>
            </div>
            <aside
              class="rounded-[32px] border border-line bg-white p-6 lg:sticky lg:top-8"
            >
              <p
                class="text-[11px] font-bold uppercase tracking-[0.1em] text-muted"
              >
                Event date
              </p>
              <p
                class="mt-3 rounded-2xl bg-paper p-4 text-sm font-medium text-ink/70"
              >
                {{ $event->event_date }}
              </p>
              <div class="mt-6 space-y-4">
                <p class="text-sm font-semibold">Location</p>
                <p class="text-sm text-muted">{{ $event->location }}</p>
              </div>
              <a
                href="eventRegistration.html?id=bogor-morning-run"
                class="btn-primary mt-6 h-14 w-full text-base"
                >Register Now</a
              >
              <p class="mt-3 text-center text-xs text-muted">
                This static prototype does not process registrations.
              </p>
            </aside>
          </div>
        </div>
      </main>
@endsection