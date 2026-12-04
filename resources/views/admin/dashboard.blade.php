@extends('layouts.app')

@section('content')
    @php
        $hour = now()->hour;
        if ($hour < 12) {
            $greeting = 'Good morning';
        } elseif ($hour < 15) {
            $greeting = 'Good afternoon';
        } elseif ($hour < 20) {
            $greeting = 'Good evening';
        } else {
            $greeting = 'Good night';
        }
    @endphp

    <div class="mx-auto max-w-[928px]">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-sm text-muted">{{ now()->format('l, d F Y') }}</p>
                <h1 class="mt-1.5 font-display text-4xl font-extrabold leading-tight tracking-[-0.03em] sm:text-[40px]">
                    {{ $greeting }}, {{ auth()->user()->name }}!
                </h1>
                <p class="mt-2 text-muted">Keep an eye on your running community and upcoming events.</p>
            </div>
            <a href="{{ route('admin.events') }}" class="btn-primary mt-2 h-12 px-6">
                <svg class="size-4"><use href="#i-plus" /></svg>
                Add Event
            </a>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="rounded-[28px] bg-ink p-5 text-white">
                <div class="flex items-start justify-between gap-2">
                    <p class="text-sm">Total communities</p>
                    <span class="grid size-9 place-items-center rounded-xl bg-brand text-white"><svg class="size-[18px]"><use href="#i-users" /></svg></span>
                </div>
                <p class="mt-5 font-display text-[40px] font-extrabold leading-none tracking-[-0.03em]">{{ number_format($totalCommunities) }}</p>
                <p class="mt-2 text-xs text-white/70">Communities in the catalogue</p>
            </div>
            <div class="rounded-[28px] border border-line bg-white p-5">
                <div class="flex items-start justify-between gap-2">
                    <p class="text-sm text-ink/60">Total events</p>
                    <span class="grid size-9 place-items-center rounded-xl bg-brand-tint text-brand"><svg class="size-[18px]"><use href="#i-calendar" /></svg></span>
                </div>
                <p class="mt-5 font-display text-[40px] font-extrabold leading-none tracking-[-0.03em]">{{ number_format($totalEvents) }}</p>
                <p class="mt-2 text-xs text-muted">All events, past and upcoming</p>
            </div>
            <div class="rounded-[28px] border border-line bg-white p-5">
                <div class="flex items-start justify-between gap-2">
                    <p class="text-sm text-ink/60">Total users</p>
                    <span class="grid size-9 place-items-center rounded-xl bg-brand-tint text-brand"><svg class="size-[18px]"><use href="#i-user" /></svg></span>
                </div>
                <p class="mt-5 font-display text-[40px] font-extrabold leading-none tracking-[-0.03em]">{{ number_format($totalUsers) }}</p>
                <p class="mt-2 text-xs text-muted">Registered user accounts</p>
            </div>
            <div class="rounded-[28px] border border-line bg-white p-5">
                <div class="flex items-start justify-between gap-2">
                    <p class="text-sm text-ink/60">Registrations to review</p>
                    <span class="grid size-9 place-items-center rounded-xl bg-brand-tint text-brand"><svg class="size-[18px]"><use href="#i-ticket" /></svg></span>
                </div>
                <p class="mt-5 font-display text-[40px] font-extrabold leading-none tracking-[-0.03em]">{{ number_format($registrationsToReview) }}</p>
                <p class="mt-2 text-xs text-muted">Pending payment review</p>
            </div>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-[minmax(0,1fr)_376px]">
            <section class="rounded-[28px] border border-line bg-white p-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-display text-xl font-bold tracking-[-0.02em]">Upcoming Events</h2>
                        <p class="mt-1 text-sm text-muted">The next events to monitor, ordered by event date.</p>
                    </div>
                    <a href="{{ route('admin.events') }}" class="text-sm font-semibold text-brand-dark hover:underline">Manage Events</a>
                </div>

                @forelse ($upcomingEvents as $event)
                    <div class="mt-5 flex items-start gap-4 rounded-2xl bg-paper p-4">
                        <div class="flex w-14 shrink-0 flex-col items-center rounded-xl bg-white px-2 py-2 text-center">
                            <span class="text-[10px] font-bold uppercase tracking-[0.1em] text-brand">{{ $event->event_date->format('M') }}</span>
                            <span class="font-display text-2xl font-extrabold leading-6">{{ $event->event_date->format('j') }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="truncate font-display font-bold">{{ $event->name }}</h3>
                            <p class="mt-1 text-sm text-muted">
                                {{ $event->event_date->format('l, d M Y') }} · {{ $event->event_date->format('H:i') }}
                            </p>
                            <p class="mt-1 truncate text-sm text-ink/70">
                                {{ $event->city }} · {{ $event->venue ?: $event->location }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="mt-5 rounded-2xl bg-paper px-6 py-8 text-center">
                        <h3 class="font-display text-base font-bold">No upcoming events available.</h3>
                        <p class="mt-1 text-sm text-muted">Add an event to keep the community calendar up to date.</p>
                    </div>
                @endforelse
            </section>

            <section class="rounded-[28px] border border-line bg-white p-6">
                <h2 class="font-display text-xl font-bold tracking-[-0.02em]">Quick actions</h2>
                <div class="mt-5 space-y-3">
                    <a href="{{ route('admin.communities') }}" class="group flex items-center gap-3 rounded-2xl border border-line p-4 transition hover:border-ink/30 hover:shadow-md">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-paper text-ink/70 group-hover:bg-brand-tint group-hover:text-brand"><svg class="size-5"><use href="#i-compass" /></svg></span>
                        <span><span class="block font-semibold">Manage Communities</span><span class="text-sm text-muted">Open community catalogue</span></span>
                    </a>
                    <a href="{{ route('admin.events') }}" class="group flex items-center gap-3 rounded-2xl border border-line p-4 transition hover:border-ink/30 hover:shadow-md">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-paper text-ink/70 group-hover:bg-brand-tint group-hover:text-brand"><svg class="size-5"><use href="#i-calendar" /></svg></span>
                        <span><span class="block font-semibold">Manage Events</span><span class="text-sm text-muted">Open event catalogue</span></span>
                    </a>
                    <div aria-disabled="true" class="flex items-center gap-3 rounded-2xl border border-line p-4 opacity-60">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-paper text-ink/70"><svg class="size-5"><use href="#i-clipboard" /></svg></span>
                        <span><span class="block font-semibold">Review Registrations</span><span class="text-sm text-muted">Admin review page unavailable</span></span>
                    </div>
                    <div aria-disabled="true" class="flex items-center gap-3 rounded-2xl border border-line p-4 opacity-60">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-paper text-ink/70"><svg class="size-5"><use href="#i-users" /></svg></span>
                        <span><span class="block font-semibold">Manage Users</span><span class="text-sm text-muted">User management page unavailable</span></span>
                    </div>
                </div>
            </section>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-[minmax(0,1fr)_376px]">
            <section class="rounded-[28px] border border-line bg-white p-6">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="font-display text-xl font-bold tracking-[-0.02em]">Recent Registrations</h2>
                        <p class="mt-1 text-sm text-muted">Latest event registrations submitted by users.</p>
                    </div>
                    <span class="hidden text-sm text-muted sm:block">Latest 5</span>
                </div>

                @forelse ($recentRegistrations as $registration)
                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-paper p-4">
                        <div class="min-w-0">
                            <p class="truncate font-semibold">{{ $registration->user->name ?? $registration->full_name }}</p>
                            <p class="mt-1 truncate text-sm text-muted">{{ $registration->event->name ?? 'Event unavailable' }}</p>
                            <p class="mt-1 text-xs text-muted">{{ $registration->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        @php
                            $statusClasses = match ($registration->registration_status) {
                                'approved' => 'bg-green-100 text-green-700',
                                'rejected' => 'bg-red-100 text-red-700',
                                default => 'bg-amber-100 text-amber-800',
                            };
                        @endphp
                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses }}">{{ ucfirst($registration->registration_status) }}</span>
                    </div>
                @empty
                    <div class="mt-5 rounded-2xl bg-paper px-6 py-8 text-center">
                        <h3 class="font-display text-base font-bold">No registrations yet</h3>
                        <p class="mt-1 text-sm text-muted">New user registrations will appear here.</p>
                    </div>
                @endforelse
            </section>

            <section class="rounded-[28px] border border-line bg-white p-6">
                <h2 class="font-display text-xl font-bold tracking-[-0.02em]">Website Rating</h2>
                <div class="mt-4 flex items-end gap-3">
                    <p class="font-display text-[56px] font-extrabold leading-none tracking-[-0.04em]">
                        {{ $ratingAverage !== null ? number_format((float) $ratingAverage, 1) : '—' }}
                    </p>
                    <div class="pb-1">
                        <p class="font-semibold text-brand">Average rating</p>
                        <p class="mt-1 text-sm text-muted">{{ number_format($ratingCount) }} total ratings</p>
                    </div>
                </div>
                <div class="mt-5 rounded-2xl bg-paper p-4">
                    <p class="text-sm font-semibold">Read-only overview</p>
                    <p class="mt-1 text-sm text-muted">
                        @if ($ratingCount > 0)
                            Based on ratings submitted by users.
                        @else
                            No website ratings have been submitted yet.
                        @endif
                    </p>
                </div>
            </section>
        </div>
    </div>
@endsection
