@extends('layouts.app')

@section('content')
        <div class="mx-auto max-w-[928px]">
          <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
              <p id="today" class="text-sm text-muted">&nbsp;</p>
              <h1
                id="greet"
                class="mt-1.5 font-display text-4xl font-extrabold leading-tight tracking-[-0.03em] sm:text-[40px]"
              >
                @php
                  $jam = now()->hour;
                  
                   if ($jam < 12) {
                      $sapaan = "Good morning";
                      $motivation = "Feel the morning air and get ready for a run!";
                  } elseif ($jam < 15) {
                      $sapaan = "Good afternoon";
                      $motivation = "Beat some kilometers and you're done!";
                  } elseif ($jam < 20) {
                      $sapaan = "Good evening";
                      $motivation = "Wanna run under the golden sun?";
                  } else {
                      $sapaan = "Good night";
                      $motivation = "Get some rest and recharge your batteries, see you tomorrow!";
                  }
              @endphp
              {{$sapaan}}, {{ auth()->user()->name }}!
              </h1>
              <p class="mt-2 text-muted">
                {{$motivation}}
              </p>
            </div>
            <a
              href="addTrainingSchedule.html"
              class="btn-primary mt-2 h-12 px-6"
              ><svg class="size-4"><use href="#i-calendar-plus" /></svg> Add
              Training</a
            >
          </div>

          <div class="mt-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="rounded-[28px] bg-ink p-5 text-white">
              <div class="flex items-start justify-between gap-2">
                <p class="text-sm">Current streak</p>
                <span
                  class="grid size-9 place-items-center rounded-xl bg-brand text-white"
                  ><svg class="size-[18px]"><use href="#i-flame" /></svg
                ></span>
              </div>
              <p
                class="mt-5 font-display text-[40px] font-extrabold leading-none tracking-[-0.03em]"
              >
                0<span class="ml-1.5 text-xl font-bold text-white/60"
                  >days</span
                >
              </p>
              <p class="mt-2 text-xs text-white/70">
                Complete a session to start one
              </p>
            </div>
            <div class="rounded-[28px] border border-line bg-white p-5">
              <div class="flex items-start justify-between gap-2">
                <p class="text-sm text-ink/60">Completed sessions</p>
                <span
                  class="grid size-9 place-items-center rounded-xl bg-brand-tint text-brand"
                  ><svg class="size-[18px]"><use href="#i-circle-check" /></svg
                ></span>
              </div>
              <p
                class="mt-5 font-display text-[40px] font-extrabold leading-none tracking-[-0.03em]"
              >
                0
              </p>
              <p class="mt-2 text-xs text-muted">0 km logged in total</p>
            </div>
            <div class="rounded-[28px] border border-line bg-white p-5">
              <div class="flex items-start justify-between gap-2">
                <p class="text-sm text-ink/60">Upcoming events</p>
                <span
                  class="grid size-9 place-items-center rounded-xl bg-brand-tint text-brand"
                  ><svg class="size-[18px]"><use href="#i-calendar" /></svg
                ></span>
              </div>
              <p
                class="mt-5 font-display text-[40px] font-extrabold leading-none tracking-[-0.03em]"
              >
                0
              </p>
              <p class="mt-2 text-xs text-muted">
                Events you’re registered for
              </p>
            </div>
            <div class="rounded-[28px] border border-line bg-white p-5">
              <div class="flex items-start justify-between gap-2">
                <p class="text-sm text-ink/60">Event registrations</p>
                <span
                  class="grid size-9 place-items-center rounded-xl bg-brand-tint text-brand"
                  ><svg class="size-[18px]"><use href="#i-ticket" /></svg
                ></span>
              </div>
              <p
                class="mt-5 font-display text-[40px] font-extrabold leading-none tracking-[-0.03em]"
              >
                0
              </p>
              <p class="mt-2 text-xs text-muted">All-time registrations</p>
            </div>
          </div>

          <div class="mt-8 grid gap-6 lg:grid-cols-[minmax(0,1fr)_376px]">
            <section
              class="flex flex-col items-center justify-center rounded-[28px] border border-line bg-white/60 px-8 py-14 text-center"
            >
              <span
                class="grid size-14 place-items-center rounded-2xl bg-brand-tint text-brand"
                ><svg class="size-6"><use href="#i-ticket" /></svg
              ></span>
              <h2
                class="mt-6 font-display text-xl font-bold tracking-[-0.02em]"
              >
                No upcoming events
              </h2>
              <p class="mt-2 max-w-[380px] text-sm leading-6 text-muted">
                You haven’t registered for any upcoming events yet. Find a race
                that fits your goals.
              </p>
              <a href="eventDirectory.html" class="btn-primary mt-6 h-11"
                >Explore Events</a
              >
            </section>
            <section
              class="flex flex-col rounded-[28px] border border-line bg-white p-6"
            >
              <div class="flex items-center justify-between">
                <h2 class="font-display text-xl font-bold tracking-[-0.02em]">
                  Next training
                </h2>
                <a
                  href="trainingSchedule.html"
                  class="text-sm font-semibold text-brand-dark hover:underline"
                  >View Schedule</a
                >
              </div>
              <div
                class="flex flex-1 flex-col items-center justify-center py-8 text-center"
              >
                <span
                  class="grid size-12 place-items-center rounded-2xl bg-brand-tint text-brand"
                  ><svg class="size-5"><use href="#i-calendar-check" /></svg
                ></span>
                <h3 class="mt-4 font-display text-base font-bold">
                  No planned training
                </h3>
                <p class="mt-1.5 text-sm text-muted">
                  Plan your next run to keep your streak alive.
                </p>
                <a
                  href="addTrainingSchedule.html"
                  class="btn-primary mt-5 h-10 px-6"
                  >Add Schedule</a
                >
              </div>
            </section>
          </div>

          <h2 class="mt-12 font-display text-xl font-bold tracking-[-0.02em]">
            Quick actions
          </h2>
          <div class="mt-4 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <a
              href="communities.html"
              class="group rounded-[24px] border border-line bg-white p-5 transition hover:-translate-y-0.5 hover:border-ink/30 hover:shadow-md"
            >
              <span
                class="grid size-11 place-items-center rounded-2xl bg-paper text-ink/70 transition group-hover:bg-brand-tint group-hover:text-brand"
                ><svg class="size-5"><use href="#i-compass" /></svg
              ></span>
              <p
                class="mt-5 font-display text-base font-bold leading-6 tracking-[-0.01em]"
              >
                Explore Communities
              </p>
              <p class="text-sm text-muted">Find a crew near you</p></a
            >
            <a
              href="eventDirectory.html"
              class="group rounded-[24px] border border-line bg-white p-5 transition hover:-translate-y-0.5 hover:border-ink/30 hover:shadow-md"
            >
              <span
                class="grid size-11 place-items-center rounded-2xl bg-paper text-ink/70 transition group-hover:bg-brand-tint group-hover:text-brand"
                ><svg class="size-5"><use href="#i-ticket" /></svg
              ></span>
              <p
                class="mt-5 font-display text-base font-bold leading-6 tracking-[-0.01em]"
              >
                Explore Events
              </p>
              <p class="text-sm text-muted">Register for a race</p></a
            >
            <a
              href="addTrainingSchedule.html"
              class="group rounded-[24px] border border-line bg-white p-5 transition hover:-translate-y-0.5 hover:border-ink/30 hover:shadow-md"
            >
              <span
                class="grid size-11 place-items-center rounded-2xl bg-paper text-ink/70 transition group-hover:bg-brand-tint group-hover:text-brand"
                ><svg class="size-5"><use href="#i-calendar-plus" /></svg
              ></span>
              <p
                class="mt-5 font-display text-base font-bold leading-6 tracking-[-0.01em]"
              >
                Add Training Schedule
              </p>
              <p class="text-sm text-muted">Plan your next run</p></a
            >
            <a
              href="trainingSchedule.html"
              class="group rounded-[24px] border border-line bg-white p-5 transition hover:-translate-y-0.5 hover:border-ink/30 hover:shadow-md"
            >
              <span
                class="grid size-11 place-items-center rounded-2xl bg-paper text-ink/70 transition group-hover:bg-brand-tint group-hover:text-brand"
                ><svg class="size-5"><use href="#i-calendar-check" /></svg
              ></span>
              <p
                class="mt-5 font-display text-base font-bold leading-6 tracking-[-0.01em]"
              >
                View My Schedule
              </p>
              <p class="text-sm text-muted">Track your sessions</p></a
            >
          </div>

          <div class="mt-8 grid gap-6 lg:grid-cols-[minmax(0,1fr)_376px]">
            <section class="rounded-[28px] border border-line bg-white p-6">
              <div class="flex items-center justify-between">
                <h2 class="font-display text-xl font-bold tracking-[-0.02em]">
                  My registrations
                </h2>
                <a
                  href="eventDirectory.html"
                  class="text-sm font-semibold text-brand-dark hover:underline"
                  >Browse events</a
                >
              </div>
              <div class="mt-5 rounded-2xl bg-paper px-6 py-8 text-center">
                <h3 class="font-display text-base font-bold">
                  No registration history
                </h3>
                <p class="mt-1 text-sm text-muted">
                  Events you register for will appear here.
                </p>
                <a href="eventDirectory.html" class="btn-outline mt-4 h-10 px-5"
                  >Explore Events</a
                >
              </div>
            </section>
            <section class="rounded-[28px] border border-line bg-white p-6">
              <h2 class="font-display text-xl font-bold tracking-[-0.02em]">
                Website rating
              </h2>
              <div class="mt-3 flex items-center gap-4">
                <p
                  class="font-display text-[56px] font-extrabold leading-none tracking-[-0.04em]"
                >
                  4.5
                </p>
                <div>
                  <div
                    class="flex gap-0.5 text-brand"
                    aria-label="4.5 out of 5 stars"
                  >
                    <svg class="size-4"><use href="#i-star" /></svg
                    ><svg class="size-4"><use href="#i-star" /></svg
                    ><svg class="size-4"><use href="#i-star" /></svg
                    ><svg class="size-4"><use href="#i-star" /></svg
                    ><span class="relative inline-block size-4"
                      ><span class="absolute inset-0 text-[#e3e1dc]"
                        ><svg class="size-4"><use href="#i-star" /></svg></span
                      ><span
                        class="absolute inset-y-0 left-0 w-1/2 overflow-hidden"
                        ><span class="block w-4"
                          ><svg class="size-4">
                            <use href="#i-star" /></svg></span></span
                    ></span>
                  </div>
                  <p class="mt-1 text-sm text-muted">13 total ratings</p>
                </div>
              </div>
              <div class="mt-5 rounded-2xl bg-paper p-4">
                <p class="flex items-center gap-2 text-sm font-bold">
                  <span class="text-brand"
                    ><svg class="size-4"><use href="#i-trophy" /></svg></span
                  >No rating submitted yet
                </p>
                <p class="mt-1 text-sm text-muted">
                  Share how Runnity is working for you.
                </p>
              </div>
              <a href="ratingPage.html" class="btn-primary mt-5 h-12 w-full"
                ><svg class="size-3.5"><use href="#i-star" /></svg> Rate
                Runnity</a
              >
            </section>
          </div>
        </div>
@endsection