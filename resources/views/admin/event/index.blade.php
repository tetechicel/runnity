@extends('layouts.app')
@section('content')
@include('admin.event.create')

<main class="min-w-0 px-4 py-8 sm:px-8 lg:px-8 lg:py-10">
    <div class="mx-auto max-w-[928px]">

        <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">
            Runnity Administration
        </p>

        <h1 class="mt-2 font-display text-4xl font-extrabold leading-tight tracking-[-0.03em] sm:text-[40px]">
            Admin Dashboard
        </h1>

        <p class="mt-3 text-muted">
            Manage your catalogue, registrations and payment proof reviews.
        </p>

        <form method="GET" action="{{ route('admin.events') }}" class="mt-7 flex flex-col gap-3 rounded-3xl border border-line bg-white p-3 sm:flex-row sm:items-center">
            <label class="relative min-w-0 flex-1">
                <svg class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-muted"><use href="#i-search" /></svg>
                <input name="q" type="search" value="{{ $search }}" placeholder="Search by event, city, venue, or category" class="field pl-11" />
            </label>
            <label class="relative sm:w-[220px]">
                <select name="city" class="field cursor-pointer appearance-none pr-10 font-medium">
                    <option value="">All Cities</option>
                    @foreach ($cities as $availableCity)
                        <option value="{{ $availableCity }}" @selected($city === $availableCity)>{{ $availableCity }}</option>
                    @endforeach
                </select>
                <svg class="pointer-events-none absolute right-4 top-1/2 size-4 -translate-y-1/2 text-ink/50"><use href="#i-chevron" /></svg>
            </label>
            <button type="submit" class="btn-primary h-12 px-6">Search</button>
            <a href="{{ route('admin.events') }}" class="inline-flex h-12 items-center justify-center rounded-2xl px-4 text-sm font-semibold text-ink/60 transition hover:text-brand">Reset</a>
        </form>

        <p class="mt-4 text-sm text-muted">Showing <span class="font-bold text-ink">{{ $events->count() }}</span> of {{ $events->total() }} events</p>

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="mt-5 rounded-2xl bg-green-50 p-4 text-sm font-medium text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- ADD EVENT BUTTON --}}
        <div class="mt-7 flex justify-end">
            <button
                type="button"
                onclick="openModal('addEventModal')"
                class="btn-primary h-12 px-6"
            >
                <svg class="size-4"><use href="#i-plus" /></svg>
                Add Event
            </button>
        </div>

        {{-- EVENT LIST --}}
        <ul id="list" class="mt-5 space-y-4">
            @forelse ($events as $event)
                <li class="flex items-center gap-4 rounded-[28px] border border-line bg-white p-4 pr-5">
                    {{-- POSTER --}}
                    <span class="relative block h-16 w-24 shrink-0 overflow-hidden rounded-2xl bg-gradient-to-br from-neutral-500 to-neutral-800">
                        @if ($event->poster)
                            <img
                                src="{{ asset('storage/' . $event->poster) }}"
                                alt="{{ $event->name }}"
                                class="h-full w-full object-cover"
                            >
                        @endif
                    </span>

                    {{-- EVENT INFORMATION --}}
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-display font-bold tracking-[-0.01em]">
                            {{ $event->name }}
                        </p>

                        <p class="truncate text-sm text-muted">
                            {{ $event->city }}
                            ·
                            {{ $event->event_date->format('d M Y') }}
                            ·
                            Rp {{ number_format($event->registration_fee, 0, ',', '.') }}
                        </p>
                    </div>

                    <!-- tombol detail -->
                    <a
                        href="{{ route('admin.events.show', $event->id) }}"
                        title="View Details"
                        aria-label="View Details"
                        class="inline-flex size-10 items-center justify-center rounded-xl text-ink/50 transition hover:bg-brand-tint hover:text-brand"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="20"
                            height="20"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </a>

                    {{-- EDIT BUTTON --}}
                    <button
                        type="button"
                        onclick="openModal('editEventModal{{ $event->id }}')"
                        aria-label="Edit {{ $event->name }}"
                        class="inline-flex h-10 items-center gap-2 rounded-full border border-line bg-white px-4 text-sm font-semibold transition hover:border-ink/30"
                    >
                        <svg class="size-4"><use href="#i-pencil" /></svg>
                        Edit
                    </button>

                    {{-- DELETE BUTTON --}}
                    <form
                        action="{{ route('admin.events.destroy', $event->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus event ini?')"
                    >
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            aria-label="Delete {{ $event->name }}"
                            class="grid size-10 shrink-0 place-items-center rounded-full text-ink transition hover:bg-paper hover:text-red-600"
                        >
                            <svg class="size-4"><use href="#i-trash" /></svg>
                        </button>
                  </form>
                </li>
                @include('admin.event.edit', ['event' => $event])
            @empty
                <li class="rounded-3xl border border-dashed border-line bg-white p-10 text-center text-sm text-muted">
                    @if ($search || $city)
                        No events match this search and city filter.
                    @else
                        No events left.
                    @endif
                </li>
            @endforelse
        </ul>

        <div class="mt-6">{{ $events->links() }}</div>
    </div>

    {{-- MODAL SCRIPT --}}
    <script>
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }
    </script>

</main>

@endsection
