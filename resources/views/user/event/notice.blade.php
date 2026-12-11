@extends('layouts.app')
@section('content')
      <main class="min-w-0 px-4 py-8 sm:px-8 lg:px-8 lg:py-10">
        <div class="mx-auto max-w-[670px] text-center">
          <span
            class="mx-auto grid size-24 place-items-center rounded-full bg-emerald-50"
            ><span
              class="grid size-[72px] place-items-center rounded-full bg-emerald-100/70"
              ><span
                class="grid size-10 place-items-center rounded-full border-[3px] border-emerald-500 text-emerald-500"
                ><svg class="size-5"><use href="#i-check" /></svg></span></span
          ></span>
            <h1 class="mt-7 font-display text-4xl font-extrabold leading-tight tracking-[-0.03em] sm:text-[40px]">
                Registration Submitted!
            </h1>

            <p class="mt-3 text-lg leading-7 text-muted">
                Your registration for
                <strong class="font-semibold text-ink">
                    {{ $registration->event->name }}
                </strong>
                has been submitted successfully.

                <br class="hidden sm:inline" />

                An admin will review your registration shortly.
            </p>

          <section
            class="mt-10 overflow-hidden rounded-[32px] border border-line bg-white text-left"
            aria-label="Registration summary"
          >
            <div
              class="relative flex h-36 items-end bg-gradient-to-br from-neutral-800 to-black p-5"
            >
              <div
                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-black/10"
              ></div>
              <div
                class="relative flex w-full items-end justify-between gap-3 text-white"
              >
                <div>
                  <p
                    class="text-[11px] font-semibold uppercase tracking-[0.1em] text-white/80"
                  >
                    Event
                  </p>
                    <p class="font-display text-[22px] font-bold leading-7 tracking-[-0.01em]">
                        {{ $registration->event->name }}
                    </p>
                </div>
                <span class="rounded-full bg-white px-3 py-1 text-xs font-bold text-brand-dark">
                    {{ ucfirst($registration->registration_status) }}
                </span>
              </div>
            </div>
            <dl
              class="grid grid-cols-2 [&>div]:border-b [&>div]:border-line [&>div:nth-child(odd)]:border-r"
            >
              <div class="px-5 py-4">
                <dt
                  class="text-[11px] font-semibold uppercase tracking-[0.08em] text-muted"
                >
                  Registration code
                </dt>
                <dd class="mt-1 font-display text-lg font-bold">
                    RNT-{{ str_pad($registration->id, 6, '0', STR_PAD_LEFT) }}
                </dd>
              </div>
                <!-- PARTICIPANT -->
                <div class="px-5 py-4">
                    <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-muted">
                        Participant
                    </dt>

                    <dd class="mt-1 font-display text-lg font-bold">
                        {{ $registration->full_name }}
                    </dd>
                </div>

                <!-- CATEGORY -->
                <div class="px-5 py-4">
                    <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-muted">
                        Category
                    </dt>

                    <dd class="mt-1 font-display text-lg font-bold">
                        {{ $registration->category ?? 'General' }}
                    </dd>
                </div>

                <!-- EMAIL -->
                <div class="px-5 py-4">
                    <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-muted">
                        Email
                    </dt>

                    <dd class="mt-1 break-all font-display text-lg font-bold">
                        {{ $registration->email }}
                    </dd>
                </div>

                <!-- PHONE -->
                <div class="px-5 py-4">
                    <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-muted">
                        Phone
                    </dt>

                    <dd class="mt-1 font-display text-lg font-bold">
                        {{ $registration->phone }}
                    </dd>
                </div>

                <!-- REGISTERED ON -->
                <div class="px-5 py-4">
                    <dt class="text-[11px] font-semibold uppercase tracking-[0.08em] text-muted">
                        Registered on
                    </dt>

                    <dd class="mt-1 font-display text-lg font-bold">
                        {{ $registration->created_at->format('d M Y, H:i') }}
                    </dd>
                </div>
            </dl>
            <div
              class="flex flex-wrap items-center gap-x-6 gap-y-2 bg-paper px-5 py-4 text-[15px] text-ink/70"
            >
                <span class="inline-flex items-center gap-2">
                    <span class="text-brand">
                        <svg class="size-[18px]">
                            <use href="#i-calendar" />
                        </svg>
                    </span>

                    {{ $registration->event->event_date->format('l, d F Y · H:i') }} WIB
                </span>

                <span class="inline-flex items-center gap-2">
                    <span class="text-brand">
                        <svg class="size-[18px]">
                            <use href="#i-pin" />
                        </svg>
                    </span>

                    {{ $registration->event->venue }}
                </span>
            </div>
          </section>
          <p class="mt-5 text-xs text-muted">
            Your registration will move to My Events → To Go Events after
            approval.
          </p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a
                    href="{{ route('user.dashboard') }}"
                    class="btn-primary h-[52px] px-8 text-base"
                >
                    View My Dashboard
                </a>
                <a
                    href="{{ route('user.events') }}"
                    class="btn-outline h-[52px] px-8 text-base"
                >
                    Explore More Events
                </a>
            </div>
        </div>
      </main>
@endsection