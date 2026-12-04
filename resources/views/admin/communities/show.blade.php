@extends('layouts.app')
@section('content')

<main class="min-w-0 px-4 py-8 sm:px-8 lg:px-8 lg:py-10">
    <div class="mx-auto max-w-[928px]">

        <!-- BACK BUTTON -->
        <a
            href="{{ route('admin.communities') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-ink/60 transition hover:text-ink"
        >
            <svg class="size-4"><use href="#i-back" /></svg>
            Back to Communities
        </a>

        <!-- HERO SECTION -->
        <section
            class="relative mt-6 flex h-[320px] items-end overflow-hidden rounded-[32px] bg-gradient-to-br from-stone-300 to-stone-500 sm:h-[374px]"
        >
            @if ($community->image)
                <img
                    src="{{ asset('storage/' . $community->image) }}"
                    alt="{{ $community->name }}"
                    class="absolute inset-0 size-full object-cover"
                />
            @endif

            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent"></div>

            <div class="relative p-6 text-white sm:p-9">

                <div class="flex flex-wrap gap-2">
                    <span class="rounded-full bg-brand-tint px-3 py-1 text-xs font-semibold text-brand-dark">
                        {{ $community->category }}
                    </span>

                    <span class="inline-flex items-center gap-1 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-ink backdrop-blur">
                        <svg class="size-3"><use href="#i-pin" /></svg>
                        {{ $community->city->name }}
                    </span>
                </div>

                <h1 class="mt-3 font-display text-4xl font-extrabold leading-tight tracking-[-0.03em] sm:text-5xl">
                    {{ $community->name }}
                </h1>

                <p class="mt-2 max-w-[640px] text-sm text-white/85 sm:text-base">
                    {{ $community->short_description }}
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

                        <!-- SESSIONS -->
                        <div class="rounded-2xl bg-paper px-5 py-4">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-muted">
                                Sessions / week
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

                            @php
                                $dayShort = [
                                    'Monday' => 'Mon',
                                    'Tuesday' => 'Tue',
                                    'Wednesday' => 'Wed',
                                    'Thursday' => 'Thu',
                                    'Friday' => 'Fri',
                                    'Saturday' => 'Sat',
                                    'Sunday' => 'Sun',
                                ];
                            @endphp

                            <li class="flex items-center gap-4 rounded-2xl border border-line bg-white p-3.5">

                                <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-ink text-sm font-bold text-white">
                                    {{ $dayShort[$schedule->day] ?? $schedule->day }}
                                </span>

                                <div class="min-w-0 flex-1">
                                    <p class="font-display font-bold leading-6">
                                        {{ $schedule->day }}
                                    </p>

                                    <p class="text-sm text-muted">
                                        Regular community session
                                    </p>
                                </div>

                                <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-tint px-3 py-1.5 text-sm font-bold text-brand-dark">
                                    <svg class="size-3.5"><use href="#i-clock" /></svg>
                                    {{ substr($schedule->time, 0, 5) }} WIB
                                </span>

                            </li>

                        @empty

                            <li class="rounded-2xl border border-line p-5 text-center text-sm text-muted">
                                No schedule available yet.
                            </li>

                        @endforelse

                    </ul>
                </section>

            </div>


            <!-- SIDEBAR -->
            <aside class="space-y-5">

                <div class="rounded-[32px] border border-line bg-white p-6">

                    <!-- MEETING LOCATION -->
                    <p class="text-[11px] font-bold uppercase tracking-[0.1em] text-muted">
                        Meeting location
                    </p>

                    <div class="mt-3 flex gap-2.5">

                        <span class="mt-0.5 text-brand">
                            <svg class="size-4"><use href="#i-pin" /></svg>
                        </span>

                        <p class="font-medium leading-6">
                            {{ $community->location }}
                        </p>

                    </div>

                    <p class="mt-1 pl-[26px] text-sm text-muted">
                        {{ $community->city->name }}, Indonesia
                    </p>


                    <hr class="my-5 border-line" />


                    <!-- SOCIAL MEDIA -->
                    <p class="text-[11px] font-bold uppercase tracking-[0.1em] text-muted">
                        Social media
                    </p>

                    @if ($community->whatsapp_url)

                        <a
                            href="{{ $community->whatsapp_url }}"
                            target="_blank"
                            rel="noopener"
                            class="btn-primary mt-3 h-12 w-full"
                        >
                            <svg class="size-4"><use href="#i-message" /></svg>
                            WhatsApp
                        </a>

                    @endif

                    @if ($community->instagram_url)

                        <a
                            href="{{ $community->instagram_url }}"
                            target="_blank"
                            rel="noopener"
                            class="btn-outline mt-3 h-12 w-full gap-2"
                        >
                            <svg class="size-4"><use href="#i-camera" /></svg>
                            Instagram
                        </a>

                    @endif

                    @if (!$community->whatsapp_url && !$community->instagram_url)

                        <p class="mt-3 text-sm text-muted">
                            No social media links available.
                        </p>

                    @endif

                    <hr class="my-5 border-line" />


                    <!-- ADMIN ACTIONS -->
                    <p class="text-[11px] font-bold uppercase tracking-[0.1em] text-muted">
                        Community management
                    </p>

                    <!-- EDIT BUTTON -->
                    <button
                        type="button"
                        onclick="openModal('editCommunityModal-{{ $community->id }}')"
                        class="btn-primary mt-3 h-12 w-full"
                    >
                        <svg class="size-4"><use href="#i-pencil" /></svg>
                        Edit Community
                    </button>

                    <!-- DELETE BUTTON -->
                    <form
                        action="{{ route('admin.communities.destroy', $community->id) }}"
                        method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this community?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="btn-outline mt-3 h-12 w-full gap-2 text-red-600 hover:border-red-300 hover:bg-red-50"
                        >
                            <svg class="size-4"><use href="#i-trash" /></svg>
                            Delete Community
                        </button>
                    </form>

                </div>


                <!-- BACK TO COMMUNITIES -->
                <a
                    href="{{ route('admin.communities') }}"
                    class="flex items-center justify-center gap-2 text-sm font-semibold text-ink/70 transition hover:text-ink"
                >
                    <svg class="size-4"><use href="#i-back" /></svg>
                    Back to Communities
                </a>

            </aside>

        </div>

    </div>
</main>


<!-- EDIT MODAL -->
@include('admin.communities.edit', ['community' => $community])


<!-- MODAL JAVASCRIPT -->
<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }
</script>

@endsection