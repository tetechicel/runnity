<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard — Runnity</title>
    <meta name="robots" content="noindex" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap"
      rel="stylesheet"
    />

    <link rel="stylesheet" href="{{ asset('assets/css/utilities.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}" />
    @stack('styles')
  </head>
  <body class="min-h-screen bg-paper font-sans text-ink antialiased">
    <svg xmlns="http://www.w3.org/2000/svg" class="hidden" aria-hidden="true">
      <defs>
        <symbol
          id="i-logo"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="M7 5c4 0 5 3 5 6s1 5 5 6" />
          <path d="M5 12h3" />
          <path d="M16 12h3" />
        </symbol>
        <symbol
          id="i-grid"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <rect width="7" height="7" x="3" y="3" rx="1" />
          <rect width="7" height="7" x="14" y="3" rx="1" />
          <rect width="7" height="7" x="14" y="14" rx="1" />
          <rect width="7" height="7" x="3" y="14" rx="1" />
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
          <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
          <circle cx="12" cy="7" r="4" />
        </symbol>
        <symbol id="i-star" viewBox="0 0 24 24" fill="currentColor">
          <polygon
            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"
          />
        </symbol>
        <symbol
          id="i-logout"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
          <polyline points="16 17 21 12 16 7" />
          <line x1="21" x2="9" y1="12" y2="12" />
        </symbol>
        <symbol
          id="i-sliders"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <line x1="21" x2="14" y1="4" y2="4" />
          <line x1="10" x2="3" y1="4" y2="4" />
          <line x1="21" x2="12" y1="12" y2="12" />
          <line x1="8" x2="3" y1="12" y2="12" />
          <line x1="21" x2="16" y1="20" y2="20" />
          <line x1="12" x2="3" y1="20" y2="20" />
          <line x1="14" x2="14" y1="2" y2="6" />
          <line x1="8" x2="8" y1="10" y2="14" />
          <line x1="16" x2="16" y1="18" y2="22" />
        </symbol>
        <symbol
          id="i-clipboard"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <rect width="8" height="4" x="8" y="2" rx="1" />
          <path
            d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"
          />
          <path d="M12 11h4" />
          <path d="M12 16h4" />
          <path d="M8 11h.01" />
          <path d="M8 16h.01" />
        </symbol>
        <symbol
          id="i-back"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="m12 19-7-7 7-7" />
          <path d="M19 12H5" />
        </symbol>
        <symbol
          id="i-chevron"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="m6 9 6 6 6-6" />
        </symbol>
        <symbol
          id="i-plus"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="M5 12h14" />
          <path d="M12 5v14" />
        </symbol>
        <symbol
          id="i-pencil"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
          <path d="m15 5 4 4" />
        </symbol>
        <symbol
          id="i-trash"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="M3 6h18" />
          <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
          <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
        </symbol>
        <symbol
          id="i-x"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="M18 6 6 18" />
          <path d="m6 6 12 12" />
        </symbol>
        <symbol
          id="i-menu"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <line x1="4" x2="20" y1="12" y2="12" />
          <line x1="4" x2="20" y1="6" y2="6" />
          <line x1="4" x2="20" y1="18" y2="18" />
        </symbol>
        <symbol
          id="i-search"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <circle cx="11" cy="11" r="8" />
          <path d="m21 21-4.3-4.3" />
        </symbol>
        <symbol
          id="i-reset"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
          <path d="M3 3v5h5" />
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
          id="i-circle-check"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <circle cx="12" cy="12" r="10" />
          <path d="m9 12 2 2 4-4" />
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
          id="i-calendar-check"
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
          id="i-calendar-plus"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="M8 2v4" />
          <path d="M16 2v4" />
          <path d="M21 13V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h8" />
          <path d="M3 10h18" />
          <path d="M16 19h6" />
          <path d="M19 16v6" />
        </symbol>
        <symbol
          id="i-trophy"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6" />
          <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18" />
          <path d="M4 22h16" />
          <path
            d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"
          />
          <path
            d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"
          />
          <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z" />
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
          id="i-message"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z" />
        </symbol>
        <symbol
          id="i-camera"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path
            d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"
          />
          <circle cx="12" cy="13" r="3" />
        </symbol>
        <symbol
          id="i-clock"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <circle cx="12" cy="12" r="10" />
          <polyline points="12 6 12 12 16 14" />
        </symbol>
        <symbol
          id="i-external"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="M15 3h6v6" />
          <path d="M10 14 21 3" />
          <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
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
          id="i-flag"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z" />
          <line x1="4" x2="4" y1="22" y2="15" />
        </symbol>
        <symbol
          id="i-timer"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <line x1="10" x2="14" y1="2" y2="2" />
          <line x1="12" x2="15" y1="14" y2="11" />
          <circle cx="12" cy="14" r="8" />
        </symbol>
        <symbol
          id="i-package"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="m7.5 4.27 9 5.15" />
          <path
            d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"
          />
          <path d="m3.3 7 8.7 5 8.7-5" />
          <path d="M12 22V12" />
        </symbol>
        <symbol
          id="i-info"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <circle cx="12" cy="12" r="10" />
          <path d="M12 16v-4" />
          <path d="M12 8h.01" />
        </symbol>
        <symbol
          id="i-check"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="M20 6 9 17l-5-5" />
        </symbol>
        <symbol
          id="i-upload"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
          <polyline points="17 8 12 3 7 8" />
          <line x1="12" x2="12" y1="3" y2="15" />
        </symbol>
        <symbol
          id="i-receipt"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path
            d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"
          />
          <path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8" />
          <path d="M12 17.5v-11" />
        </symbol>
      </defs>
    </svg>

    @php
      $isAdmin = auth()->user()->role === 'admin';
    @endphp

    <header
      class="sticky top-0 z-30 flex h-14 items-center justify-between border-b border-line bg-white px-4 lg:hidden"
    >
      <a href="{{ $isAdmin ? route('admin.dashboard') : route('user.dashboard') }}" class="flex items-center gap-2"
        ><span
          class="grid size-8 place-items-center rounded-lg bg-brand text-white"
          ><svg class="size-4"><use href="#i-logo" /></svg></span
        ><span class="font-display text-lg font-extrabold tracking-[-0.025em]"
          >Runnity</span
        ></a
      >
    </header>
    <div
      id="backdrop"
      class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden"
    ></div>
    <div class="lg:grid lg:grid-cols-[287px_minmax(0,1fr)]">
      <aside
        id="sidebar"
        class="fixed inset-y-0 left-0 z-40 flex w-[287px] -translate-x-full flex-col overflow-y-auto border-r border-line bg-white transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
      >
        <div class="px-6 pb-2 pt-6">
          <a href="{{ $isAdmin ? route('admin.dashboard') : route('user.dashboard') }}" class="flex items-center gap-2.5"
            ><span
              class="grid size-9 place-items-center rounded-xl bg-brand text-white"
              ><svg class="size-5"><use href="#i-logo" /></svg></span
            ><span
              class="font-display text-xl font-extrabold tracking-[-0.025em]"
              >Runnity</span
            ></a
          >
        </div>

        <nav class="mt-6 flex flex-col gap-1 px-3" aria-label="Main">
          @if($isAdmin)
            {{-- ===== MENU ADMIN ===== --}}
            <a href="{{ route('admin.dashboard') }}" class="nav-link" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif
              ><svg class=""><use href="#i-grid" /></svg>Dashboard</a
            >
            <a href="{{ route('admin.communities') }}" class="nav-link" @if(request()->routeIs('admin.communities')) aria-current="page" @endif
              ><svg class=""><use href="#i-users" /></svg>Communities</a
            >
            <a href="{{ route('admin.events') }}" class="nav-link" @if(request()->routeIs('admin.events')) aria-current="page" @endif
              ><svg class=""><use href="#i-ticket" /></svg>Events</a
            >
            <a href="{{ route('admin.registrations') }}" class="nav-link" @if(request()->routeIs('admin.registrations')) aria-current="page" @endif
              ><svg class=""><use href="#i-clipboard" /></svg>Registrations</a
            >
            <a href="{{ route('admin.profile') }}" class="nav-link" @if(request()->routeIs('admin.profile*')) aria-current="page" @endif
              ><svg class=""><use href="#i-user" /></svg>Profile</a
            >
          @else
            {{-- ===== MENU USER ===== --}}
            <a href="{{ route('user.dashboard') }}" class="nav-link" @if(request()->routeIs('user.dashboard')) aria-current="page" @endif
              ><svg class=""><use href="#i-grid" /></svg>Dashboard</a
            >
            <a href="{{ route('user.communities') }}" class="nav-link" @if(request()->routeIs('user.communities*')) aria-current="page" @endif
              ><svg class=""><use href="#i-users" /></svg>Communities</a
            >
            <a href="{{ route('user.events') }}" class="nav-link" @if(request()->routeIs('user.events*')) aria-current="page" @endif
              ><svg class=""><use href="#i-ticket" /></svg>Events</a
            >
            <a href="{{ route('user.training') }}" class="nav-link" @if(request()->routeIs('user.training*')) aria-current="page" @endif
              ><svg class=""><use href="#i-calendar" /></svg>My Schedule</a
            >
            <a href="{{ route('user.profile') }}" class="nav-link" @if(request()->routeIs('user.profile*')) aria-current="page" @endif
              ><svg class=""><use href="#i-user" /></svg>Profile</a
            >
          @endif
        </nav>

        <div class="mt-auto space-y-3 p-3">
          @unless($isAdmin)
            <a
              href="#"
              class="block rounded-2xl bg-brand-tint px-4 py-3.5 transition hover:bg-brand/15"
              ><span class="flex items-center gap-2 text-sm font-bold"
                ><svg class="size-3.5 text-brand"><use href="#i-star" /></svg>
                Rate Runnity</span
              ><span class="mt-1 block text-xs text-muted"
                >Tell us how we're doing.</span
              ></a
            >
          @endunless

          <div
            class="flex items-center gap-3 rounded-2xl border border-line bg-white p-3"
          >
            <span
                id="avatar"
                class="grid size-10 shrink-0 place-items-center overflow-hidden rounded-full bg-gradient-to-br from-brand to-brand-soft text-sm font-bold text-white"
                aria-hidden="true"
            >
                @if (auth()->user()->profile_photo_path)
                    <img
                        id="avatar-photo"
                        src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}"
                        alt="{{ auth()->user()->name }}"
                        class="h-full w-full rounded-full object-cover"
                    />
                @else
                    <span id="avatar-initials">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </span>
                @endif
            </span>
            <span class="min-w-0 flex-1"
              ><span class="block truncate text-sm font-semibold leading-5"
                >{{ auth()->user()->name }}</span
              ><span class="block truncate text-xs text-muted"
                >{{ auth()->user()->email }}</span
              ></span
            >
            <form action="{{ route('logout') }}" method="POST" class="shrink-0">
              @csrf
              <button
                type="submit"
                aria-label="Log out"
                class="grid size-8 shrink-0 place-items-center rounded-full text-ink/60 transition hover:bg-paper hover:text-ink"
                ><svg class="size-4"><use href="#i-logout" /></svg></button
              >
            </form>
          </div>
        </div>
      </aside>
      <main class="min-w-0 px-4 py-8 sm:px-8 lg:px-8 lg:py-10">
        @yield('content')
      </main>
    </div>
  </body>
</html>
