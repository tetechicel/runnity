@extends('layouts.app')

@section('content')

<main class="min-w-0 px-4 py-8 sm:px-8 lg:px-8 lg:py-10">
        <div
          class="mx-auto grid max-w-[928px] items-start gap-6 lg:grid-cols-[minmax(0,1fr)_360px]"
        >
          <section
            class="rounded-[32px] border border-line bg-white p-8 sm:p-10"
          >
            <span
              class="grid size-14 place-items-center rounded-2xl bg-brand-tint text-brand"
              ><svg class="size-6"><use href="#i-star" /></svg
            ></span>
            <h1
              class="mt-6 font-display text-4xl font-extrabold leading-[1.1] tracking-[-0.03em] sm:text-[40px]"
            >
              How was your experience with Runnity?
            </h1>
            <p class="mt-3 text-lg leading-7 text-muted">
              Your feedback helps us improve the Runnity experience for
              everyone.
            </p>

            @php
                $selectedRating = old('rating', $userRating->rating ?? 0);
            @endphp

            <form id="form" class="mt-8" method="POST" action="{{ route('user.rating.store') }}">
              @csrf

              <p class="text-sm font-medium" id="rate-label">
                Your rating
                <span class="text-red-600" aria-hidden="true">*</span>
              </p>

              <input
                type="hidden"
                name="rating"
                id="rating"
                value="{{ $selectedRating }}"
              >

              <div
                id="picker"
                class="mt-3 flex gap-2"
                role="group"
                aria-labelledby="rate-label"
              >
                @for ($i = 1; $i <= 5; $i++)
                  <button
                    type="button"
                    class="rating-star"
                    data-rating="{{ $i }}"
                    aria-label="{{ $i }} stars"
                  >
                    <svg class="size-5 {{ $i <= $selectedRating ? 'text-brand' : 'text-[#e3e1dc]' }}">
                      <use href="#i-star" />
                    </svg>
                  </button>
                @endfor
              </div>

              <p id="value" class="mt-3 text-sm font-semibold text-brand-dark">
                {{ $selectedRating > 0 ? 'Your rating: ' . $selectedRating . ' / 5' : 'Select your rating' }}
              </p>

              @error('rating')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
              @enderror

              <div class="mt-6">
                <div class="mb-2 flex items-baseline justify-between">
                  <label for="text" class="text-sm font-medium">Feedback</label
                  ><span class="text-xs text-muted">Optional</span>
                </div>
                <textarea
                  id="text"
                  name="feedback"
                  rows="5"
                  maxlength="500"
                  class="field h-[148px]"
                  placeholder="Tell us what you think about Runnity..."
                >{{ old('feedback', $userRating->feedback ?? '') }}</textarea>
                <p class="mt-3 text-xs text-muted">
                  <span id="count">{{ strlen(old('feedback', $userRating->feedback ?? '')) }}</span>/500 characters
                </p>

                @error('feedback')
                  <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              <button
                type="submit"
                class="btn-primary mt-7 h-[52px] px-8 text-base"
              >
                Submit Rating
              </button>
            </form>
          </section>

          <div class="space-y-5 lg:mt-6">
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
                    No feedback yet. Be the first to share your experience!
                  </li>
                @endforelse
              </ul>
            </section>
          </div>
        </div>
      </main>

<script>
    const ratingInput = document.getElementById('rating');
    const ratingStars = document.querySelectorAll('.rating-star');
    const ratingValue = document.getElementById('value');
    const feedbackText = document.getElementById('text');
    const characterCount = document.getElementById('count');

    function updateStars(rating) {
        ratingStars.forEach((star) => {
            const starNumber = Number(star.dataset.rating);
            const icon = star.querySelector('svg');

            if (starNumber <= rating) {
                icon.classList.remove('text-[#e3e1dc]');
                icon.classList.add('text-brand');
            } else {
                icon.classList.remove('text-brand');
                icon.classList.add('text-[#e3e1dc]');
            }
        });

        ratingValue.textContent = rating > 0
            ? `Your rating: ${rating} / 5`
            : 'Select your rating';
    }

    ratingStars.forEach((star) => {
        star.addEventListener('click', () => {
            const rating = Number(star.dataset.rating);

            ratingInput.value = rating;
            updateStars(rating);
        });
    });

    feedbackText.addEventListener('input', () => {
        characterCount.textContent = feedbackText.value.length;
    });

    updateStars(Number(ratingInput.value));
</script>

@endsection