@extends('layouts.app')
@section('content')

@include('admin.communities.create')

<main class="min-w-0 px-4 py-8 sm:px-8 lg:px-8 lg:py-10">
    <div class="mx-auto max-w-[928px]">

        <!-- PAGE HEADER -->
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">
            Runnity Administration
        </p>

        <h1 class="mt-2 font-display text-4xl font-extrabold leading-tight tracking-[-0.03em] sm:text-[40px]">
            Admin Dashboard
        </h1>

        <p class="mt-3 text-muted">
            Manage your catalogue, registrations and payment proof reviews.
        </p>

        <form method="GET" action="{{ route('admin.communities') }}" class="mt-7 flex flex-col gap-3 rounded-3xl border border-line bg-white p-3 sm:flex-row sm:items-center">
            <label class="relative min-w-0 flex-1">
                <svg class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-muted"><use href="#i-search" /></svg>
                <input name="q" type="search" value="{{ $search }}" placeholder="Search by community name or category" class="field pl-11" />
            </label>
            <label class="relative sm:w-[220px]">
                <select name="city" class="field cursor-pointer appearance-none pr-10 font-medium">
                    <option value="">All Cities</option>
                    @foreach ($cities as $availableCity)
                        <option value="{{ $availableCity->id }}" @selected((string) $cityId === (string) $availableCity->id)>{{ $availableCity->name }}</option>
                    @endforeach
                </select>
                <svg class="pointer-events-none absolute right-4 top-1/2 size-4 -translate-y-1/2 text-ink/50"><use href="#i-chevron" /></svg>
            </label>
            <button type="submit" class="btn-primary h-12 px-6">Search</button>
            <a href="{{ route('admin.communities') }}" class="inline-flex h-12 items-center justify-center rounded-2xl px-4 text-sm font-semibold text-ink/60 transition hover:text-brand">Reset</a>
        </form>

        <p class="mt-4 text-sm text-muted">Showing <span class="font-bold text-ink">{{ $communities->count() }}</span> of {{ $communities->total() }} communities</p>


        <!-- ADD COMMUNITY BUTTON -->
        <div class="mt-7 flex justify-end">
            <button
                type="button"
                onclick="openModal('addCommunityModal')"
                class="btn-primary h-12 px-6"
            >
                <svg class="size-4"><use href="#i-plus" /></svg>
                Add Community
            </button>
        </div>


        <!-- COMMUNITY LIST -->
        <ul id="list" class="mt-5 space-y-4">

            @forelse ($communities as $community)

                <li class="relative flex items-center gap-4 rounded-[28px] border border-line bg-white p-4 pr-5">

                    <!-- LINK TO SHOW PAGE -->
                    <a
                        href="{{ route('admin.communities.show', $community->id) }}"
                        class="absolute inset-0 z-0 rounded-[28px]"
                        aria-label="View {{ $community->name }}"
                    ></a>


                    <!-- COMMUNITY IMAGE -->
                    <span class="relative z-10 pointer-events-none block h-16 w-24 shrink-0 overflow-hidden rounded-2xl bg-gradient-to-br from-stone-300 to-stone-500">

                        @if ($community->image)
                            <img
                                src="{{ asset('storage/' . $community->image) }}"
                                alt="{{ $community->name }}"
                                class="h-full w-full object-cover"
                            />
                        @endif

                    </span>


                    <!-- COMMUNITY INFORMATION -->
                    <div class="relative z-10 pointer-events-none min-w-0 flex-1">

                        <p class="truncate font-display font-bold tracking-[-0.01em]">
                            {{ $community->name }}
                        </p>

                        <p class="truncate text-sm text-muted">
                            {{ $community->city->name ?? 'Unknown City' }}
                            ·
                            {{ $community->category }}
                        </p>

                    </div>


                    <!-- EDIT BUTTON -->
                    <button
                        type="button"
                        onclick="openModal('editCommunityModal-{{ $community->id }}')"
                        class="relative z-20 inline-flex h-10 items-center gap-2 rounded-full border border-line bg-white px-4 text-sm font-semibold transition hover:border-ink/30"
                        aria-label="Edit {{ $community->name }}"
                    >
                        <svg class="size-4"><use href="#i-pencil" /></svg>
                        Edit
                    </button>


                    <!-- DELETE BUTTON -->
                    <form
                        class="relative z-20"
                        action="{{ route('admin.communities.destroy', $community->id) }}"
                        method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this community?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            aria-label="Delete {{ $community->name }}"
                            class="grid size-10 shrink-0 place-items-center rounded-full text-ink transition hover:bg-paper hover:text-red-600"
                        >
                            <svg class="size-4">
                                <use href="#i-trash" />
                            </svg>
                        </button>

                    </form>

                </li>


                <!-- EDIT COMMUNITY MODAL -->
                @include('admin.communities.edit', ['community' => $community])


            @empty

                <!-- EMPTY STATE -->
                <li class="rounded-[28px] border border-dashed border-line bg-white p-10 text-center text-sm text-muted">
                    @if ($search || $cityId)
                        No communities match this search and city filter.
                    @else
                        No communities available yet.
                    @endif
                </li>

            @endforelse

        </ul>

        <div class="mt-6">{{ $communities->links() }}</div>

    </div>


    <!-- MODAL JAVASCRIPT -->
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
