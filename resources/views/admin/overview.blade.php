@extends('layouts.app')

@section('content')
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
          <nav
            role="tablist"
            aria-label="Admin sections"
            class="mt-8 flex gap-1 overflow-x-auto rounded-[24px] border border-line bg-white p-1.5"
          >
            <a
              href="adminOverview.html"
              role="tab"
              aria-selected="true"
              class="inline-flex items-center rounded-full px-4 py-2.5 text-sm font-semibold transition bg-ink text-white"
              >Overview</a
            ><a
              href="adminEvents.html"
              role="tab"
              aria-selected="false"
              class="inline-flex items-center rounded-full px-4 py-2.5 text-sm font-semibold transition text-ink/60 hover:text-ink"
              >Events</a
            ><a
              href="adminCommunities.html"
              role="tab"
              aria-selected="false"
              class="inline-flex items-center rounded-full px-4 py-2.5 text-sm font-semibold transition text-ink/60 hover:text-ink"
              >Communities</a
            ><a
              href="adminPaymentPending.html"
              role="tab"
              aria-selected="false"
              class="inline-flex items-center rounded-full px-4 py-2.5 text-sm font-semibold transition text-ink/60 hover:text-ink"
              >Registrations<span
                class="ml-2 inline-grid size-[18px] place-items-center rounded-full bg-brand text-[10px] font-bold text-white"
                >1</span
              ></a
            >
          </nav>
          <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="rounded-[28px] border border-line bg-white p-5">
              <span class="text-brand"
                ><svg class="size-5"><use href="#i-users" /></svg
              ></span>
              <p
                class="mt-4 font-display text-[32px] font-extrabold leading-9 tracking-[-0.02em]"
              >
                1
              </p>
              <p class="text-sm text-muted">Total users</p>
            </div>
            <div class="rounded-[28px] border border-line bg-white p-5">
              <span class="text-brand"
                ><svg class="size-5"><use href="#i-calendar" /></svg
              ></span>
              <p
                class="mt-4 font-display text-[32px] font-extrabold leading-9 tracking-[-0.02em]"
              >
                6
              </p>
              <p class="text-sm text-muted">Events</p>
            </div>
            <div class="rounded-[28px] border border-line bg-white p-5">
              <span class="text-brand"
                ><svg class="size-5"><use href="#i-users" /></svg
              ></span>
              <p
                class="mt-4 font-display text-[32px] font-extrabold leading-9 tracking-[-0.02em]"
              >
                7
              </p>
              <p class="text-sm text-muted">Communities</p>
            </div>
            <div class="rounded-[28px] border border-line bg-white p-5">
              <span class="text-brand"
                ><svg class="size-5"><use href="#i-clipboard" /></svg
              ></span>
              <p
                class="mt-4 font-display text-[32px] font-extrabold leading-9 tracking-[-0.02em]"
              >
                1
              </p>
              <p class="text-sm text-muted">Pending reviews</p>
            </div>
          </div>
          <section
            class="mt-6 flex flex-wrap items-center justify-between gap-4 rounded-[28px] border border-line bg-white p-6"
          >
            <div>
              <h2 class="font-display text-xl font-bold tracking-[-0.02em]">
                Payment review queue
              </h2>
              <p class="mt-1 text-sm text-muted">
                Registrations waiting for a manual payment proof review.
              </p>
            </div>
            <a href="adminPaymentPending.html" class="btn-primary h-12 px-6"
              >Review 1 registrations</a
            >
          </section>
        </div>
      </main>
@endsection