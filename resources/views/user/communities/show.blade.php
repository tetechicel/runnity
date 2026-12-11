@extends('layouts.app')
@section('content')
<main class="min-w-0 px-4 py-8 sm:px-8 lg:px-8 lg:py-10">
    <div class="mx-auto max-w-[928px]">
        <!-- Back Button -->
        <a
            href="{{ route('user.communities') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-ink/60 transition hover:text-ink">
            <svg class="size-4"><use href="#i-back" /></svg>
            Back to Communities
        </a>
        <!-- HERO SECTION -->
        <section class="relative mt-6 flex h-[320px] items-end overflow-hidden rounded-[32px] bg-gradient-to-br from-stone-300 to-stone-500 sm:h-[374px]">
            @if ($community->image)
                <img
                    src="{{ asset('storage/' . $community->image) }}"
                    alt="{{ $community->name }}"
                    class="absolute inset-0 h-full w-full object-cover">
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent"></div>
            <div class="relative p-6 text-white sm:p-9">
                <div class="flex flex-wrap gap-2">
                    <span class="rounded-full bg-brand-tint px-3 py-1 text-xs font-semibold text-brand-dark">
                        {{ $community->category }}
                    </span>
                    <span class="inline-flex items-center gap-1 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-ink backdrop-blur">
                        <svg class="size-3"><use href="#i-pin" /></svg>
                        {{ $community->city->name ?? 'Unknown City' }}
                    </span>
                </div>
                <h1 class="mt-3 font-display text-4xl font-extrabold leading-tight tracking-[-0.03em] sm:text-5xl">
                    {{ $community->name }}
                </h1>
                <p class="mt-2 max-w-[640px] text-sm text-white/85 sm:text-base">
                    {{ $community->description }}
                </p>
            </div>
        </section>
        <!-- MAIN CONTENT -->
        <div class="mt-6 grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_350px]">
            <div class="space-y-6">
                <!-- ABOUT COMMUNITY -->
                <section class="rounded-[32px] border border-line bg-white p-8">

                    <h2 class="font-display text-xl font-bold tracking-[-0.02em]">
                        About the community
                    </h2>

                    <p class="mt-4 leading-[1.7] text-ink/70">
                        {{ $community->description }}
                    </p>

                    <div class="mt-6 grid gap-3 sm:grid-cols-3">

                        <!-- MEMBERS -->
                        <div class="rounded-2xl bg-paper px-5 py-4">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-muted">
                                Members
                            </p>

                            <p class="mt-1.5 font-display text-lg font-bold">
                                {{ number_format($community->members) }}
                            </p>
                        </div>

                        <!-- CATEGORY -->
                        <div class="rounded-2xl bg-paper px-5 py-4">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-muted">
                                Category
                            </p>

                            <p class="mt-1.5 font-display text-lg font-bold">
                                {{ $community->category }}
                            </p>
                        </div>

                        <!-- SESSIONS PER WEEK -->
                        <div class="rounded-2xl bg-paper px-5 py-4">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-muted">
                                Sessions / Week
                            </p>

                            <p class="mt-1.5 font-display text-lg font-bold">
                                {{ $community->schedules->count() }}
                            </p>
                        </div>

                    </div>
                </section>
                <!-- REGULAR SCHEDULE -->
                <section class="rounded-[32px] border border-line bg-white p-8">

                    <h2 class="flex items-center gap-2.5 font-display text-xl font-bold tracking-[-0.02em]">

                        <span class="text-brand">
                            <svg class="size-5"><use href="#i-calendar" /></svg>
                        </span>

                        Regular schedule

                    </h2>

                    <ul class="mt-5 space-y-3">

                        @forelse ($community->schedules as $schedule)

                            <li class="flex items-center gap-4 rounded-2xl border border-line bg-white p-3.5">

                                <!-- DAY -->
                                <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-ink text-sm font-bold text-white">
                                    {{ substr($schedule->day, 0, 3) }}
                                </span>

                                <!-- DESCRIPTION -->
                                <div class="min-w-0 flex-1">

                                    <p class="font-display font-bold leading-6">
                                        {{ $schedule->day }}
                                    </p>

                                    <p class="text-sm text-muted">
                                        Regular community session
                                    </p>

                                </div>

                                <!-- TIME -->
                                <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-brand-tint px-3 py-1.5 text-sm font-bold text-brand-dark">
                                    <svg class="size-3.5"><use href="#i-clock" /></svg>
                                    {{ \Carbon\Carbon::parse($schedule->time)->format('H:i') }} WIB
                                </span>
                            </li>
                        @empty
                            <li class="rounded-2xl bg-paper p-5 text-sm text-muted">
                                No schedule information available yet.
                            </li>
                        @endforelse
                    </ul>
                </section>
                <!-- UPCOMING EVENTS -->
                <section class="rounded-[32px] border border-line bg-white p-8">
                    <h2 class="font-display text-xl font-bold tracking-[-0.02em]">
                        Upcoming events in {{ $community->city->name ?? 'this city' }}
                    </h2>
                    @forelse ($upcomingEvents as $event)
                        <a
                            href="{{ route('user.events.show', $event->id) }}"
                            class="group mt-5 flex items-center gap-4 rounded-2xl bg-paper p-3 pr-5 transition hover:bg-brand-tint/60">
                            <span class="flex w-[54px] shrink-0 flex-col items-center rounded-xl bg-white py-1.5 shadow-sm">
                                <span class="text-[10px] font-bold leading-4 tracking-[0.1em] text-brand">
                                    {{ $event->event_date->format('M') }}
                                </span>
                                <span class="font-display text-2xl font-extrabold leading-6">
                                    {{ $event->event_date->format('d') }}
                                </span>
                                <span class="text-[10px] leading-4 text-muted">
                                    {{ $event->event_date->format('D') }}
                                </span>
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block font-display font-bold">
                                    {{ $event->name }}
                                </span>
                                <span class="block truncate text-sm text-muted">
                                    {{ $event->venue ?? $event->location ?? 'Location not available' }}
                                </span>
                            </span>
                            <span class="text-ink/50 transition group-hover:text-ink">
                                <svg class="size-[18px]"><use href="#i-external" /></svg>
                            </span>
                        </a>
                    @empty
                        <div class="mt-5 rounded-2xl bg-paper p-5 text-center">
                            <p class="text-sm text-muted">
                                No upcoming events available in this city yet.
                            </p>
                        </div>
                    @endforelse
                </section>
            </div>
            <!-- SIDEBAR -->
            <aside class="space-y-5">
                <!-- MEETING LOCATION & CONTACT -->
                <div class="rounded-[32px] border border-line bg-white p-6">
                    <p class="text-[11px] font-bold uppercase tracking-[0.1em] text-muted">
                        Meeting location
                    </p>
                    <div class="mt-3 flex gap-2.5">
                        <span class="mt-0.5 text-brand">
                            <svg class="size-4"><use href="#i-pin" /></svg>
                        </span>
                        <p class="font-medium leading-6">
                            {{ $community->location ?: 'Location not provided' }}
                        </p>
                    </div>
                    <p class="mt-1 pl-[26px] text-sm text-muted">
                        {{ $community->city->name ?? 'Unknown City' }}
                    </p>
                    <hr class="my-5 border-line" />
                    <!-- CONTACT -->
                    <p class="text-[11px] font-bold uppercase tracking-[0.1em] text-muted">
                        Get in touch
                    </p>
                    @if ($community->whatsapp_url)
                        <a
                            href="{{ $community->whatsapp_url }}"
                            target="_blank"
                            rel="noopener"
                            class="btn-primary mt-3 h-12 w-full">
                            <svg class="size-4"><use href="#i-message" /></svg>
                            Join via WhatsApp
                        </a>
                    @else
                        <div class="mt-3 flex h-12 w-full items-center justify-center rounded-full bg-paper text-sm font-semibold text-muted">
                            WhatsApp link unavailable
                        </div>
                    @endif
                    @if ($community->instagram_url)
                        <a
                            href="{{ $community->instagram_url }}"
                            target="_blank"
                            rel="noopener"
                            class="btn-outline mt-3 h-12 w-full gap-2">
                            <svg class="size-4"><use href="#i-camera" /></svg>
                            Instagram
                        </a>
                    @endif
                    <p class="mt-3 text-center text-xs leading-5 text-muted">
                        Connect with the community through their contact links.
                    </p>
                </div>
                <!-- BACK BUTTON -->
                <a
                    href="{{ route('user.communities') }}"
                    class="flex items-center justify-center gap-2 text-sm font-semibold text-ink/70 transition hover:text-ink">
                    <svg class="size-4"><use href="#i-back" /></svg>
                    Back to Communities
                </a>
            </aside>
        </div>
        <!-- RELATED COMMUNITIES -->
        <section class="mt-12">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-2xl font-bold tracking-[-0.02em]">
                    You might also like
                </h2>
                <a
                    href="{{ route('user.communities') }}"
                    class="inline-flex items-center gap-2 text-sm font-semibold transition hover:text-brand-dark">
                    <svg class="size-4"><use href="#i-users" /></svg>
                    All communities
                </a>
            </div>
            <div class="mt-5 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($relatedCommunities as $related)
                    <article class="community-card flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl">
                        <!-- IMAGE -->
                        <a
                            href="{{ route('user.communities.show', $related->id) }}"
                            class="relative block h-[182px] bg-gradient-to-br from-slate-700 to-neutral-950">
                            @if ($related->image)
                                <img
                                    src="{{ asset('storage/' . $related->image) }}"
                                    alt="{{ $related->name }}"
                                    class="absolute inset-0 h-full w-full object-cover">
                            @endif
                            <span class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold backdrop-blur">
                                <svg class="size-3"><use href="#i-pin" /></svg>
                                {{ $related->city->name ?? 'Unknown City' }}
                            </span>
                        </a>
                        <!-- CARD CONTENT -->
                        <div class="flex flex-1 flex-col p-5">
                            <p class="text-xs font-bold uppercase tracking-[0.05em] text-brand">
                                {{ $related->category }}
                            </p>
                            <h3 class="mt-1.5 font-display text-lg font-bold leading-7 tracking-[-0.02em]">
                                {{ $related->name }}
                            </h3>
                            <p class="mt-2 line-clamp-2 text-sm leading-[22.75px] text-muted">
                                {{ $related->description }}
                            </p>
                            <div class="mt-auto flex items-center justify-end gap-2 pt-5">
                                <a
                                    href="{{ route('user.communities.show', $related->id) }}"
                                    class="inline-flex h-9 items-center gap-2 rounded-full border border-line bg-white px-4 text-sm font-semibold transition hover:border-ink/30">
                                    View Details
                                    <svg class="size-3.5"><use href="#i-arrow" /></svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl bg-white p-6 text-center text-sm text-muted">
                        No related communities available yet.
                    </div>
                @endforelse
            </div>
        </section>
    </div>
</main>
@endsection
