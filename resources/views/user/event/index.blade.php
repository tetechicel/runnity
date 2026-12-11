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

          <!-- SEARCH & FILTER -->
          <form method="GET" action="{{ route('user.events') }}" class="mt-7 flex flex-col gap-3 rounded-3xl border border-line bg-white p-3 sm:flex-row sm:items-center">

              <!-- Search Input -->
              <label class="relative min-w-0 flex-1">
                  <svg class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-muted">
                      <use href="#i-search" />
                  </svg>

                  <input
                      name="q"
                      type="search"
                      value="{{ $search }}"
                      placeholder="Search by event, city, venue, or category"
                      class="field pl-11"
                  />
              </label>

              <!-- City Filter -->
              <label class="relative sm:w-[220px]">
                  <select name="city" class="field cursor-pointer appearance-none pr-10 font-medium">
                      <option value="">All Cities</option>

                      @foreach ($cities as $availableCity)
                          <option value="{{ $availableCity }}" @selected($city === $availableCity)>
                              {{ $availableCity }}
                          </option>
                      @endforeach
                  </select>

                  <svg class="pointer-events-none absolute right-4 top-1/2 size-4 -translate-y-1/2 text-ink/50">
                      <use href="#i-chevron" />
                  </svg>
              </label>

              <!-- Search Button -->
              <button type="submit" class="btn-primary h-12 px-6">
                  Search
              </button>

              <!-- Reset Button -->
              <a
                  href="{{ route('user.events') }}"
                  class="inline-flex h-12 items-center justify-center rounded-2xl px-4 text-sm font-semibold text-ink/60 transition hover:text-brand"
              >
                  Reset
              </a>

          </form>

          <!-- EVENT COUNT -->
          <p class="mt-4 text-sm text-muted">
              Showing
              <span class="font-bold text-ink">{{ $events->count() }}</span>
              of {{ $totalEvents }} events
          </p>

          @php
              $upcomingEvents = $events->filter(fn ($event) => $event->event_date >= now());
              $pastEvents = $events->filter(fn ($event) => $event->event_date < now());
          @endphp

          <!-- Upcoming Events -->
          <section id="up-sec" class="mt-10">
              <h2 class="flex items-center gap-3 font-display text-2xl font-bold tracking-[-0.02em]">
                  Upcoming
                  <span class="grid h-6 min-w-6 place-items-center rounded-full bg-brand-tint px-2 text-xs font-bold text-brand-dark">
                      {{ $upcomingEvents->count() }}
                  </span>
              </h2>

              <div id="up" class="mt-5 grid gap-6 md:grid-cols-2 xl:grid-cols-3">

                  @forelse ($upcomingEvents as $event)
                      <article class="flex flex-col overflow-hidden rounded-3xl border border-line bg-white">

                          <a href="{{ route('user.events.show', $event->id) }}"
                              class="relative block h-[165px] bg-gradient-to-br from-brand-tint to-brand/20">

                              @if ($event->poster)
                                  <img src="{{ asset('storage/' . $event->poster) }}"
                                      alt="{{ $event->name }}"
                                      class="h-full w-full object-cover">
                              @endif

                              <span class="absolute left-3 top-3 flex w-[54px] flex-col items-center rounded-2xl bg-white py-1.5 shadow-sm">
                                  <span class="text-[10px] font-bold leading-4 tracking-[0.1em] text-brand">
                                      {{ $event->event_date->format('M') }}
                                  </span>
                                  <span class="font-display text-2xl font-extrabold leading-6">
                                      {{ $event->event_date->format('d') }}
                                  </span>
                                  <span class="mt-0.5 text-[10px] leading-4 text-muted">
                                      {{ $event->event_date->format('D') }}
                                  </span>
                              </span>

                              <span class="absolute right-3 top-3 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold">
                                  Upcoming
                              </span>
                          </a>

                          <div class="flex flex-1 flex-col p-5">

                              <p class="flex items-center gap-1.5 text-xs text-ink/60">
                                  {{ $event->venue }}, {{ $event->city }}
                                  &middot;
                                  {{ $event->event_date->format('H:i') }}
                              </p>

                              <h3 class="mt-2 font-display text-lg font-bold leading-7 tracking-[-0.02em]">
                                  {{ $event->name }}
                              </h3>

                              <p class="mt-1.5 line-clamp-2 text-sm leading-[23px] text-muted">
                                  {{ $event->description }}
                              </p>

                              <div class="mt-auto flex items-center justify-between gap-2 pt-6">

                                  <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-tint px-2.5 py-1 text-xs font-semibold text-brand-dark">
                                      {{ $event->event_date->format('d M Y') }}
                                  </span>

                                  <a href="{{ route('user.events.show', $event->id) }}"
                                      class="inline-flex h-10 items-center gap-2 rounded-full bg-ink px-5 text-sm font-semibold text-white transition hover:bg-black">
                                      View Details
                                  </a>

                              </div>
                          </div>
                      </article>

                  @empty
                      <p class="col-span-full py-8 text-center text-sm text-muted">
                          No upcoming events available.
                      </p>
                  @endforelse

              </div>
          </section>


          <!-- Past Events -->
          <section id="past-sec" class="mt-14">

              <h2 class="flex items-center gap-3 font-display text-2xl font-bold tracking-[-0.02em]">
                  Past events
                  <span class="text-sm font-semibold text-ink/60">
                      {{ $pastEvents->count() }}
                  </span>
              </h2>

              <div id="past" class="mt-5 grid gap-6 md:grid-cols-2 xl:grid-cols-3">

                  @forelse ($pastEvents as $event)
                      <article class="flex flex-col overflow-hidden rounded-3xl border border-line bg-white/70">

                          <a href="{{ route('user.events.show', $event->id) }}"
                              class="relative block h-[165px] bg-gradient-to-br from-brand-tint to-brand/20">

                              @if ($event->poster)
                                  <img src="{{ asset('storage/' . $event->poster) }}"
                                      alt="{{ $event->name }}"
                                      class="h-full w-full object-cover">
                              @endif

                              <span class="absolute left-3 top-3 flex w-[54px] flex-col items-center rounded-2xl bg-white py-1.5 shadow-sm">
                                  <span class="text-[10px] font-bold leading-4 tracking-[0.1em] text-brand">
                                      {{ $event->event_date->format('M') }}
                                  </span>
                                  <span class="font-display text-2xl font-extrabold leading-6">
                                      {{ $event->event_date->format('d') }}
                                  </span>
                                  <span class="mt-0.5 text-[10px] leading-4 text-muted">
                                      {{ $event->event_date->format('D') }}
                                  </span>
                              </span>

                              <span class="absolute right-3 top-3 rounded-full bg-ink/80 px-2.5 py-1 text-xs font-semibold text-white">
                                  Past event
                              </span>
                          </a>

                          <div class="flex flex-1 flex-col p-5">

                              <p class="flex items-center gap-1.5 text-xs text-ink/60">
                                  {{ $event->venue }}, {{ $event->city }}
                                  &middot;
                                  {{ $event->event_date->format('H:i') }}
                              </p>

                              <h3 class="mt-2 font-display text-lg font-bold leading-7 tracking-[-0.02em]">
                                  {{ $event->name }}
                              </h3>

                              <p class="mt-1.5 line-clamp-2 text-sm leading-[23px] text-muted">
                                  {{ $event->description }}
                              </p>

                              <div class="mt-auto flex items-center justify-between gap-2 pt-6">

                                  <span class="rounded-full bg-paper px-2.5 py-1 text-xs font-semibold text-ink/60">
                                      Past event
                                  </span>

                                  <a href="{{ route('user.events.show', $event->id) }}"
                                      class="inline-flex h-10 items-center gap-2 rounded-full border border-line bg-white px-5 text-sm font-semibold text-ink transition hover:border-ink/30">
                                      View Details
                                  </a>

                              </div>
                          </div>
                      </article>

                  @empty
                      <p class="col-span-full py-8 text-center text-sm text-muted">
                          No past events available.
                      </p>
                  @endforelse

              </div>
          </section>
        </div>
@endsection