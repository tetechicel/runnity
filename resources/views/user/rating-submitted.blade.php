@extends('layouts.app')

@section('content')

<main class="min-w-0 px-4 py-8 sm:px-8 lg:px-8 lg:py-10">
        <div
          class="mx-auto grid max-w-[928px] gap-6 lg:grid-cols-[minmax(0,1fr)_360px]"
        >
          <section
            class="flex flex-col items-center rounded-[32px] border border-line bg-white px-8 pb-16 pt-[64px] text-center sm:px-12"
          >
            <span
              class="mx-auto grid size-24 place-items-center rounded-full bg-emerald-50"
              ><span
                class="grid size-[72px] place-items-center rounded-full bg-emerald-100/70"
                ><span
                  class="grid size-10 place-items-center rounded-full border-[3px] border-emerald-500 text-emerald-500"
                  ><svg class="size-5">
                    <use href="#i-check" /></svg></span></span
            ></span>
            <h1
              class="mt-6 font-display text-[32px] font-extrabold leading-tight tracking-[-0.03em]"
            >
              Thank you for your feedback!
            </h1>
            <p class="mt-3 max-w-[380px] text-lg leading-7 text-muted">
              Your rating has been submitted. It now counts toward the Runnity
              community average.
            </p>
            <p
              class="mt-6 inline-flex items-center gap-3 rounded-full bg-paper px-5 py-3"
            >
              <span
                class="inline-flex gap-0.5 align-middle"
                role="img"
                aria-label="{{ $userRating->rating }} out of 5 stars"
              >
                @for ($i = 1; $i <= 5; $i++)
                  <span class="relative inline-block size-[18px]">
                    <span class="absolute inset-0 text-[#e3e1dc]">
                      <svg class="size-[18px]">
                        <use href="#i-star" />
                      </svg>
                    </span>
                    <span
                      class="absolute inset-y-0 left-0 overflow-hidden text-brand {{ $i <= $userRating->rating ? 'w-full' : 'w-0' }}"
                    >
                      <svg class="size-[18px]">
                        <use href="#i-star" />
                      </svg>
                    </span>
                  </span>
                @endfor
              </span>
              <strong class="text-sm font-bold">{{ $userRating->rating }}/5</strong>
            </p>
            <div class="mt-7 flex flex-wrap justify-center gap-3">
              <a href="{{ route('user.dashboard') }}" class="btn-primary h-12 px-7"
                >Back to Dashboard</a
              >
            </div>
          </section>

          <div class="space-y-5">
            <section
              class="rounded-[28px] border border-line bg-white p-6"
              aria-labelledby="sum-h"
            >
              <h2
                id="sum-h"
                class="text-[11px] font-bold uppercase tracking-[0.1em] text-muted"
              >
                Current rating summary
              </h2>
              <p class="mt-3 flex items-baseline gap-2">
                <span
                  class="font-display text-[56px] font-extrabold leading-none tracking-[-0.04em]"
                  >{{ number_format($averageRating, 1) }}</span
                ><span class="text-sm text-muted">/ 5</span>
              </p>

              <div class="mt-2">
                <span
                  class="inline-flex gap-0.5 align-middle"
                  role="img"
                  aria-label="{{ number_format($averageRating, 1) }} out of 5 stars"
                >
                  @for ($i = 1; $i <= 5; $i++)
                    @php
                        $starFill = max(0, min(100, ($averageRating - ($i - 1)) * 100));
                    @endphp
                    <span class="relative inline-block size-5">
                      <span class="absolute inset-0 text-[#e3e1dc]">
                        <svg class="size-5">
                          <use href="#i-star" />
                        </svg>
                      </span>
                      <span
                        class="absolute inset-y-0 left-0 overflow-hidden text-brand"
                        style="width: {{ $starFill }}%"
                      >
                        <svg class="size-5">
                          <use href="#i-star" />
                        </svg>
                      </span>
                    </span>
                  @endfor
                </span>
              </div>

              <p class="mt-3 text-sm text-muted">{{ $totalRatings }} total ratings</p>

              <ul class="mt-6 space-y-3">
                @for ($i = 5; $i >= 1; $i--)
                  @php
                      $percentage = $totalRatings > 0
                          ? ($ratingCounts[$i] / $totalRatings) * 100
                          : 0;
                  @endphp
                  <li class="flex items-center gap-3 text-sm">
                    <span class="w-3 font-semibold">{{ $i }}</span
                    ><span
                      class="h-2 flex-1 overflow-hidden rounded-full bg-paper"
                    ><span
                      class="block h-full rounded-full bg-brand"
                      style="width: {{ $percentage }}%"
                    ></span></span
                    ><span class="w-4 text-right text-muted">{{ $ratingCounts[$i] }}</span>
                  </li>
                @endfor
              </ul>
            </section>

            <section class="rounded-[28px] border border-line bg-white p-6">
              <h2
                class="text-[11px] font-bold uppercase tracking-[0.1em] text-muted"
              >
                Recent feedback
              </h2>

              <ul class="mt-4 space-y-4">
                @forelse ($recentFeedback as $feedback)
                  <li>
                    <div class="flex items-center justify-between gap-2">
                      <span class="text-sm font-bold">{{ $feedback->user->name }}</span
                      ><span
                        class="inline-flex gap-0.5 align-middle"
                        role="img"
                        aria-label="{{ $feedback->rating }} out of 5 stars"
                      >
                        @for ($i = 1; $i <= 5; $i++)
                          <span class="relative inline-block size-3">
                            <span class="absolute inset-0 text-[#e3e1dc]">
                              <svg class="size-3">
                                <use href="#i-star" />
                              </svg>
                            </span>
                            <span
                              class="absolute inset-y-0 left-0 overflow-hidden {{ $i <= $feedback->rating ? 'text-brand' : 'text-transparent' }} w-full"
                            >
                              <svg class="size-3">
                                <use href="#i-star" />
                              </svg>
                            </span>
                          </span>
                        @endfor
                      </span>
                    </div>
                    <p class="mt-1 text-sm leading-5 text-muted">
                      {{ $feedback->feedback }}
                    </p>
                  </li>
                @empty
                  <li class="text-sm text-muted">
                    No feedback yet.
                  </li>
                @endforelse
              </ul>
            </section>
          </div>
        </div>
      </main>

@endsection