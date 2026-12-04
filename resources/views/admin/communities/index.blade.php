@extends('layouts.app')
@section('content')

@include('admin.communities.create')
@include('admin.communities.edit')

    <main class="min-w-0 px-4 py-8 sm:px-8 lg:px-8 lg:py-10">
        <div class="mx-auto max-w-[928px]">
          <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">
            Runnity Administration
          </p>
          <h1
            class="mt-2 font-display text-4xl font-extrabold leading-tight tracking-[-0.03em] sm:text-[40px]"
          >
            Admin Dashboard
          </h1>
          <p class="mt-3 text-muted">
            Manage your catalogue, registrations and payment proof reviews.
          </p>

          <div class="mt-7 flex justify-end">
            <button
                type="button"
                onclick="openModal('addCommunityModal')"
                class="btn-primary h-12 px-6"
            >
              <svg class="size-4"><use href="#i-plus" /></svg> Add Community
            </button>
          </div>

            <ul id="list" class="mt-5 space-y-4">
                @forelse ($communities as $community)
                    <li class="flex items-center gap-4 rounded-[28px] border border-line bg-white p-4 pr-5">
                        <!-- COMMUNITY IMAGE -->
                        <span class="relative block h-16 w-24 shrink-0 overflow-hidden rounded-2xl bg-gradient-to-br from-stone-300 to-stone-500">
                            @if ($community->image)
                                <img
                                    src="{{ asset('storage/' . $community->image) }}"
                                    alt="{{ $community->name }}"
                                    class="h-full w-full object-cover"
                                />
                            @endif
                        </span>
                        <!-- COMMUNITY INFORMATION -->
                        <div class="min-w-0 flex-1">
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
                            onclick="openModal('editCommunityModal')"
                            aria-label="Edit {{ $community->name }}"
                            class="inline-flex h-10 items-center gap-2 rounded-full border border-line bg-white px-4 text-sm font-semibold transition hover:border-ink/30"
                        >
                            <svg class="size-4">
                                <use href="#i-pencil" />
                            </svg>
                            Edit
                        </button>

                        <!-- DELETE BUTTON -->
                        <a
                            href="#"
                            aria-label="Delete {{ $community->name }}"
                            class="grid size-10 shrink-0 place-items-center rounded-full text-ink transition hover:bg-paper hover:text-red-600"
                        >
                            <svg class="size-4">
                                <use href="#i-trash" />
                            </svg>
                        </a>
                    </li>
                @empty
                    <li class="rounded-[28px] border border-dashed border-line bg-white p-10 text-center text-sm text-muted">
                        No communities available yet.
                    </li>
                @endforelse
            </ul>
          </p>
        </div>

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