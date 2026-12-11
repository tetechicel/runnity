<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Runnity — Find Your Running Community</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@700;800&display=swap"
        rel="stylesheet"
    />

    <link rel="stylesheet" href="{{ asset('assets/css/utilities.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/components-home.css') }}" />
</head>

<body class="bg-paper font-sans text-ink antialiased">

    <!-- ============ SVG SPRITE ============ -->
    <svg xmlns="http://www.w3.org/2000/svg" class="hidden" aria-hidden="true">
        <symbol id="i-logo" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M7 5c4 0 5 3 5 6s1 5 5 6" />
            <path d="M5 12h3" />
            <path d="M16 12h3" />
        </symbol>

        <symbol id="i-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12h14" />
            <path d="m12 5 7 7-7 7" />
        </symbol>

        <symbol id="i-pin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
            <circle cx="12" cy="10" r="3" />
        </symbol>

        <symbol id="i-users" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
        </symbol>

        <symbol id="i-ticket" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" />
            <path d="M13 5v2" />
            <path d="M13 17v2" />
            <path d="M13 11v2" />
        </symbol>

        <symbol id="i-flame" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z" />
        </symbol>

        <symbol id="i-compass" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10" />
            <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76" />
        </symbol>

        <symbol id="i-calendar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M8 2v4" />
            <path d="M16 2v4" />
            <rect width="18" height="18" x="3" y="4" rx="2" />
            <path d="M3 10h18" />
            <path d="m9 16 2 2 4-4" />
        </symbol>

        <symbol id="i-quote" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z" />
            <path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z" />
        </symbol>

        <symbol id="i-star" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round">
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
        </symbol>
    </svg>


    <!-- ============ NAVBAR ============ -->
    <header class="sticky top-0 z-50 border-b border-transparent bg-paper/90 backdrop-blur">
        <nav class="mx-auto flex h-[72px] max-w-[1280px] items-center justify-between px-8">

            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="grid size-9 place-items-center rounded-xl bg-brand text-white">
                    <svg class="size-5"><use href="#i-logo" /></svg>
                </span>
                <span class="font-display text-xl font-extrabold tracking-[-0.025em]">Runnity</span>
            </a>

            <div class="hidden items-center gap-1 md:flex">
                <a href="#home" data-section-link="home"
                    class="rounded-full px-4 py-2 text-sm font-semibold text-ink/70 transition hover:text-ink">
                    Home
                </a>

                <a href="#communities" data-section-link="communities"
                    class="rounded-full px-4 py-2 text-sm font-semibold text-ink/70 transition hover:text-ink">
                    Communities
                </a>

                <a href="#events" data-section-link="events"
                    class="rounded-full px-4 py-2 text-sm font-semibold text-ink/70 transition hover:text-ink">
                    Events
                </a>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('login') }}" class="rounded-full px-4 py-2 text-sm font-semibold text-ink transition hover:text-brand">
                    Login
                </a>

                <a href="{{ route('register') }}" class="btn btn-sm btn-primary">
                    Get Started
                </a>
            </div>

        </nav>
    </header>


    <main>

        <!-- ============ HERO ============ -->
        <section id="home">
            <div class="mx-auto grid max-w-[1280px] items-center gap-12 px-8 pb-24 pt-14 lg:grid-cols-[1.05fr_1fr] lg:pb-28">

                <!-- left -->
                <div>
                    <div class="inline-flex items-center gap-1 rounded-full bg-brand-tint py-1.5 pl-1.5 pr-3">
                        <span class="rounded-full bg-brand px-2 py-0.5 text-[10px] font-semibold text-white">
                            NEW
                        </span>

                        <span class="text-xs font-semibold text-brand-dark">
                            Register for events right inside Runnity
                        </span>
                    </div>

                    <h1 class="mt-7 font-display text-[56px] font-extrabold leading-[0.95] tracking-[-0.04em] sm:text-7xl lg:text-[84px]">
                        Find Your Running Community<span class="text-brand">.</span>
                    </h1>

                    <p class="mt-6 max-w-[512px] text-lg leading-[1.625] text-ink/65">
                        Discover running communities, join exciting events, and build your running consistency with Runnity.
                    </p>

                    <div class="mt-9 flex flex-wrap gap-3">
                        <a href="{{ route('register') }}" class="btn btn-lg btn-primary">
                            Get Started
                            <svg class="size-4"><use href="#i-arrow" /></svg>
                        </a>

                        <a href="#communities" class="btn btn-lg btn-dark">
                            Explore Communities
                        </a>

                        <a href="#events" class="btn btn-lg btn-outline">
                            Explore Events
                        </a>
                    </div>

                    <div class="mt-10 flex items-center gap-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center gap-0.5">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg class="size-3.5 {{ $i <= round($averageRating) ? 'text-brand' : 'text-[#e3e1dc]' }}">
                                            <use href="#i-star" />
                                        </svg>
                                    @endfor
                                </span>

                                <span class="text-sm font-bold">
                                    {{ number_format($averageRating, 1) }}
                                </span>
                            </div>

                            <p class="text-sm text-muted">
                                Rated by {{ $totalRatings }} runners
                            </p>
                        </div>
                    </div>
                </div>


                <!-- right -->
                <div class="relative mx-auto w-full max-w-[570px] lg:mx-0">

                    <div class="relative h-[520px] overflow-hidden rounded-[36px] sm:h-[620px] lg:h-[712px]">
                        <img
                            src="{{ asset('images/hero.jpg') }}"
                            alt="Runnity running community"
                            class="absolute inset-0 h-full w-full object-cover"
                        >

                        <div class="absolute inset-0 bg-gradient-to-t from-ink/70 via-transparent via-50% to-transparent"></div>

                        <div class="absolute inset-x-6 bottom-6">
                            <p class="text-xs font-semibold uppercase tracking-[0.1em] text-white/70">
                                Running together in
                            </p>

                            <p class="mt-1 font-display text-xl font-bold leading-7 text-white">
                                {{ $communityCities->isNotEmpty() ? $communityCities->join(' · ') : 'Discover running communities across Indonesia' }}
                            </p>
                        </div>
                    </div>


                    <!-- next event card -->
                    @if ($nextEvent)
                        <a href="{{ route('login') }}"
                            class="absolute -top-4 left-4 w-64 rounded-3xl border border-line bg-white p-4 shadow-[0_24px_25px_-12px_rgba(0,0,0,0.35)] lg:-left-8">

                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-[0.05em] text-brand">
                                    Next event
                                </span>

                                <svg class="size-4 text-ink/60"><use href="#i-ticket" /></svg>
                            </div>

                            <p id="hero-event-name" class="mt-1 font-display text-base font-bold">
                                {{ $nextEvent->name }}
                            </p>

                            <p id="hero-event-date" class="mt-1 text-xs text-muted">
                                {{ $nextEvent->event_date->format('d M Y') }}
                            </p>

                            <div class="mt-3 grid grid-cols-4 gap-1.5">
                                <div class="countdown-cell bg-paper">
                                    <span class="font-display text-lg font-extrabold leading-7" data-countdown-days>00</span>
                                    <span class="text-[10px] font-semibold uppercase tracking-[0.05em] text-muted">Days</span>
                                </div>

                                <div class="countdown-cell bg-paper">
                                    <span class="font-display text-lg font-extrabold leading-7" data-countdown-hours>00</span>
                                    <span class="text-[10px] font-semibold uppercase tracking-[0.05em] text-muted">Hours</span>
                                </div>

                                <div class="countdown-cell bg-paper">
                                    <span class="font-display text-lg font-extrabold leading-7" data-countdown-minutes>00</span>
                                    <span class="text-[10px] font-semibold uppercase tracking-[0.05em] text-muted">Min</span>
                                </div>

                                <div class="countdown-cell bg-paper">
                                    <span class="font-display text-lg font-extrabold leading-7" data-countdown-seconds>00</span>
                                    <span class="text-[10px] font-semibold uppercase tracking-[0.05em] text-muted">Sec</span>
                                </div>
                            </div>
                        </a>
                    @else
                        <div class="absolute -top-4 left-4 w-64 rounded-3xl border border-line bg-white p-4 shadow-xl lg:-left-8">
                            <p class="text-xs font-bold uppercase tracking-[0.05em] text-brand">
                                Next event
                            </p>

                            <p class="mt-2 text-sm text-muted">
                                No upcoming events at the moment.
                            </p>
                        </div>
                    @endif

                </div>
            </div>


            <!-- stats -->
            <div class="mx-auto max-w-[1280px] px-8">
                <div class="grid grid-cols-2 gap-px overflow-hidden rounded-3xl border border-line bg-line lg:grid-cols-4">

                    <div class="bg-white p-6">
                        <p class="font-display text-[30px] font-extrabold leading-9">
                            {{ $totalCommunities }}
                        </p>
                        <p class="mt-1 text-sm text-muted">Running communities</p>
                    </div>

                    <div class="bg-white p-6">
                        <p class="font-display text-[30px] font-extrabold leading-9">
                            {{ $totalCities }}
                        </p>
                        <p class="mt-1 text-sm text-muted">Indonesian cities</p>
                    </div>

                    <div class="bg-white p-6">
                        <p class="font-display text-[30px] font-extrabold leading-9">
                            {{ $totalEvents }}
                        </p>
                        <p class="mt-1 text-sm text-muted">Upcoming events</p>
                    </div>

                    <div class="bg-white p-6">
                        <p class="font-display text-[30px] font-extrabold leading-9">
                            {{ number_format($averageRating, 1) }}
                        </p>
                        <p class="mt-1 text-sm text-muted">Average website rating</p>
                    </div>

                </div>
            </div>
        </section>



        <!-- ============ FEATURED COMMUNITIES ============ -->
        <section id="communities" class="mx-auto max-w-[1280px] px-8 py-24">

            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="max-w-[576px]">
                    <p class="eyebrow">Featured communities</p>

                    <h2 class="h2 mt-3">
                        Run with people who get it.
                    </h2>

                    <p class="mt-3 text-base leading-6 text-muted">
                        From sunrise heritage runs to weekend long runs — there's a crew for every pace.
                    </p>
                </div>

                <a href="{{ route('login') }}" class="section-link">
                    Explore communities
                    <svg class="size-4"><use href="#i-arrow" /></svg>
                </a>
            </div>


            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">

                @php
                    $gradients = [
                        'from-stone-300 to-stone-500',
                        'from-emerald-900 to-neutral-900',
                        'from-amber-400 to-stone-700',
                    ];
                @endphp

                @forelse ($featuredCommunities as $community)

                    <article class="group flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl">

                        <div class="relative h-[242px] overflow-hidden bg-gradient-to-br {{ $gradients[$loop->index % count($gradients)] }}">

                            @if ($community->image)
                                <img
                                    src="{{ asset('storage/' . $community->image) }}"
                                    alt="{{ $community->name }}"
                                    class="absolute inset-0 h-full w-full object-cover"
                                >
                            @endif

                            <span class="absolute left-3 top-3 z-10 inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold backdrop-blur">
                                <svg class="size-3"><use href="#i-pin" /></svg>
                                {{ $community->city->name ?? 'Unknown city' }}
                            </span>

                        </div>

                        <div class="flex flex-1 flex-col p-5">

                            <p class="text-xs font-bold uppercase tracking-[0.05em] text-brand">
                                {{ $community->category }}
                            </p>

                            <h3 class="mt-1.5 font-display text-lg font-bold leading-7 tracking-[-0.02em]">
                                {{ $community->name }}
                            </h3>

                            <p class="mt-2 text-sm leading-[22.75px] text-muted">
                                {{ $community->short_description ?: $community->description }}
                            </p>

                            <div class="mt-auto flex items-center justify-between pt-5">

                                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-ink/60">
                                    <svg class="size-3.5"><use href="#i-users" /></svg>
                                    {{ number_format($community->members, 0, ',', '.') }} members
                                </span>

                                <a href="{{ route('login') }}" class="btn btn-sm btn-outline">
                                    View Details
                                    <svg class="size-3.5"><use href="#i-arrow" /></svg>
                                </a>

                            </div>
                        </div>
                    </article>

                @empty

                    <div class="col-span-full rounded-3xl border border-line bg-white py-12 text-center">
                        <p class="font-display text-lg font-bold">
                            No communities yet
                        </p>
                        <p class="mt-2 text-sm text-muted">
                            Running communities will appear here.
                        </p>
                    </div>

                @endforelse

            </div>
        </section>



        <!-- ============ UPCOMING EVENTS ============ -->
        <section id="events" class="bg-white">
            <div class="mx-auto max-w-[1280px] px-8 py-24">

                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="eyebrow">Upcoming events</p>
                        <h2 class="h2 mt-3">Your next start line.</h2>
                    </div>

                    <a href="{{ route('login') }}" class="section-link">
                        Explore events
                        <svg class="size-4"><use href="#i-arrow" /></svg>
                    </a>
                </div>

                <div class="mt-10 grid gap-6 lg:grid-cols-[1.15fr_1fr]">

                    <!-- FEATURED EVENT -->
                    @if ($nextEvent)

                        <a
                            href="{{ route('login') }}"
                            class="relative flex min-h-[420px] flex-col justify-end overflow-hidden rounded-[32px] bg-gradient-to-br from-stone-500 to-ink p-7"
                        >

                            <!-- EVENT POSTER -->
                            <img
                                id="featured-event-poster"
                                src="{{ $nextEvent->poster ? asset('storage/' . $nextEvent->poster) : '' }}"
                                alt="{{ $nextEvent->name }}"
                                class="absolute inset-0 z-0 h-full w-full object-cover"
                                style="{{ $nextEvent->poster ? '' : 'display: none;' }}"
                            >

                            <!-- GRADIENT -->
                            <div class="absolute inset-0 z-10 bg-gradient-to-t from-ink via-ink/40 via-50% to-transparent"></div>

                            <!-- CONTENT -->
                            <div class="relative z-20">

                                <span class="mb-4 inline-flex rounded-full bg-brand-tint px-2.5 py-1 text-xs font-semibold text-brand-dark">
                                    Featured
                                </span>

                                <h3
                                    id="featured-event-name"
                                    class="font-display text-[30px] font-extrabold leading-9 tracking-[-0.02em] text-white"
                                >
                                    {{ $nextEvent->name }}
                                </h3>

                                <p
                                    id="featured-event-location"
                                    class="mt-2 flex items-center gap-1.5 text-sm text-white/75"
                                >
                                    <svg class="size-4"><use href="#i-pin" /></svg>
                                    {{ $nextEvent->location }}
                                </p>

                                <p
                                    id="featured-event-date"
                                    class="mt-1 text-sm text-white/75"
                                >
                                    {{ $nextEvent->event_date->format('l, d F Y · H:i') }}
                                </p>

                                <!-- COUNTDOWN -->
                                <div
                                    class="mt-6 grid max-w-[384px] grid-cols-4 gap-1.5 text-center"
                                    data-countdown-container
                                >

                                    <div class="countdown-cell bg-white/[0.12] backdrop-blur">
                                        <span class="font-display text-lg font-extrabold leading-7 text-white" data-featured-days>00</span>
                                        <span class="text-[10px] font-semibold uppercase tracking-[0.05em] text-white/70">Days</span>
                                    </div>

                                    <div class="countdown-cell bg-white/[0.12] backdrop-blur">
                                        <span class="font-display text-lg font-extrabold leading-7 text-white" data-featured-hours>00</span>
                                        <span class="text-[10px] font-semibold uppercase tracking-[0.05em] text-white/70">Hours</span>
                                    </div>

                                    <div class="countdown-cell bg-white/[0.12] backdrop-blur">
                                        <span class="font-display text-lg font-extrabold leading-7 text-white" data-featured-minutes>00</span>
                                        <span class="text-[10px] font-semibold uppercase tracking-[0.05em] text-white/70">Min</span>
                                    </div>

                                    <div class="countdown-cell bg-white/[0.12] backdrop-blur">
                                        <span class="font-display text-lg font-extrabold leading-7 text-white" data-featured-seconds>00</span>
                                        <span class="text-[10px] font-semibold uppercase tracking-[0.05em] text-white/70">Sec</span>
                                    </div>

                                </div>
                            </div>

                        </a>

                    @else

                        <!-- NO UPCOMING EVENT -->
                        <div class="flex min-h-[420px] flex-col items-center justify-center rounded-[32px] bg-gradient-to-br from-stone-500 to-ink p-7 text-center">

                            <svg class="size-10 text-white">
                                <use href="#i-calendar" />
                            </svg>

                            <h3 class="mt-4 font-display text-2xl font-bold text-white">
                                No upcoming events
                            </h3>

                            <p class="mt-2 text-sm text-white/70">
                                Check back later for new running events.
                            </p>

                        </div>

                    @endif


                    <!-- EVENT LIST -->
                    <div class="flex flex-col gap-3">

                        @forelse ($upcomingEvents->skip(1)->take(2) as $event)

                            <div class="flex items-center gap-4 rounded-3xl border border-line bg-paper py-3 pl-3 pr-4">

                                <!-- EVENT POSTER -->
                                <div class="h-16 w-16 shrink-0 overflow-hidden rounded-2xl bg-white">

                                    @if ($event->poster)

                                        <img
                                            src="{{ asset('storage/' . $event->poster) }}"
                                            alt="{{ $event->name }}"
                                            class="h-full w-full object-cover"
                                        >

                                    @else

                                        <div class="flex h-full flex-col items-center justify-center">
                                            <span class="text-[10px] font-bold uppercase leading-[15px] tracking-[0.1em] text-brand">
                                                {{ $event->event_date->format('M') }}
                                            </span>

                                            <span class="font-display text-2xl font-extrabold leading-6">
                                                {{ $event->event_date->format('d') }}
                                            </span>

                                            <span class="mt-0.5 text-[10px] font-medium leading-[15px] text-muted">
                                                {{ $event->event_date->format('D') }}
                                            </span>
                                        </div>

                                    @endif

                                </div>

                                <!-- EVENT INFORMATION -->
                                <div class="min-w-0 flex-1">

                                    <p class="truncate font-display text-base font-bold leading-6">
                                        {{ $event->name }}
                                    </p>

                                    <p class="text-sm leading-5 text-muted">
                                        {{ $event->location }} · {{ $event->event_date->format('H:i') }}
                                    </p>

                                    <span class="mt-1.5 inline-flex items-center gap-1 rounded-full bg-brand-tint px-2.5 py-1 text-xs font-semibold text-brand-dark">
                                        <span class="size-1.5 rounded-full bg-brand"></span>
                                        Upcoming
                                    </span>

                                </div>

                                <!-- VIEW EVENT -->
                                <a href="{{ route('login') }}" class="btn btn-sm btn-outline">
                                    View Event
                                </a>

                            </div>

                        @empty

                            <div class="flex flex-1 items-center justify-center rounded-3xl border border-line bg-paper p-8 text-center">
                                <p class="text-sm text-muted">
                                    {{ $nextEvent ? 'No other upcoming events available.' : 'There are currently no upcoming events.' }}
                                </p>
                            </div>

                        @endforelse

                    </div>

                </div>
            </div>
        </section>



        <!-- ============ ABOUT ============ -->
        <section class="mx-auto grid max-w-[1280px] items-center gap-12 px-8 py-24 lg:grid-cols-2">

            <div class="relative">
                <div class="relative h-[360px] overflow-hidden rounded-[32px] sm:h-[467px]">
                    <img
                        src="{{ asset('images/about.jpg') }}"
                        alt="Runners in the Runnity community"
                        class="h-full w-full object-cover"
                    >
                </div>

                <div class="absolute -bottom-6 left-10 rounded-2xl bg-brand p-5 shadow-[0_20px_12px_-8px_rgba(0,0,0,0.25)]">
                    <p class="font-display text-[30px] font-extrabold leading-9 text-white">
                        {{ number_format($totalMembers, 0, ',', '.') }}+
                    </p>

                    <p class="text-sm text-white/85">
                        runners in our communities
                    </p>
                </div>
            </div>


            <div>
                <p class="eyebrow">About Runnity</p>

                <h2 class="h2 mt-3">
                    Built for every kind of runner.
                </h2>

                <p class="mt-4 text-base leading-[26px] text-ink/65">
                    Runnity started with a simple question: why is it so hard to find people to run with? We bring Indonesia's running clubs, events and your own training plan into one place — so you spend less time searching and more time running.
                </p>

                <ol class="mt-8 space-y-4">

                    <li class="flex gap-4">
                        <span class="grid size-9 shrink-0 place-items-center rounded-full bg-ink font-display text-sm font-bold text-white">
                            1
                        </span>

                        <div>
                            <p class="font-display text-base font-bold leading-6">
                                Beginner runners
                            </p>

                            <p class="text-sm leading-5 text-muted">
                                Find beginner-friendly groups and plan your first 3K with confidence.
                            </p>
                        </div>
                    </li>

                    <li class="flex gap-4">
                        <span class="grid size-9 shrink-0 place-items-center rounded-full bg-ink font-display text-sm font-bold text-white">
                            2
                        </span>

                        <div>
                            <p class="font-display text-base font-bold leading-6">
                                Casual runners
                            </p>

                            <p class="text-sm leading-5 text-muted">
                                Join social runs and fun events that fit around work and family.
                            </p>
                        </div>
                    </li>

                    <li class="flex gap-4">
                        <span class="grid size-9 shrink-0 place-items-center rounded-full bg-ink font-display text-sm font-bold text-white">
                            3
                        </span>

                        <div>
                            <p class="font-display text-base font-bold leading-6">
                                Experienced runners
                            </p>

                            <p class="text-sm leading-5 text-muted">
                                Track consistency, chase streaks and sign up for your next race.
                            </p>
                        </div>
                    </li>

                </ol>
            </div>
        </section>



        <!-- ============ WHY RUNNITY ============ -->
        <section class="bg-ink">
            <div class="mx-auto max-w-[1280px] px-8 py-24">

                <div class="max-w-[576px]">
                    <p class="eyebrow">Why Runnity</p>

                    <h2 class="h2 mt-3 text-white">
                        Everything you need to keep showing up.
                    </h2>
                </div>


                <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

                    <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6">
                        <span class="grid size-12 place-items-center rounded-2xl bg-brand text-white">
                            <svg class="size-5"><use href="#i-compass" /></svg>
                        </span>

                        <h3 class="mt-6 font-display text-lg font-bold leading-7 tracking-[-0.02em] text-white">
                            Discover by city
                        </h3>

                        <p class="mt-2 text-sm leading-[22.75px] text-white/60">
                            Search and filter communities across Indonesian cities in seconds.
                        </p>
                    </div>


                    <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6">
                        <span class="grid size-12 place-items-center rounded-2xl bg-brand text-white">
                            <svg class="size-5"><use href="#i-ticket" /></svg>
                        </span>

                        <h3 class="mt-6 font-display text-lg font-bold leading-7 tracking-[-0.02em] text-white">
                            Register in-app
                        </h3>

                        <p class="mt-2 text-sm leading-[22.75px] text-white/60">
                            Sign up for events directly in Runnity — no hopping between websites.
                        </p>
                    </div>


                    <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6">
                        <span class="grid size-12 place-items-center rounded-2xl bg-brand text-white">
                            <svg class="size-5"><use href="#i-calendar" /></svg>
                        </span>

                        <h3 class="mt-6 font-display text-lg font-bold leading-7 tracking-[-0.02em] text-white">
                            Plan your training
                        </h3>

                        <p class="mt-2 text-sm leading-[22.75px] text-white/60">
                            Create, edit and complete training sessions in a simple schedule.
                        </p>
                    </div>


                    <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6">
                        <span class="grid size-12 place-items-center rounded-2xl bg-brand text-white">
                            <svg class="size-5"><use href="#i-flame" /></svg>
                        </span>

                        <h3 class="mt-6 font-display text-lg font-bold leading-7 tracking-[-0.02em] text-white">
                            Build your streak
                        </h3>

                        <p class="mt-2 text-sm leading-[22.75px] text-white/60">
                            Mark sessions complete and watch your running streak grow.
                        </p>
                    </div>

                </div>
            </div>
        </section>



        <!-- ============ TESTIMONIALS ============ -->
        <section class="mx-auto max-w-[1280px] px-8 py-24">

            <p class="eyebrow">What runners say</p>

            <h2 class="h2 mt-3">
                Loved by our community.
            </h2>


            <div class="mt-10 grid gap-6 lg:grid-cols-[360px_1fr]">

                <!-- rating summary -->
                <div class="rounded-[32px] border border-line bg-white p-7">

                    <p class="font-display text-[60px] font-extrabold leading-[60px]">
                        {{ number_format($averageRating, 1) }}
                    </p>

                    <div class="mt-2">
                        <span class="inline-flex items-center gap-0.5">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg class="size-6 {{ $i <= round($averageRating) ? 'text-brand' : 'text-[#e3e1dc]' }}">
                                    <use href="#i-star" />
                                </svg>
                            @endfor
                        </span>
                    </div>

                    <p class="mt-2 text-sm text-muted">
                        Based on {{ $totalRatings }} ratings
                    </p>


                    <!-- rating distribution -->
                    <div class="mt-6 space-y-2" id="rating-bars">

                        @foreach (range(5, 1) as $rating)

                            @php
                                $count = $ratingDistribution[$rating] ?? 0;
                                $percentage = $totalRatings > 0 ? ($count / $totalRatings) * 100 : 0;
                            @endphp

                            <div class="flex items-center gap-3">

                                <span class="flex w-6 items-center gap-0.5 text-sm font-semibold">
                                    {{ $rating }}
                                    <svg class="size-3 text-brand"><use href="#i-star" /></svg>
                                </span>

                                <div class="h-2 flex-1 overflow-hidden rounded-full bg-paper">
                                    <div class="h-full rounded-full bg-brand" style="width: {{ $percentage }}%"></div>
                                </div>

                                <span class="w-6 text-right text-sm text-muted">
                                    {{ $count }}
                                </span>

                            </div>

                        @endforeach

                    </div>


                    <a href="{{ route('login') }}" class="btn btn-primary mt-7 h-11 w-full px-5 text-sm">
                        <svg class="size-4"><use href="#i-star" /></svg>
                        Rate Runnity
                    </a>

                    <p class="mt-3 text-center text-xs text-muted">
                        You'll be asked to log in first.
                    </p>

                </div>


                <!-- testimonials -->
                <div class="grid gap-4 md:grid-cols-3">

                    @forelse ($testimonials as $testimonial)

                        <figure class="flex flex-col rounded-[32px] border border-line bg-white p-6">

                            <svg class="size-6 text-brand">
                                <use href="#i-quote" />
                            </svg>

                            <blockquote class="mt-4 flex-1 text-base leading-[26px] text-ink/80">
                                {{ $testimonial->feedback }}
                            </blockquote>

                            <figcaption class="mt-6 flex items-center justify-between border-t border-line pt-4">

                                <span class="text-sm font-bold">
                                    {{ $testimonial->user->name ?? 'Runnity User' }}
                                </span>

                                <span class="inline-flex items-center gap-0.5">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg class="size-3.5 {{ $i <= $testimonial->rating ? 'text-brand' : 'text-[#e3e1dc]' }}">
                                            <use href="#i-star" />
                                        </svg>
                                    @endfor
                                </span>

                            </figcaption>
                        </figure>

                    @empty

                        <div class="col-span-full flex flex-col items-center justify-center rounded-[32px] border border-line bg-white p-10 text-center">
                            <svg class="size-8 text-brand"><use href="#i-quote" /></svg>

                            <p class="mt-4 font-display text-lg font-bold">
                                No testimonials yet
                            </p>

                            <p class="mt-2 text-sm text-muted">
                                Be the first to share your experience with Runnity!
                            </p>
                        </div>

                    @endforelse

                </div>
            </div>
        </section>



        <!-- ============ CTA ============ -->
        <section class="mx-auto max-w-[1280px] px-8 pb-24">

            <div class="relative overflow-hidden rounded-[36px] bg-brand">

                <div class="relative flex flex-col items-start justify-between gap-8 px-8 py-14 md:flex-row md:items-center md:px-14">

                    <div class="max-w-[576px]">
                        <h2 class="font-display text-4xl font-extrabold leading-none tracking-[-0.02em] text-white md:text-5xl">
                            Ready for your next run?
                        </h2>

                        <p class="mt-3 text-base leading-6 text-white/85">
                            Create a free account to register for events, plan your training and build your streak.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-3">

                        <a href="{{ route('register') }}" class="btn btn-lg btn-dark">
                            Get Started
                            <svg class="size-4"><use href="#i-arrow" /></svg>
                        </a>

                        <a href="{{ route('login') }}" class="btn btn-lg bg-white text-ink hover:bg-paper">
                            <svg class="size-4"><use href="#i-users" /></svg>
                            Login
                        </a>

                    </div>
                </div>
            </div>
        </section>

    </main>



    <!-- ============ FOOTER ============ -->
    <footer class="bg-ink">

        <div class="mx-auto grid max-w-[1280px] gap-10 px-8 py-14 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1fr]">

            <div>
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">

                    <span class="grid size-9 place-items-center rounded-xl bg-brand text-white">
                        <svg class="size-5"><use href="#i-logo" /></svg>
                    </span>

                    <span class="font-display text-xl font-extrabold tracking-[-0.025em] text-white">
                        Runnity
                    </span>
                </a>

                <p class="mt-4 max-w-[320px] text-sm leading-[22.75px] text-white/60">
                    The home of Indonesia's running communities. Discover clubs, join events and build a habit that sticks.
                </p>
            </div>


            <div>
                <p class="font-display text-sm font-bold text-white">
                    Explore
                </p>

                <ul class="mt-3 space-y-3 text-sm text-white/60">
                    <li>
                        <a href="#communities" class="transition hover:text-white">
                            Communities
                        </a>
                    </li>

                    <li>
                        <a href="#events" class="transition hover:text-white">
                            Events
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('home') }}" class="transition hover:text-white">
                            Home
                        </a>
                    </li>
                </ul>
            </div>


            <div>
                <p class="font-display text-sm font-bold text-white">
                    Account
                </p>

                <ul class="mt-3 space-y-3 text-sm text-white/60">
                    <li>
                        <a href="{{ route('login') }}" class="transition hover:text-white">
                            Login
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('register') }}" class="transition hover:text-white">
                            Create account
                        </a>
                    </li>
                </ul>
            </div>


            <div>
                <p class="font-display text-sm font-bold text-white">
                    Feedback
                </p>

                <ul class="mt-3 space-y-3 text-sm">
                    <li>
                        <a href="{{ route('login') }}" class="text-white/60 transition hover:text-white">
                            Rate Runnity
                        </a>
                    </li>

                    <li class="text-white/40">
                        Jakarta, Indonesia
                    </li>
                </ul>
            </div>

        </div>


        <div class="border-t border-white/10">
            <div class="mx-auto flex max-w-[1280px] flex-col justify-between gap-2 px-8 py-6 text-xs text-white/40 sm:flex-row">
                <p>© {{ date('Y') }} Runnity. University final project prototype.</p>
                <p>Run together, grow together.</p>
            </div>
        </div>

    </footer>



        <!-- ============ COUNTDOWN SCRIPT ============ -->

        @php
            $upcomingEventsForJs = $upcomingEvents->map(function ($event) {
                return [
                    'name' => $event->name,
                    'location' => $event->location,
                    // Kirim epoch milliseconds agar browser tidak menafsirkan ulang timezone.
                    'date' => $event->event_date->getTimestamp() * 1000,
                    'dateFormatted' => $event->event_date->format('d M Y'),
                    'fullDate' => $event->event_date->format('l, d F Y · H:i'),
                    'poster' => $event->poster,
                ];
            })->values()->all();
        @endphp

        <script>
            const upcomingEvents = @json($upcomingEventsForJs);

            let currentEventIndex = 0;

        function updateCountdown() {
            const now = new Date().getTime();

            // Lewati event yang waktu mulainya sudah terlewati
            while (
                currentEventIndex < upcomingEvents.length &&
                Number(upcomingEvents[currentEventIndex].date) <= now
            ) {
                currentEventIndex++;
            }

            // Jika tidak ada event berikutnya
            if (currentEventIndex >= upcomingEvents.length) {
                const countdownElements = document.querySelectorAll(
                    '[data-countdown-days], [data-countdown-hours], [data-countdown-minutes], [data-countdown-seconds], [data-featured-days], [data-featured-hours], [data-featured-minutes], [data-featured-seconds]'
                );

                countdownElements.forEach(element => {
                    element.textContent = '00';
                });

                const heroName = document.getElementById('hero-event-name');
                const heroDate = document.getElementById('hero-event-date');
                const featuredName = document.getElementById('featured-event-name');
                const featuredLocation = document.getElementById('featured-event-location');
                const featuredDate = document.getElementById('featured-event-date');
                const poster = document.getElementById('featured-event-poster');

                if (heroName) heroName.textContent = 'No upcoming events';
                if (heroDate) heroDate.textContent = '';

                if (featuredName) featuredName.textContent = 'No upcoming events';
                if (featuredLocation) featuredLocation.textContent = 'Check back later for new events.';
                if (featuredDate) featuredDate.textContent = '';

                if (poster) poster.style.display = 'none';

                return;
            }

            const event = upcomingEvents[currentEventIndex];

            const eventTime = Number(event.date);
            const distance = eventTime - now;

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            // Update kedua countdown
            const values = {
                '[data-countdown-days]': days,
                '[data-countdown-hours]': hours,
                '[data-countdown-minutes]': minutes,
                '[data-countdown-seconds]': seconds,

                '[data-featured-days]': days,
                '[data-featured-hours]': hours,
                '[data-featured-minutes]': minutes,
                '[data-featured-seconds]': seconds,
            };

            Object.entries(values).forEach(([selector, value]) => {
                document.querySelectorAll(selector).forEach(element => {
                    element.textContent = String(value).padStart(2, '0');
                });
            });

            // Update event di Hero
            const heroName = document.getElementById('hero-event-name');
            const heroDate = document.getElementById('hero-event-date');

            if (heroName) heroName.textContent = event.name;
            if (heroDate) heroDate.textContent = event.dateFormatted;

            // Update Featured Event
            const featuredName = document.getElementById('featured-event-name');
            const featuredLocation = document.getElementById('featured-event-location');
            const featuredDate = document.getElementById('featured-event-date');

            if (featuredName) featuredName.textContent = event.name;

            if (featuredLocation) {
                featuredLocation.innerHTML = '<svg class="size-4"><use href="#i-pin"></use></svg>';
                featuredLocation.append(document.createTextNode(' ' + (event.location || '-')));
            }

            if (featuredDate) featuredDate.textContent = event.fullDate;

            // Update poster Featured Event
            const poster = document.getElementById('featured-event-poster');

            if (poster) {
                if (event.poster) {
                    poster.src = '/storage/' + event.poster;
                    poster.alt = event.name;
                    poster.style.display = 'block';
                } else {
                    poster.style.display = 'none';
                }
            }
        }

        updateCountdown();
        setInterval(updateCountdown, 1000);
    </script>



    <!-- ============ NAVBAR ACTIVE SECTION ============ -->
    <script>
        const sectionLinks = document.querySelectorAll('[data-section-link]');
        const sections = document.querySelectorAll('#home, #communities, #events');

        const activeClass = [
            'rounded-full',
            'bg-ink',
            'px-4',
            'py-2',
            'text-sm',
            'font-semibold',
            'text-white'
        ];

        const inactiveClass = [
            'rounded-full',
            'px-4',
            'py-2',
            'text-sm',
            'font-semibold',
            'text-ink/70',
            'transition',
            'hover:text-ink'
        ];

        function setActiveLink(sectionId) {
            sectionLinks.forEach((link) => {
                const isActive = link.dataset.sectionLink === sectionId;

                link.classList.remove(...activeClass, ...inactiveClass);

                link.classList.add(...(isActive ? activeClass : inactiveClass));
            });
        }

        setActiveLink('home');

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    setActiveLink(entry.target.id);
                }
            });
        }, {
            rootMargin: '-40% 0px -50% 0px',
            threshold: 0
        });

        sections.forEach((section) => {
            observer.observe(section);
        });
    </script>

</body>
</html>
