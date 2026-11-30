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
    @stack('styles')
  </head>

  <body class="bg-paper font-sans text-ink antialiased">
    <!-- ============ SVG SPRITE ============ -->
    <svg xmlns="http://www.w3.org/2000/svg" class="hidden" aria-hidden="true">
      <symbol
        id="i-logo"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2.2"
        stroke-linecap="round"
        stroke-linejoin="round"
      >
        <path d="M7 5c4 0 5 3 5 6s1 5 5 6" />
        <path d="M5 12h3" />
        <path d="M16 12h3" />
      </symbol>
      <symbol
        id="i-arrow"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
      >
        <path d="M5 12h14" />
        <path d="m12 5 7 7-7 7" />
      </symbol>
      <symbol
        id="i-pin"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
      >
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
        <circle cx="12" cy="10" r="3" />
      </symbol>
      <symbol
        id="i-users"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
      >
        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
        <circle cx="9" cy="7" r="4" />
        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
      </symbol>
      <symbol
        id="i-user"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
      >
        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
        <circle cx="9" cy="7" r="4" />
        <path d="M19 8v6" />
        <path d="M22 11h-6" />
      </symbol>
      <symbol
        id="i-ticket"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
      >
        <path
          d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"
        />
        <path d="M13 5v2" />
        <path d="M13 17v2" />
        <path d="M13 11v2" />
      </symbol>
      <symbol
        id="i-flame"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
      >
        <path
          d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"
        />
      </symbol>
      <symbol
        id="i-compass"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
      >
        <circle cx="12" cy="12" r="10" />
        <polygon
          points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"
        />
      </symbol>
      <symbol
        id="i-calendar"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
      >
        <path d="M8 2v4" />
        <path d="M16 2v4" />
        <rect width="18" height="18" x="3" y="4" rx="2" />
        <path d="M3 10h18" />
        <path d="m9 16 2 2 4-4" />
      </symbol>
      <symbol
        id="i-quote"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
      >
        <path
          d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"
        />
        <path
          d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"
        />
      </symbol>
      <symbol
        id="i-star"
        viewBox="0 0 24 24"
        fill="currentColor"
        stroke="currentColor"
        stroke-width="1.5"
        stroke-linejoin="round"
      >
        <polygon
          points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"
        />
      </symbol>
    </svg>

    <!-- ============ NAVBAR ============ -->
    <header
      class="sticky top-0 z-50 border-b border-transparent bg-paper/90 backdrop-blur"
    >
      <nav
        class="mx-auto flex h-[72px] max-w-[1280px] items-center justify-between px-8"
      >
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
          <span
            class="grid size-9 place-items-center rounded-xl bg-brand text-white"
          >
            <svg class="size-5"><use href="#i-logo" /></svg>
          </span>
          <span class="font-display text-xl font-extrabold tracking-[-0.025em]"
            >Runnity</span
          >
        </a>

        <div class="hidden items-center gap-1 md:flex">
          <a
          href="{{ route('home') }}"
          class="rounded-full px-4 py-2 text-sm font-semibold transition {{ request()->routeIs('home') ? 'bg-ink text-white' : 'text-ink/70 hover:text-ink' }}"
          >Home</a>
        <a
          href="{{ route('communities') }}"
          class="rounded-full px-4 py-2 text-sm font-semibold transition {{ request()->routeIs('communities') ? 'bg-ink text-white' : 'text-ink/70 hover:text-ink' }}"
          >Communities</a>
        <a
          href="{{ route('events') }}"
          class="rounded-full px-4 py-2 text-sm font-semibold transition {{ request()->routeIs('events') ? 'bg-ink text-white' : 'text-ink/70 hover:text-ink' }}"
          >Events</a>
        </div>

        <div class="flex items-center gap-2">
          <a
            href="{{ route('login') }}"
            class="rounded-full px-4 py-2 text-sm font-semibold text-ink transition hover:text-brand"
            >Login</a
          >
          <a href="{{ route('register') }}" class="btn btn-sm btn-primary">Get Started</a>
        </div>
      </nav>
    </header>

<main>
    @yield('body')
</main>

    <!-- ============ FOOTER ============ -->
    <footer class="bg-ink">
      <div
        class="mx-auto grid max-w-[1280px] gap-10 px-8 py-14 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1fr]"
      >
        <div>
          <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <span
              class="grid size-9 place-items-center rounded-xl bg-brand text-white"
              ><svg class="size-5"><use href="#i-logo" /></svg
            ></span>
            <span
              class="font-display text-xl font-extrabold tracking-[-0.025em] text-white"
              >Runnity</span
            >
          </a>
          <p class="mt-4 max-w-[320px] text-sm leading-[22.75px] text-white/60">
            The home of Indonesia's running communities. Discover clubs, join
            events and build a habit that sticks.
          </p>
        </div>
        <div>
          <p class="font-display text-sm font-bold text-white">Explore</p>
          <ul class="mt-3 space-y-3 text-sm text-white/60">
            <li>
              <a href="#communities" class="transition hover:text-white"
                >Communities</a
              >
            </li>
            <li>
              <a href="#events" class="transition hover:text-white">Events</a>
            </li>
            <li>
              <a href="{{ route('home') }}" class="transition hover:text-white">Home</a>
            </li>
          </ul>
        </div>
        <div>
          <p class="font-display text-sm font-bold text-white">Account</p>
          <ul class="mt-3 space-y-3 text-sm text-white/60">
            <li>
              <a href="{{ route('login') }}" class="transition hover:text-white">Login</a>
            </li>
            <li>
              <a href="{{ route('register') }}" class="transition hover:text-white"
                >Create account</a
              >
            </li>
            <li>
              <a href="{{ route('login') }}" class="transition hover:text-white"
                >Forgot password</a
              >
            </li>
          </ul>
        </div>
        <div>
          <p class="font-display text-sm font-bold text-white">Feedback</p>
          <ul class="mt-3 space-y-3 text-sm">
            <li>
              <a
                href="{{ route('login') }}"
                class="text-white/60 transition hover:text-white"
                >Rate Runnity</a
              >
            </li>
            <li class="text-white/40">Jakarta, Indonesia</li>
          </ul>
        </div>
      </div>
      <div class="border-t border-white/10">
        <div
          class="mx-auto flex max-w-[1280px] flex-col justify-between gap-2 px-8 py-6 text-xs text-white/40 sm:flex-row"
        >
          <p>© 2026 Runnity. University final project prototype.</p>
          <p>Demo data only — no real payments, emails or bookings.</p>
        </div>
      </div>
    </footer>
  </body>
</html>
