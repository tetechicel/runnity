@extends('layouts.app')
@section('content')
<main class="min-w-0 px-4 py-8 sm:px-8 lg:px-8 lg:py-10">
    <div id="root" class="mx-auto max-w-[928px]">
        <!-- Back Button -->
        <a
            href="{{ route('user.events') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-ink/60 transition hover:text-ink"
        >
            <svg class="size-4">
                <use href="#i-back" />
            </svg>
            Back to Events
        </a>
        <!-- Event Hero -->
        <section class="relative mt-6 flex h-[320px] items-end overflow-hidden rounded-[32px] bg-gradient-to-br from-brand-tint to-brand/20 sm:h-[416px]">
            @if ($event->poster)
                <img
                    src="{{ asset('storage/' . $event->poster) }}"
                    alt="{{ $event->name }}"
                    class="absolute inset-0 h-full w-full object-cover"
                >
                <div
                    aria-hidden="true"
                    style="position:absolute;right:0;bottom:0;left:0;height:50%;z-index:1;background:linear-gradient(to top,rgba(71,85,105,.82) 0%,rgba(100,116,139,.52) 55%,rgba(148,163,184,0) 100%);pointer-events:none;"
                ></div>
            @endif
            <div class="relative z-10 p-6 text-ink sm:p-9 {{ $event->poster ? 'text-white' : '' }}">
                <span class="inline-block rounded-full bg-brand-tint px-3 py-1 text-xs font-semibold text-brand-dark">
                    {{ $event->event_date->isFuture() ? 'Upcoming' : 'Past Event' }}
                </span>
                <h1 class="mt-3 font-display text-4xl font-extrabold leading-tight tracking-[-0.03em] sm:text-5xl">
                    {{ $event->name }}
                </h1>
                <p class="mt-2 text-base {{ $event->poster ? 'text-white/80' : 'text-ink/70' }}">
                    {{ $event->description }}
                </p>
            </div>
        </section>
        <div class="mt-6 grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_380px]">
            <div class="space-y-6">
                <!-- About Event -->
                <section class="rounded-[32px] border border-line bg-white p-8">
                    <h2 class="font-display text-xl font-bold tracking-[-0.02em]">
                        About this event
                    </h2>
                    <p class="mt-4 leading-[1.7] text-ink/70">
                        {{ $event->description }}
                    </p>
                </section>
                <!-- Event Information -->
                <section class="rounded-[32px] border border-line bg-white p-8">
                    <h2 class="font-display text-xl font-bold tracking-[-0.02em]">
                        Event information
                    </h2>
                    <div class="mt-6 grid gap-3 sm:grid-cols-2">
                        <!-- Categories -->
                        <div class="rounded-2xl bg-paper p-4">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-muted">
                                Race categories
                            </p>
                            <p class="mt-1 text-[15px] font-semibold leading-5">
                                {{ $event->categories ?: 'Not specified' }}
                            </p>
                        </div>
                        <!-- Start Time -->
                        <div class="rounded-2xl bg-paper p-4">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-muted">
                                Start time
                            </p>
                            <p class="mt-1 text-[15px] font-semibold leading-5">
                                {{ $event->event_date->format('H:i') }} WIB
                            </p>
                        </div>
                        <!-- Registration Fee -->
                        <div class="rounded-2xl bg-paper p-4">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-muted">
                                Registration Fee
                            </p>
                            <p class="mt-1 text-[15px] font-semibold leading-5">
                                @if ($event->registration_fee == 0)
                                    Free
                                @else
                                    Rp {{ number_format($event->registration_fee, 0, ',', '.') }}
                                @endif
                            </p>
                        </div>
                        <!-- Registration Deadline -->
                        <div class="rounded-2xl bg-paper p-4">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-muted">
                                Registration Deadline
                            </p>
                            <p class="mt-1 text-[15px] font-semibold leading-5">
                                {{ $event->registration_deadline
                                    ? $event->registration_deadline->format('d M Y')
                                    : 'Not specified' }}
                            </p>
                        </div>
                    </div>
                </section>
            </div>
            <!-- Sidebar -->
            <aside class="rounded-[32px] border border-line bg-white p-6 lg:sticky lg:top-8">
                <p class="text-[11px] font-bold uppercase tracking-[0.1em] text-muted">
                    Event date
                </p>
                <p class="mt-3 rounded-2xl bg-paper p-4 text-sm font-medium text-ink/70">
                    {{ $event->event_date->format('l, d F Y') }}
                    &middot;
                    {{ $event->event_date->format('H:i') }} WIB
                </p>
                <div class="mt-6 space-y-4">
                    <p class="text-sm font-semibold">
                        {{ $event->venue }}
                    </p>
                    <p class="text-sm text-muted">
                        {{ $event->location }}
                    </p>
                    <p class="text-sm text-muted">
                        {{ $event->city }}
                    </p>
                </div>
                <div class="mt-6 rounded-2xl bg-paper p-4">
                    <p class="text-[11px] font-bold uppercase tracking-[0.1em] text-muted">
                        Registration Fee
                    </p>
                    <p class="mt-2 text-lg font-bold text-ink">
                        @if ($event->registration_fee == 0)
                            Free
                        @else
                            Rp {{ number_format($event->registration_fee, 0, ',', '.') }}
                        @endif
                    </p>
                    @if ($event->registration_deadline && $event->registration_deadline->isPast())
                        <button
                            type="button"
                            disabled
                            class="mt-6 h-14 w-full cursor-not-allowed rounded-full bg-gray-200 px-6 text-base font-semibold text-red-600 opacity-75"
                        >
                            Registration Closed
                        </button>
                    @elseif ($registration && $registration->registration_status !== 'rejected')
                        <button
                            type="button"
                            disabled
                            class="mt-6 h-14 w-full cursor-not-allowed rounded-full bg-gray-200 px-6 text-base font-semibold text-red-600 opacity-75"
                        >
                            You've Registered
                        </button>
                    @else
                        <a
                            href="{{ route('user.events.registration', $event->id) }}"
                            class="btn-primary mt-6 h-14 w-full text-base"
                        >
                            Register Now
                        </a>
                    @endif
                </div>
            </aside>
        </div>
    </div>
</main>
@endsection
