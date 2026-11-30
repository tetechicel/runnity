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
            <div id="form" class="mt-8">
              <p class="text-sm font-medium" id="rate-label">
                Your rating
                <span class="text-red-600" aria-hidden="true">*</span>
              </p>
              <div
                id="picker"
                class="mt-3 flex gap-2"
                role="group"
                aria-labelledby="rate-label"
              >
                <svg class="size-5 text-brand" aria-hidden="true">
                  <use href="#i-star" /></svg
                ><svg class="size-5 text-brand" aria-hidden="true">
                  <use href="#i-star" /></svg
                ><svg class="size-5 text-brand" aria-hidden="true">
                  <use href="#i-star" /></svg
                ><svg class="size-5 text-brand" aria-hidden="true">
                  <use href="#i-star" /></svg
                ><svg class="size-5 text-brand" aria-hidden="true">
                  <use href="#i-star" />
                </svg>
              </div>
              <p id="value" class="mt-3 text-sm font-semibold text-brand-dark">
                Sample rating: 5 / 5
              </p>

              <div class="mt-6">
                <div class="mb-2 flex items-baseline justify-between">
                  <label for="text" class="text-sm font-medium">Feedback</label
                  ><span class="text-xs text-muted">Optional</span>
                </div>
                <textarea
                  id="text"
                  rows="5"
                  maxlength="500"
                  class="field h-[148px]"
                  placeholder="Tell us what you think about Runnity..."
                ></textarea>
                <p class="mt-3 text-xs text-muted">
                  <span id="count">0</span>/500 characters
                </p>
              </div>
              <a
                href="rateSubmitted.html"
                class="btn-primary mt-7 h-[52px] px-8 text-base"
              >
                Submit Rating
              </a>
            </div>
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
                  >4.5</span
                ><span class="text-sm text-muted">/ 5</span>
              </p>
              <div class="mt-2">
                <span
                  class="inline-flex gap-0.5 align-middle"
                  role="img"
                  aria-label="4.5 out of 5 stars"
                  ><span class="relative inline-block size-5"
                    ><span class="absolute inset-0 text-[#e3e1dc]"
                      ><svg class="size-5">
                        <use href="#i-star" /></svg></span
                    ><span
                      class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                      ><svg class="size-5">
                        <use href="#i-star" /></svg></span></span
                  ><span class="relative inline-block size-5"
                    ><span class="absolute inset-0 text-[#e3e1dc]"
                      ><svg class="size-5">
                        <use href="#i-star" /></svg></span
                    ><span
                      class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                      ><svg class="size-5">
                        <use href="#i-star" /></svg></span></span
                  ><span class="relative inline-block size-5"
                    ><span class="absolute inset-0 text-[#e3e1dc]"
                      ><svg class="size-5">
                        <use href="#i-star" /></svg></span
                    ><span
                      class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                      ><svg class="size-5">
                        <use href="#i-star" /></svg></span></span
                  ><span class="relative inline-block size-5"
                    ><span class="absolute inset-0 text-[#e3e1dc]"
                      ><svg class="size-5">
                        <use href="#i-star" /></svg></span
                    ><span
                      class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                      ><svg class="size-5">
                        <use href="#i-star" /></svg></span></span
                  ><span class="relative inline-block size-5"
                    ><span class="absolute inset-0 text-[#e3e1dc]"
                      ><svg class="size-5">
                        <use href="#i-star" /></svg></span
                    ><span
                      class="absolute inset-y-0 left-0 overflow-hidden text-brand w-1/2"
                      ><svg class="size-5">
                        <use href="#i-star" /></svg></span></span
                ></span>
              </div>
              <p class="mt-3 text-sm text-muted">12 total ratings</p>
              <ul class="mt-6 space-y-3">
                <li class="flex items-center gap-3 text-sm">
                  <span class="w-3 font-semibold">5</span
                  ><span
                    class="h-2 flex-1 overflow-hidden rounded-full bg-paper"
                    ><span
                      class="block h-full rounded-full bg-brand w-[58%]"
                    ></span></span
                  ><span class="w-4 text-right text-muted">7</span>
                </li>
                <li class="flex items-center gap-3 text-sm">
                  <span class="w-3 font-semibold">4</span
                  ><span
                    class="h-2 flex-1 overflow-hidden rounded-full bg-paper"
                    ><span
                      class="block h-full rounded-full bg-brand w-[33%]"
                    ></span></span
                  ><span class="w-4 text-right text-muted">4</span>
                </li>
                <li class="flex items-center gap-3 text-sm">
                  <span class="w-3 font-semibold">3</span
                  ><span
                    class="h-2 flex-1 overflow-hidden rounded-full bg-paper"
                    ><span
                      class="block h-full rounded-full bg-brand w-[8%]"
                    ></span></span
                  ><span class="w-4 text-right text-muted">1</span>
                </li>
                <li class="flex items-center gap-3 text-sm">
                  <span class="w-3 font-semibold">2</span
                  ><span
                    class="h-2 flex-1 overflow-hidden rounded-full bg-paper"
                    ><span
                      class="block h-full rounded-full bg-brand w-0"
                    ></span></span
                  ><span class="w-4 text-right text-muted">0</span>
                </li>
                <li class="flex items-center gap-3 text-sm">
                  <span class="w-3 font-semibold">1</span
                  ><span
                    class="h-2 flex-1 overflow-hidden rounded-full bg-paper"
                    ><span
                      class="block h-full rounded-full bg-brand w-0"
                    ></span></span
                  ><span class="w-4 text-right text-muted">0</span>
                </li>
              </ul>
            </section>
            <section class="rounded-[28px] border border-line bg-white p-6">
              <h2
                class="text-[11px] font-bold uppercase tracking-[0.1em] text-muted"
              >
                Recent feedback
              </h2>
              <ul class="mt-4 space-y-4">
                <li>
                  <div class="flex items-center justify-between gap-2">
                    <span class="text-sm font-bold">Putri Anggraini</span
                    ><span
                      class="inline-flex gap-0.5 align-middle"
                      role="img"
                      aria-label="5 out of 5 stars"
                      ><span class="relative inline-block size-3"
                        ><span class="absolute inset-0 text-[#e3e1dc]"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span
                        ><span
                          class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span></span
                      ><span class="relative inline-block size-3"
                        ><span class="absolute inset-0 text-[#e3e1dc]"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span
                        ><span
                          class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span></span
                      ><span class="relative inline-block size-3"
                        ><span class="absolute inset-0 text-[#e3e1dc]"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span
                        ><span
                          class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span></span
                      ><span class="relative inline-block size-3"
                        ><span class="absolute inset-0 text-[#e3e1dc]"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span
                        ><span
                          class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span></span
                      ><span class="relative inline-block size-3"
                        ><span class="absolute inset-0 text-[#e3e1dc]"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span
                        ><span
                          class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span></span
                    ></span>
                  </div>
                  <p class="mt-1 text-sm leading-5 text-muted">
                    Found my running group in Bogor within a day. The event
                    registration is super smooth!
                  </p>
                </li>
                <li>
                  <div class="flex items-center justify-between gap-2">
                    <span class="text-sm font-bold">Dimas Saputra</span
                    ><span
                      class="inline-flex gap-0.5 align-middle"
                      role="img"
                      aria-label="5 out of 5 stars"
                      ><span class="relative inline-block size-3"
                        ><span class="absolute inset-0 text-[#e3e1dc]"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span
                        ><span
                          class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span></span
                      ><span class="relative inline-block size-3"
                        ><span class="absolute inset-0 text-[#e3e1dc]"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span
                        ><span
                          class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span></span
                      ><span class="relative inline-block size-3"
                        ><span class="absolute inset-0 text-[#e3e1dc]"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span
                        ><span
                          class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span></span
                      ><span class="relative inline-block size-3"
                        ><span class="absolute inset-0 text-[#e3e1dc]"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span
                        ><span
                          class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span></span
                      ><span class="relative inline-block size-3"
                        ><span class="absolute inset-0 text-[#e3e1dc]"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span
                        ><span
                          class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span></span
                    ></span>
                  </div>
                  <p class="mt-1 text-sm leading-5 text-muted">
                    The streak feature keeps me honest. Five weeks in and still
                    going.
                  </p>
                </li>
                <li>
                  <div class="flex items-center justify-between gap-2">
                    <span class="text-sm font-bold">Ayu Lestari</span
                    ><span
                      class="inline-flex gap-0.5 align-middle"
                      role="img"
                      aria-label="4 out of 5 stars"
                      ><span class="relative inline-block size-3"
                        ><span class="absolute inset-0 text-[#e3e1dc]"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span
                        ><span
                          class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span></span
                      ><span class="relative inline-block size-3"
                        ><span class="absolute inset-0 text-[#e3e1dc]"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span
                        ><span
                          class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span></span
                      ><span class="relative inline-block size-3"
                        ><span class="absolute inset-0 text-[#e3e1dc]"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span
                        ><span
                          class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span></span
                      ><span class="relative inline-block size-3"
                        ><span class="absolute inset-0 text-[#e3e1dc]"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span
                        ><span
                          class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span></span
                      ><span class="relative inline-block size-3"
                        ><span class="absolute inset-0 text-[#e3e1dc]"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span
                        ><span
                          class="absolute inset-y-0 left-0 overflow-hidden text-brand w-0"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span></span
                    ></span>
                  </div>
                  <p class="mt-1 text-sm leading-5 text-muted">
                    Clean and easy to use. Would love more communities in Bali.
                  </p>
                </li>
                <li>
                  <div class="flex items-center justify-between gap-2">
                    <span class="text-sm font-bold">Bagus Wicaksono</span
                    ><span
                      class="inline-flex gap-0.5 align-middle"
                      role="img"
                      aria-label="5 out of 5 stars"
                      ><span class="relative inline-block size-3"
                        ><span class="absolute inset-0 text-[#e3e1dc]"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span
                        ><span
                          class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span></span
                      ><span class="relative inline-block size-3"
                        ><span class="absolute inset-0 text-[#e3e1dc]"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span
                        ><span
                          class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span></span
                      ><span class="relative inline-block size-3"
                        ><span class="absolute inset-0 text-[#e3e1dc]"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span
                        ><span
                          class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span></span
                      ><span class="relative inline-block size-3"
                        ><span class="absolute inset-0 text-[#e3e1dc]"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span
                        ><span
                          class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span></span
                      ><span class="relative inline-block size-3"
                        ><span class="absolute inset-0 text-[#e3e1dc]"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span
                        ><span
                          class="absolute inset-y-0 left-0 overflow-hidden text-brand w-full"
                          ><svg class="size-3">
                            <use href="#i-star" /></svg></span></span
                    ></span>
                  </div>
                  <p class="mt-1 text-sm leading-5 text-muted">
                    Registered for Jakarta City Run in under a minute. Great
                    experience.
                  </p>
                </li>
              </ul>
            </section>
          </div>
        </div>
      </main>
@endsection