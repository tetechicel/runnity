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
                {{ $currentStreak }}<span class="ml-1.5 text-xl font-bold text-white/60"
                  >days</span
                >
              </p>
              <p class="mt-2 text-xs leading-4 text-white/70">
                @if ($currentStreak > 0)
                  Complete a session today to extend it
                @else
                  Complete a training session to start your streak
                @endif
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
                {{ $completedSessions }}
              </p>
              <p class="mt-2 text-xs text-muted">{{ number_format($totalDistance, 1) }} km logged in total</p>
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
                {{ $upcomingEvents }}
              </p>
              <p class="mt-2 text-xs text-muted">
                Events you're registered for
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
                {{ $registrationCount }}
              </p>
              <p class="mt-2 text-xs text-muted">All-time registrations</p>
            </div>
          </div>

          <div class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_376px]">
            <section
              class="relative flex flex-col overflow-hidden rounded-[32px] bg-ink p-7 text-white"
            >
              @if ($nextEvent)
                <div
                  class="relative flex flex-wrap items-center justify-between gap-2"
                >
                  <span
                    class="rounded-full bg-brand-tint px-3 py-1 text-xs font-bold text-brand-dark"
                    >Your next event</span
                  ><span class="text-xs text-white/70"
                    >Registration #{{ $nextEvent->id }}</span
                  >
                </div>
                <h2
                  class="relative mt-5 font-display text-[32px] font-extrabold leading-9 tracking-[-0.03em]"
                >
                  {{ $nextEvent->event->name }}
                </h2>
                <p
                  class="relative mt-3 flex items-center gap-2 text-[15px] text-white/85"
                >
                  <span class="text-brand"
                    ><svg class="size-4"><use href="#i-calendar" /></svg></span
                  >{{ $nextEvent->event->event_date->format('l, d F Y · H:i') }}
                </p>
                <p
                  class="relative mt-1.5 flex items-center gap-2 text-[15px] text-white/85"
                >
                  <span class="text-brand"
                    ><svg class="size-4"><use href="#i-pin" /></svg></span
                  >{{ $nextEvent->event->venue ?: $nextEvent->event->location }}
                </p>
                <div class="relative mt-6 grid grid-cols-4 gap-2.5" id="event-countdown" data-date="{{ $nextEvent->event->event_date->toIso8601String() }}">                  <div
                    class="flex flex-col items-center rounded-2xl bg-white/10 py-3"
                  >
                    <span
                      id="countdown-days"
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
                      id="countdown-hours"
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
                      id="countdown-minutes"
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
                      id="countdown-seconds"
                      class="font-display text-[22px] font-extrabold leading-7"
                      >00</span
                    ><span
                      class="text-[10px] font-semibold uppercase tracking-[0.05em] text-white/60"
                      >Sec</span
                    >
                  </div>
                </div>
                <a
                  href="{{ route('user.events.show', $nextEvent->event->id) }}"
                  class="relative mt-6 inline-flex h-12 w-fit items-center gap-2 rounded-full bg-white px-6 text-sm font-semibold text-ink transition hover:bg-paper"
                  >View Details <svg class="size-3.5"><use href="#i-arrow" /></svg></a>
              @else
                <div
                  class="relative flex flex-wrap items-center justify-between gap-2"
                >
                  <span
                    class="rounded-full bg-brand-tint px-3 py-1 text-xs font-bold text-brand-dark"
                    >Your next event</span
                  >
                </div>
                <div class="my-auto py-10">
                  <h2
                    class="relative mt-5 font-display text-[32px] font-extrabold leading-9 tracking-[-0.03em]"
                  >
                    No upcoming event
                  </h2>
                  <p class="relative mt-3 text-[15px] text-white/70">
                    Find an event and register for your next race!
                  </p>
                  <a
                    href="{{ route('user.events') }}"
                    class="relative mt-6 inline-flex h-12 w-fit items-center gap-2 rounded-full bg-white px-6 text-sm font-semibold text-ink transition hover:bg-paper"
                    >Explore Events <svg class="size-3.5"><use href="#i-arrow" /></svg></a>
                </div>
              @endif
            </section>
            <section class="rounded-[32px] border border-line bg-white p-6">
              <div class="flex items-center justify-between">
                <h2 class="font-display text-xl font-bold tracking-[-0.02em]">
                  Next training
                </h2>
                <a
                  href="{{ route('user.training') }}"
                  class="text-sm font-semibold text-brand-dark hover:underline"
                  >View Schedule</a
                >
              </div>
              @if ($nextTraining)
                <div class="mt-5 flex items-center gap-4">
                  <span
                    class="flex size-[72px] shrink-0 flex-col items-center justify-center rounded-2xl bg-ink text-white"
                    ><span
                      class="text-[10px] font-bold leading-4 tracking-[0.1em] text-brand-soft"
                      >{{ $nextTraining->training_date->format('M') }}</span
                    ><span
                      class="font-display text-[28px] font-extrabold leading-7"
                      >{{ $nextTraining->training_date->format('d') }}</span
                    ><span class="text-[10px] leading-4 text-white/60"
                      >{{ $nextTraining->training_date->format('D') }}</span
                    ></span
                  >
                  <div>
                    <span
                      class="rounded-full bg-brand-tint px-2.5 py-1 text-xs font-bold text-brand-dark"
                      >{{ $nextTraining->training_date->isToday() ? 'Today' : 'Upcoming' }}</span
                    >
                    <p
                      class="mt-2 font-display text-2xl font-bold tracking-[-0.02em]"
                    >
                      {{ $nextTraining->training_type }}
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
                    <p class="text-[15px] font-bold">{{ $nextTraining->training_date->format('d M') }}</p>
                  </div>
                  <div class="rounded-2xl bg-paper p-3">
                    <span class="text-brand"
                      ><svg class="size-4"><use href="#i-clock" /></svg></span>
                    <p
                      class="mt-2 text-[10px] font-semibold uppercase tracking-[0.08em] text-muted"
                    >
                      Time
                    </p>
                    <p class="text-[15px] font-bold">{{ \Carbon\Carbon::parse($nextTraining->training_time)->format('H:i') }}</p>
                  </div>
                  <div class="rounded-2xl bg-paper p-3">
                    <span class="text-brand"
                      ><svg class="size-4"><use href="#i-sliders" /></svg></span>
                    <p
                      class="mt-2 text-[10px] font-semibold uppercase tracking-[0.08em] text-muted"
                    >
                      Distance
                    </p>
                    <p class="text-[15px] font-bold">{{ $nextTraining->target_distance }} km</p>
                  </div>
                </div>
                <p class="mt-4 text-sm leading-5 text-muted">
                  {{ $nextTraining->notes ?: 'Get ready for your next training session!' }}
                </p>
                <a
                  href="{{ route('user.training') }}"
                  class="mt-4 inline-flex h-11 items-center rounded-full bg-ink px-6 text-sm font-semibold text-white transition hover:bg-black"
                  >View Schedule</a
                >
              @else
                <div class="mt-8 rounded-2xl bg-paper p-5 text-center">
                  <p class="font-display font-bold">No upcoming training</p>
                  <p class="mt-1 text-sm text-muted">
                    Add a training schedule to plan your next run.
                  </p>
                  <a
                    href="{{ route('user.add.training') }}"
                    class="mt-4 inline-flex h-11 items-center rounded-full bg-ink px-6 text-sm font-semibold text-white transition hover:bg-black"
                    >Add Training</a
                  >
                </div>
              @endif
            </section>
          </div>

          <h2 class="mt-10 font-display text-xl font-bold tracking-[-0.02em]">
            Quick actions
          </h2>
          <div class="mt-4 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <a
              href="{{ route('user.communities') }}"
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
              href="{{ route('user.events') }}"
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
              href="{{ route('user.training') }}"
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
                  href="{{ route('user.events') }}"
                  class="text-sm font-semibold text-brand-dark hover:underline"
                  >Browse events</a
                >
              </div>
              <ul class="mt-6">
                @forelse ($registrations->take(4) as $registration)
                  <li class="flex items-center gap-4 {{ !$loop->first ? 'mt-5 border-t border-line pt-5' : '' }}">
                    <span
                      class="relative block size-12 shrink-0 overflow-hidden rounded-xl bg-gradient-to-br from-stone-500 to-stone-800"
                    >
                      @if ($registration->event && $registration->event->poster)
                        <img src="{{ asset('storage/' . $registration->event->poster) }}" alt="{{ $registration->event->name }}" class="size-full object-cover">
                      @endif
                    </span>
                    <div class="min-w-0 flex-1">
                      <p class="truncate font-display font-bold">
                        {{ $registration->event->name ?? 'Event unavailable' }}
                      </p>
                      <p class="truncate text-sm text-muted">
                        {{ $registration->category }} · {{ $registration->event ? $registration->event->event_date->format('d M Y') : '-' }}
                      </p>
                    </div>
                    @if ($registration->registration_status === 'approved')
                      <span
                        class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700"
                        >Confirmed</span
                      >
                    @elseif ($registration->registration_status === 'pending')
                      <span
                        class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700"
                        >Pending</span
                      >
                    @else
                      <span
                        class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700"
                        >Rejected</span
                      >
                    @endif
                    @if ($registration->event)
                      <a
                        href="{{ route('user.events.show', $registration->event->id) }}"
                        class="text-sm font-semibold transition hover:text-brand-dark"
                        >Details</a
                      >
                    @endif
                  </li>
                @empty
                  <li class="rounded-2xl bg-paper p-5 text-center">
                    <p class="font-display font-bold">No registrations yet</p>
                    <p class="mt-1 text-sm text-muted">
                      Explore events and register for your first race.
                    </p>
                  </li>
                @endforelse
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
                  {{ number_format($averageRating, 1) }}
                </p>
                <div>
                  <span
                    class="inline-flex gap-0.5 align-middle"
                    role="img"
                    aria-label="{{ number_format($averageRating, 1) }} out of 5 stars"
                  >
                    @for ($i = 1; $i <= 5; $i++)
                      <span class="relative inline-block size-4">
                        <span class="absolute inset-0 text-[#e3e1dc]">
                          <svg class="size-4"><use href="#i-star" /></svg>
                        </span>
                        <span
                          class="absolute inset-y-0 left-0 overflow-hidden text-brand"
                          style="width: {{ max(0, min(100, ($averageRating - ($i - 1)) * 100)) }}%"
                        >
                          <svg class="size-4"><use href="#i-star" /></svg>
                        </span>
                      </span>
                    @endfor
                  </span>
                  <p class="mt-1 text-sm text-muted">{{ $totalRatings }} total ratings</p>
                </div>
              </div>
              <div class="mt-5 rounded-2xl bg-paper p-4">
                @if ($userRating)
                  <p class="flex items-center gap-2 text-sm font-bold">
                    <span class="text-brand"
                      ><svg class="size-4"><use href="#i-trophy" /></svg></span
                    >You rated Runnity {{ $userRating->rating }}/5
                  </p>
                  <p class="mt-1 text-sm text-muted">
                    Thank you for sharing your feedback!
                  </p>
                @else
                  <p class="flex items-center gap-2 text-sm font-bold">
                    <span class="text-brand"
                      ><svg class="size-4"><use href="#i-trophy" /></svg></span
                    >No rating submitted yet
                  </p>
                  <p class="mt-1 text-sm text-muted">
                    Share how Runnity is working for you.
                  </p>
                @endif
              </div>
              <a href="{{ route('user.rating') }}" class="btn-primary mt-5 h-12 w-full"
                ><svg class="size-3.5"><use href="#i-star" /></svg> {{ $userRating ? 'Update Rating' : 'Rate Runnity' }}</a>
            </section>
          </div>
        </div>
        @if ($nextEvent)
        <script>
            const countdown = document.getElementById('event-countdown');
            const eventDate = new Date(countdown.dataset.date).getTime();

            function updateCountdown() {
                const now = new Date().getTime();
                const distance = eventDate - now;

                if (distance <= 0) {
                    document.getElementById('countdown-days').textContent = '00';
                    document.getElementById('countdown-hours').textContent = '00';
                    document.getElementById('countdown-minutes').textContent = '00';
                    document.getElementById('countdown-seconds').textContent = '00';
                    return;
                }

                document.getElementById('countdown-days').textContent =
                    String(Math.floor(distance / (1000 * 60 * 60 * 24))).padStart(2, '0');

                document.getElementById('countdown-hours').textContent =
                    String(Math.floor((distance / (1000 * 60 * 60)) % 24)).padStart(2, '0');

                document.getElementById('countdown-minutes').textContent =
                    String(Math.floor((distance / (1000 * 60)) % 60)).padStart(2, '0');

                document.getElementById('countdown-seconds').textContent =
                    String(Math.floor((distance / 1000) % 60)).padStart(2, '0');
            }

            updateCountdown();
            setInterval(updateCountdown, 1000);
        </script>
        @endif
@endsection