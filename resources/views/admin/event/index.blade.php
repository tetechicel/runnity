@extends('layouts.app')
@section('content')
@include('admin.event.create')
@include('admin.event.edit')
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
                onclick="openModal('addEventModal')"
                class="btn-primary h-12 px-6"
            >
                <svg class="size-4"><use href="#i-plus" /></svg> Add Event
            </button>
          </div>
          <ul id="list" class="mt-5 space-y-4">
            <li
              class="flex items-center gap-4 rounded-[28px] border border-line bg-white p-4 pr-5"
            >
              <span
                class="relative block h-16 w-24 shrink-0 overflow-hidden rounded-2xl bg-gradient-to-br from-neutral-500 to-neutral-800"
              ></span>
              <div class="min-w-0 flex-1">
                <p class="truncate font-display font-bold tracking-[-0.01em]">
                  Jakarta City Run
                </p>
                <p class="truncate text-sm text-muted">
                  Jakarta · 28 Nov 2026 · Rp 150.000
                </p>
              </div>
              <button
                type="button"
                onclick="openModal('editEventModal')"
                aria-label="Edit Jakarta City Run"
                class="inline-flex h-10 items-center gap-2 rounded-full border border-line bg-white px-4 text-sm font-semibold transition hover:border-ink/30"
                ><svg class="size-4"><use href="#i-pencil" /></svg> Edit</button>
              <a
                href="adminDashboard.html"
                aria-label="Delete Jakarta City Run"
                class="grid size-10 shrink-0 place-items-center rounded-full text-ink transition hover:bg-paper hover:text-red-600"
              >
                <svg class="size-4"><use href="#i-trash" /></svg>
              </a>
            </li>
            <li
              class="flex items-center gap-4 rounded-[28px] border border-line bg-white p-4 pr-5"
            >
              <span
                class="relative block h-16 w-24 shrink-0 overflow-hidden rounded-2xl bg-gradient-to-br from-stone-500 to-stone-800"
              ></span>
              <div class="min-w-0 flex-1">
                <p class="truncate font-display font-bold tracking-[-0.01em]">
                  Bogor Morning Run
                </p>
                <p class="truncate text-sm text-muted">
                  Bogor · 14 Nov 2026 · Rp 150.000
                </p>
              </div>
              <button
                type="button"
                onclick="openModal('editEventModal')"
                aria-label="Edit Bogor Morning Run"
                class="inline-flex h-10 items-center gap-2 rounded-full border border-line bg-white px-4 text-sm font-semibold transition hover:border-ink/30"
                ><svg class="size-4"><use href="#i-pencil" /></svg> Edit</button>
              <a
                href="adminDashboard.html"
                aria-label="Delete Bogor Morning Run"
                class="grid size-10 shrink-0 place-items-center rounded-full text-ink transition hover:bg-paper hover:text-red-600"
              >
                <svg class="size-4"><use href="#i-trash" /></svg>
              </a>
            </li>
            <li
              class="flex items-center gap-4 rounded-[28px] border border-line bg-white p-4 pr-5"
            >
              <span
                class="relative block h-16 w-24 shrink-0 overflow-hidden rounded-2xl bg-gradient-to-br from-neutral-800 to-black"
              ></span>
              <div class="min-w-0 flex-1">
                <p class="truncate font-display font-bold tracking-[-0.01em]">
                  Bandung Night Run
                </p>
                <p class="truncate text-sm text-muted">
                  Bandung · 12 Dec 2026 · Rp 150.000
                </p>
              </div>
              <button
                type="button"
                onclick="openModal('editEventModal')"
                aria-label="Edit Bandung Night Run"
                class="inline-flex h-10 items-center gap-2 rounded-full border border-line bg-white px-4 text-sm font-semibold transition hover:border-ink/30"
                ><svg class="size-4"><use href="#i-pencil" /></svg> Edit</button>
              <a
                href="adminDashboard.html"
                aria-label="Delete Bandung Night Run"
                class="grid size-10 shrink-0 place-items-center rounded-full text-ink transition hover:bg-paper hover:text-red-600"
              >
                <svg class="size-4"><use href="#i-trash" /></svg>
              </a>
            </li>
            <li
              class="flex items-center gap-4 rounded-[28px] border border-line bg-white p-4 pr-5"
            >
              <span
                class="relative block h-16 w-24 shrink-0 overflow-hidden rounded-2xl bg-gradient-to-br from-sky-400 to-blue-700"
              ></span>
              <div class="min-w-0 flex-1">
                <p class="truncate font-display font-bold tracking-[-0.01em]">
                  Bekasi Fun Run
                </p>
                <p class="truncate text-sm text-muted">
                  Bekasi · 21 Nov 2026 · Rp 150.000
                </p>
              </div>
              <button
                type="button"
                onclick="openModal('editEventModal')"
                aria-label="Edit Bekasi Fun Run"
                class="inline-flex h-10 items-center gap-2 rounded-full border border-line bg-white px-4 text-sm font-semibold transition hover:border-ink/30"
                ><svg class="size-4"><use href="#i-pencil" /></svg> Edit</button>
              <a
                href="adminDashboard.html"
                aria-label="Delete Bekasi Fun Run"
                class="grid size-10 shrink-0 place-items-center rounded-full text-ink transition hover:bg-paper hover:text-red-600"
              >
                <svg class="size-4"><use href="#i-trash" /></svg>
              </a>
            </li>
            <li
              class="flex items-center gap-4 rounded-[28px] border border-line bg-white p-4 pr-5"
            >
              <span
                class="relative block h-16 w-24 shrink-0 overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-700 to-stone-700"
              ></span>
              <div class="min-w-0 flex-1">
                <p class="truncate font-display font-bold tracking-[-0.01em]">
                  Yogyakarta Running Festival
                </p>
                <p class="truncate text-sm text-muted">
                  Yogyakarta · 3 Jan 2027 · Rp 150.000
                </p>
              </div>
              <button
                type="button"
                onclick="openModal('editEventModal')"
                aria-label="Edit Yogyakarta Running Festival"
                class="inline-flex h-10 items-center gap-2 rounded-full border border-line bg-white px-4 text-sm font-semibold transition hover:border-ink/30"
                ><svg class="size-4"><use href="#i-pencil" /></svg> Edit</button>
              <a
                href="adminDashboard.html"
                aria-label="Delete Yogyakarta Running Festival"
                class="grid size-10 shrink-0 place-items-center rounded-full text-ink transition hover:bg-paper hover:text-red-600"
              >
                <svg class="size-4"><use href="#i-trash" /></svg>
              </a>
            </li>
            <li
              class="flex items-center gap-4 rounded-[28px] border border-line bg-white p-4 pr-5"
            >
              <span
                class="relative block h-16 w-24 shrink-0 overflow-hidden rounded-2xl bg-gradient-to-br from-stone-400 to-stone-600"
              ></span>
              <div class="min-w-0 flex-1">
                <p class="truncate font-display font-bold tracking-[-0.01em]">
                  Surabaya Heroes Run
                </p>
                <p class="truncate text-sm text-muted">
                  Surabaya · 23 Oct 2026 · Rp 150.000
                </p>
              </div>
              <button
                type="button"
                onclick="openModal('editEventModal')"
                aria-label="Edit Surabaya Heroes Run"
                class="inline-flex h-10 items-center gap-2 rounded-full border border-line bg-white px-4 text-sm font-semibold transition hover:border-ink/30"
                ><svg class="size-4"><use href="#i-pencil" /></svg> Edit</button>
              <a
                href="adminDashboard.html"
                aria-label="Delete Surabaya Heroes Run"
                class="grid size-10 shrink-0 place-items-center rounded-full text-ink transition hover:bg-paper hover:text-red-600"
              >
                <svg class="size-4"><use href="#i-trash" /></svg>
              </a>
            </li>
          </ul>
          <p
            id="none"
            class="mt-5 hidden rounded-3xl border border-dashed border-line bg-white p-10 text-center text-sm text-muted"
          >
            No events left.
          </p>
        </div>
     <!-- event modal --> 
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