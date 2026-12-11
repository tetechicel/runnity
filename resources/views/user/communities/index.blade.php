@extends('layouts.app')

@section('content')
        <div class="mx-auto max-w-[928px]">
          <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">
            Communities
          </p>
          <h1
            class="mt-2 font-display text-4xl font-extrabold leading-tight tracking-[-0.03em] sm:text-[40px]"
          >
            Find Your Running Community
          </h1>
          <p class="mt-3 max-w-[560px] leading-6 text-muted">
            Browse running clubs across Indonesia. Search by name or filter by
            city to find your crew.
          </p>

          <form
              action="{{ route('user.communities') }}"
              method="GET"
              id="filters"
              class="mt-8 flex flex-col gap-3 rounded-[28px] border border-line bg-white p-3 sm:flex-row sm:items-center"
          >
              {{-- Search --}}
              <label class="relative block flex-1">
                  <span class="sr-only">Search communities</span>

                  <input
                      name="q"
                      type="search"
                      value="{{ $search }}"
                      placeholder="Search communities by name..."
                      class="h-12 w-full rounded-2xl bg-paper px-5 text-base text-ink outline-none transition placeholder:text-muted focus:ring-2 focus:ring-brand/30"
                  />
              </label>

              {{-- City Filter --}}
              <label class="relative block sm:w-56">
                  <span class="sr-only">City</span>

                  <select
                      name="city"
                      id="city"
                      class="h-12 w-full appearance-none rounded-2xl bg-paper px-5 pr-10 text-base text-ink outline-none transition focus:ring-2 focus:ring-brand/30"
                  >
                      <option value="">All cities</option>

                      @foreach ($cities as $city)
                          <option
                              value="{{ $city->id }}"
                              {{ $cityId == $city->id ? 'selected' : '' }}
                          >
                              {{ $city->name }}
                          </option>
                      @endforeach
                  </select>

                  <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-ink/50">
                      <svg class="size-4">
                          <use href="#i-chevron" />
                      </svg>
                  </span>
              </label>

              {{-- Search Button --}}
              <button
                  type="submit"
                  class="inline-flex h-12 items-center justify-center rounded-2xl bg-ink px-6 text-sm font-semibold text-white transition hover:bg-ink/80"
              >
                  Search
              </button>

              {{-- Reset --}}
              <a
                  href="{{ route('user.communities') }}"
                  class="inline-flex h-12 items-center justify-center gap-2 rounded-2xl px-4 text-sm font-semibold text-ink/60 transition hover:text-ink"
              >
                  <svg class="size-4">
                      <use href="#i-reset" />
                  </svg>
                  Reset
              </a>
          </form>
          <div class="mt-8">
              {{ $communities->links() }}
          </div>
          <p class="mt-7 text-sm text-muted" aria-live="polite">
            Showing {{ $communities->count() }} of {{ $communities->total() }} communities
          </p>

          <div id="grid" class="mt-4 grid gap-6 md:grid-cols-2 xl:grid-cols-3">

              @forelse ($communities as $community)

                  <article
                      class="community-card relative flex flex-col overflow-hidden rounded-3xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-xl"
                  >

                      {{-- Link untuk seluruh card --}}
                      <a
                          href="{{ route('user.communities.show', $community->id) }}"
                          class="absolute inset-0 z-10"
                          aria-label="View {{ $community->name }} details"
                      ></a>

                      <div class="pointer-events-none relative flex flex-1 flex-col">

                          {{-- Community Image --}}
                          <div class="relative block h-[182px] overflow-hidden bg-gradient-to-br from-stone-300 to-stone-500">

                              @if ($community->image)
                                  <img
                                      src="{{ asset('storage/' . $community->image) }}"
                                      alt="{{ $community->name }}"
                                      class="h-full w-full object-cover"
                                  />
                              @endif

                              <span
                                  class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold backdrop-blur"
                              >
                                  <svg class="size-3"><use href="#i-pin" /></svg>
                                  {{ $community->city->name ?? 'Unknown City' }}
                              </span>

                          </div>

                          {{-- Community Information --}}
                          <div class="flex flex-1 flex-col p-5">

                              <p class="text-xs font-bold uppercase tracking-[0.05em] text-brand">
                                  {{ $community->category }}
                              </p>

                              <h3 class="mt-1.5 font-display text-lg font-bold leading-7 tracking-[-0.02em]">
                                  {{ $community->name }}
                              </h3>

                              <p class="mt-2 line-clamp-2 text-sm leading-[22.75px] text-muted">
                                  {{ $community->description }}
                              </p>

                              {{-- Schedule --}}
                              <div class="mt-auto flex items-center justify-between gap-2 pt-5">

                                  <span class="inline-flex items-center gap-1.5 text-xs font-medium text-ink/60">
                                      <svg class="size-3.5">
                                          <use href="#i-users" />
                                      </svg>
                                      {{ $community->schedule ?? 'Schedule not available' }}
                                  </span>

                                  {{-- WhatsApp Button --}}
                                  @if ($community->whatsapp_url)
                                      <a
                                          href="{{ $community->whatsapp_url }}"
                                          target="_blank"
                                          rel="noopener noreferrer"
                                          class="pointer-events-auto relative z-20 inline-flex h-9 items-center gap-2 rounded-full border border-line bg-white px-4 text-sm font-semibold transition hover:border-ink/30"
                                      >
                                          Join Community
                                          <svg class="size-3.5"><use href="#i-arrow" /></svg>
                                      </a>
                                  @endif

                              </div>
                          </div>
                      </div>

                  </article>

              @empty

                  <div class="col-span-full rounded-3xl border border-dashed border-line bg-white p-10 text-center">

                      <p class="font-semibold text-ink">
                          No communities available yet.
                      </p>

                      <p class="mt-2 text-sm text-muted">
                          Check back later for new running communities!
                      </p>

                  </div>

              @endforelse

          </div>
          <p
            id="empty"
            class="mt-10 hidden rounded-3xl border border-dashed border-line bg-white p-10 text-center text-sm text-muted"
          >
            No communities match your search.
            <a
              href="userDashboard.html"
              class="font-semibold text-brand-dark hover:underline"
            >
              Reset filters
            </a>
          </p>
        </div>
@endsection