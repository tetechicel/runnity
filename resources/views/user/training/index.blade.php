@extends('layouts.app')
@section('content')
    <main class="min-w-0 px-4 py-8 sm:px-8 lg:px-8 lg:py-10">
        <div class="mx-auto max-w-[928px]">
            {{-- HEADER --}}
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">
                        Training
                    </p>
                    <h1 class="mt-2 font-display text-4xl font-extrabold leading-tight tracking-[-0.03em] sm:text-[40px]">
                        My Training Schedule
                    </h1>
                    <p class="mt-3 text-muted">
                        Plan your runs, mark them complete and keep your streak going.
                    </p>
                </div>
                <a
                    href="{{ route('user.add.training') }}"
                    class="btn-primary mt-3 h-12 px-6"
                >
                    <svg class="size-4">
                        <use href="#i-calendar-plus" />
                    </svg>
                    Add Schedule
                </a>
            </div>
              @if (session('success'))
                  <p class="mt-4 rounded-2xl bg-emerald-50 p-3 text-sm font-medium text-emerald-700">
                      {{ session('success') }}
                  </p>
              @endif

              @if (session('error'))
                  <p class="mt-4 rounded-2xl bg-red-50 p-3 text-sm font-medium text-red-700">
                      {{ session('error') }}
                  </p>
              @endif

              @if ($errors->any())
                  <p class="mt-4 rounded-2xl bg-red-50 p-3 text-sm font-medium text-red-700">
                      {{ $errors->first() }}
                  </p>
              @endif
            {{-- STATISTICS --}}
            <div class="mt-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
                {{-- CURRENT STREAK --}}
                <div class="rounded-[28px] bg-ink p-5 text-white">
                    <div class="flex items-center gap-3">
                        <span class="grid size-9 place-items-center rounded-xl bg-brand">
                            <svg class="size-[18px]">
                                <use href="#i-flame" />
                            </svg>
                        </span>
                        <p class="text-sm">Current streak</p>
                    </div>
                    <p class="mt-5 font-display text-[40px] font-extrabold leading-none tracking-[-0.03em]">
                        {{ $currentStreak }}<span class="ml-1.5 text-xl font-bold text-white/60">day</span>
                    </p>
                    <p class="mt-3 text-xs text-white/60">
                        Keep your training consistent!
                    </p>
                </div>
                {{-- COMPLETED SESSIONS --}}
                <div class="rounded-[28px] border border-line bg-white p-5">
                    <div class="flex items-center gap-3">
                        <span class="grid size-9 place-items-center rounded-xl bg-brand-tint text-brand">
                            <svg class="size-[18px]">
                                <use href="#i-circle-check" />
                            </svg>
                        </span>
                        <p class="text-sm text-ink/60">Completed sessions</p>
                    </div>
                    <p class="mt-5 font-display text-[40px] font-extrabold leading-none tracking-[-0.03em]">
                        {{ $completedSessions }}
                    </p>
                </div>
                {{-- PLANNED SESSIONS --}}
                <div class="rounded-[28px] border border-line bg-white p-5">
                    <div class="flex items-center gap-3">
                        <span class="grid size-9 place-items-center rounded-xl bg-brand-tint text-brand">
                            <svg class="size-[18px]">
                                <use href="#i-calendar" />
                            </svg>
                        </span>
                        <p class="text-sm text-ink/60">Planned sessions</p>
                    </div>
                    <p class="mt-5 font-display text-[40px] font-extrabold leading-none tracking-[-0.03em]">
                        {{ $plannedSessions }}
                    </p>
                </div>
                {{-- BEST STREAK --}}
                <div class="rounded-[28px] border border-line bg-white p-5">
                    <div class="flex items-center gap-3">
                        <span class="grid size-9 place-items-center rounded-xl bg-brand-tint text-brand">
                            <svg class="size-[18px]">
                                <use href="#i-trophy" />
                            </svg>
                        </span>
                        <p class="text-sm text-ink/60">Best streak</p>
                    </div>
                    <p class="mt-5 font-display text-[40px] font-extrabold leading-none tracking-[-0.03em]">
                        {{ $bestStreak }}<span class="ml-1.5 text-xl font-bold text-ink/50">day</span>                    
                    </p>
                </div>
            </div>
            <p class="mt-4 text-xs text-muted">
                Streaks count consecutive calendar days on which you marked at least
                one session as completed. Completion is based on your own check-in.
            </p>
            {{-- FILTER TABS --}}
            <div
                id="tabs"
                role="tablist"
                aria-label="Filter sessions"
                class="mt-7 inline-flex gap-1 rounded-full border border-line bg-white p-1"
            >
                <button
                    type="button"
                    data-filter="all"
                    class="filter-btn rounded-full bg-ink px-4 py-2 text-sm font-semibold text-white"
                >
                    All sessions
                </button>
                <button
                    type="button"
                    data-filter="planned"
                    class="filter-btn rounded-full px-4 py-2 text-sm font-semibold text-ink/60"
                >
                    Planned
                </button>
                <button
                    type="button"
                    data-filter="completed"
                    class="filter-btn rounded-full px-4 py-2 text-sm font-semibold text-ink/60"
                >
                    Completed
                </button>
            </div>
            {{-- PLANNED SESSIONS --}}
            <section id="planned-sec" class="mt-8">
                <h2 class="font-display text-xl font-bold tracking-[-0.02em]">
                    Planned
                    <span class="ml-1 text-base font-medium text-muted">
                        ({{ $trainings->count() }})
                    </span>
                </h2>
                <ul class="mt-4 space-y-4">
                    @forelse ($trainings->where('status', 'planned') as $training)
                        <li class="flex flex-wrap items-center justify-between gap-4 rounded-[28px] border border-line bg-white p-5">
                            <div class="flex min-w-0 flex-1 gap-4">
                              {{-- DATE --}}
                              <span class="flex size-16 shrink-0 flex-col items-center justify-center rounded-2xl bg-paper">
                                  <span class="text-[10px] font-bold leading-4 tracking-[0.1em] text-brand">
                                      {{ strtoupper($training->nextTrainingDate->format('M')) }}
                                  </span>
                                  <span class="font-display text-2xl font-extrabold leading-6">
                                      {{ $training->nextTrainingDate->format('d') }}
                                  </span>
                                  <span class="text-[10px] leading-4 text-muted">
                                      {{ strtoupper($training->nextTrainingDate->format('D')) }}
                                  </span>
                              </span>
                                {{-- TRAINING INFORMATION --}}
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="rounded-full bg-brand-tint px-2.5 py-1 text-xs font-bold text-brand-dark">
                                            {{ $training->training_type }}
                                        </span>
                                        <span class="rounded-full bg-paper px-2.5 py-1 text-xs font-semibold text-ink/70">
                                            Planned
                                        </span>
                                    </div>
                                    <p class="mt-2.5 flex flex-wrap items-center gap-x-5 gap-y-1 text-[15px] text-ink/70">
                                          @if ($training->target_distance)
                                              <span>
                                                  <strong class="font-bold text-ink">
                                                      {{ $training->target_distance }} km
                                                  </strong>
                                              </span>
                                          @endif
                                          <span>
                                              {{ substr($training->training_time, 0, 5) }}
                                          </span>
                                          <span>
                                              {{ $training->nextTrainingDate->format('l, d F Y') }}
                                          </span>
                                      </p>
                                      <p class="mt-1.5 text-xs font-medium text-muted">
                                          @switch($training->repeat_type)
                                              @case('once')
                                                  One-time training
                                                  @break
                                              @case('daily')
                                                  Repeats every day
                                                  @break
                                              @case('weekly')
                                                  Every {{ ucfirst($training->repeat_days[0] ?? '') }}
                                                  @break
                                              @case('monthly')
                                                  Repeats every month
                                                  @break
                                              @case('custom')
                                                  Every {{ collect($training->repeat_days)->map(fn($day) => ucfirst($day))->join(', ') }}
                                                  @break
                                          @endswitch
                                      </p>
                                    @if ($training->notes)
                                        <p class="mt-1.5 text-sm text-muted">
                                            {{ $training->notes }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                            {{-- ACTION BUTTONS --}}
                            <div class="flex items-center gap-2">
                                {{-- COMPLETE BUTTON --}}
                                @if ($training->nextTrainingDate->isToday())
                                    <form
                                        action="{{ route('user.training.complete', $training->id) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        <input
                                            type="hidden"
                                            name="scheduled_date"
                                            value="{{ $training->nextTrainingDate->format('Y-m-d') }}"
                                        >
                                        <button
                                            type="submit"
                                            title="Complete training"
                                            class="grid size-11 place-items-center rounded-full bg-brand text-white transition hover:bg-brand-dark"
                                        >
                                            <svg class="size-6" viewBox="0 0 24 24" fill="none">
                                                <circle cx="12" cy="12" r="9" stroke="#ffffff" stroke-width="2" />
                                                <path d="m8 12 2.5 2.5L16 9" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </button>
                                    </form>
                                @else
                                    <button
                                        type="button"
                                        title="Training not available yet"
                                        class="grid size-11 cursor-not-allowed place-items-center rounded-full bg-slate-100"
                                        disabled
                                    >
                                        <svg class="size-10" viewBox="0 0 24 24" fill="none">
                                            <circle cx="12" cy="12" r="10" stroke="#e2e8f0" stroke-width="1.5" />
                                            <path d="m8 12 2.5 2.5L16 9" stroke="#e2e8f0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                @endif

                                {{-- DELETE BUTTON --}}
                                <form
                                    action="{{ route('user.training.destroy', $training->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this training schedule?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        title="Delete training"
                                        class="grid size-11 place-items-center rounded-full bg-red-50 text-red-600 transition hover:bg-red-100"
                                    >
                                        <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </li>
                    @empty
                        <li class="rounded-[28px] border border-dashed border-line bg-white p-8 text-center">
                            <p class="font-semibold text-ink">
                                No planned sessions yet.
                            </p>
                            <p class="mt-1 text-sm text-muted">
                                Start planning your next running session!
                            </p>
                        </li>
                    @endforelse
                </ul>
            </section>
                        {{-- COMPLETED SESSIONS --}}
            <section id="done-sec" class="mt-10">
                <h2 class="font-display text-xl font-bold tracking-[-0.02em]">
                    Completed
                    <span class="ml-1 text-base font-medium text-muted">
                        ({{ $completedTrainings->count() }})
                    </span>
                </h2>
                <ul class="mt-4 space-y-4">
                    @forelse ($completedTrainings as $completion)
                        <li class="flex flex-wrap items-center justify-between gap-4 rounded-[28px] border border-line bg-white p-5">
                            <div class="flex min-w-0 flex-1 gap-4">
                                {{-- DATE --}}
                                <span class="flex size-16 shrink-0 flex-col items-center justify-center rounded-2xl bg-emerald-50">
                                    <span class="text-[10px] font-bold leading-4 tracking-[0.1em] text-emerald-600">
                                        {{ strtoupper($completion->scheduled_date->format('M')) }}
                                    </span>
                                    <span class="font-display text-2xl font-extrabold leading-6 text-emerald-700">
                                        {{ $completion->scheduled_date->format('d') }}
                                    </span>
                                    <span class="text-[10px] leading-4 text-emerald-600">
                                        {{ strtoupper($completion->scheduled_date->format('D')) }}
                                    </span>
                                </span>

                                {{-- TRAINING INFORMATION --}}
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="rounded-full bg-brand-tint px-2.5 py-1 text-xs font-bold text-brand-dark">
                                            {{ $completion->trainingSchedule->training_type }}
                                        </span>
                                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                            Completed
                                        </span>
                                    </div>

                                    <p class="mt-2.5 flex flex-wrap items-center gap-x-5 gap-y-1 text-[15px] text-ink/70">
                                        @if ($completion->trainingSchedule->target_distance)
                                            <span>
                                                <strong class="font-bold text-ink">
                                                    {{ $completion->trainingSchedule->target_distance }} km
                                                </strong>
                                            </span>
                                        @endif
                                        <span>
                                            {{ substr($completion->trainingSchedule->training_time, 0, 5) }}
                                        </span>
                                        <span>
                                            {{ $completion->scheduled_date->format('l, d F Y') }}
                                        </span>
                                    </p>

                                    @if ($completion->trainingSchedule->notes)
                                        <p class="mt-1.5 text-sm text-muted">
                                            {{ $completion->trainingSchedule->notes }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="rounded-[28px] border border-dashed border-line bg-white p-8 text-center">
                            <p class="font-semibold text-ink">
                                No completed sessions yet.
                            </p>
                            <p class="mt-1 text-sm text-muted">
                                Complete your first training session to see it here!
                            </p>
                        </li>
                    @endforelse
                </ul>
            </section>
        </div>
    </main>
        <script>
        const filterButtons = document.querySelectorAll('.filter-btn');
        const plannedSection = document.getElementById('planned-sec');
        const completedSection = document.getElementById('done-sec');

        filterButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                const filter = this.dataset.filter;

                filterButtons.forEach(function (btn) {
                    btn.classList.remove('bg-ink', 'text-white');
                    btn.classList.add('text-ink/60');
                });

                this.classList.add('bg-ink', 'text-white');
                this.classList.remove('text-ink/60');

                plannedSection.classList.toggle(
                    'hidden',
                    filter === 'completed'
                );

                completedSection.classList.toggle(
                    'hidden',
                    filter === 'planned'
                );
            });
        });
    </script>
@endsection
