@extends('layouts.app')
@section('content')
    <main class="min-w-0 px-4 py-8 sm:px-8 lg:px-8 lg:py-10">
        <div class="mx-auto max-w-[928px]">
            {{-- BACK BUTTON --}}
            <a
                href="{{ route('user.training') }}"
                class="inline-flex items-center gap-2 text-sm font-semibold text-ink/60 transition hover:text-ink"
            >
                <svg class="size-4">
                    <use href="#i-back" />
                </svg>
                Back to My Schedule
            </a>
            {{-- HEADER --}}
            <p class="mt-6 text-xs font-bold uppercase tracking-[0.16em] text-brand">
                New Schedule
            </p>
            <h1 class="mt-2 font-display text-4xl font-extrabold leading-tight tracking-[-0.03em] sm:text-[40px]">
                Add Training Schedule
            </h1>
            <p class="mt-2 text-muted">
                Plan a run and we’ll add it to your schedule.
            </p>
            <div class="mt-8 grid gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">
                {{-- FORM --}}
                <form
                    action="{{ route('user.training.store') }}"
                    method="POST"
                    id="form"
                    class="rounded-[32px] border border-line bg-white p-8"
                >
                    @csrf
                    <div class="grid gap-x-4 gap-y-6 sm:grid-cols-2">
                        {{-- REPEAT SCHEDULE --}}
                        <div>
                            <label for="repeat_type" class="lbl">
                                Repeat Schedule
                            </label>
                            <div class="relative">
                                <select
                                    id="repeat_type"
                                    name="repeat_type"
                                    class="field appearance-none bg-paper pr-10 text-base text-ink"
                                    required
                                >
                                    <option value="once" {{ old('repeat_type', 'once') == 'once' ? 'selected' : '' }}>
                                        Once
                                    </option>
                                    <option value="daily" {{ old('repeat_type') == 'daily' ? 'selected' : '' }}>
                                        Daily
                                    </option>
                                    <option value="weekly" {{ old('repeat_type') == 'weekly' ? 'selected' : '' }}>
                                        Weekly
                                    </option>
                                    <option value="monthly" {{ old('repeat_type') == 'monthly' ? 'selected' : '' }}>
                                        Monthly
                                    </option>
                                    <option value="custom" {{ old('repeat_type') == 'custom' ? 'selected' : '' }}>
                                        Custom
                                    </option>
                                </select>
                                <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-ink/60">
                                    <svg class="size-4">
                                        <use href="#i-chevron" />
                                    </svg>
                                </span>
                            </div>
                            @error('repeat_type')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                        {{-- TRAINING DATE --}}
                        <div id="date-field">
                            <label for="date" class="lbl" id="date-label">
                                Training Date
                            </label>
                            <input
                                id="date"
                                name="training_date"
                                type="date"
                                value="{{ old('training_date') }}"
                                class="field"
                                required
                            >
                            <p class="mt-1 text-xs text-muted" id="date-description">
                                Choose the date of your training.
                            </p>
                            @error('training_date')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                        {{-- REPEAT DAYS --}}
                        <div id="repeat-days-field" class="hidden sm:col-span-2">
                            <label class="lbl">
                                Training Days
                            </label>
                            <p class="mb-3 text-xs text-muted" id="days-description">
                                Choose the day you want to train.
                            </p>
                            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                                @php
                                    $days = [
                                        'monday' => 'Monday',
                                        'tuesday' => 'Tuesday',
                                        'wednesday' => 'Wednesday',
                                        'thursday' => 'Thursday',
                                        'friday' => 'Friday',
                                        'saturday' => 'Saturday',
                                        'sunday' => 'Sunday'
                                    ];
                                @endphp
                                @foreach ($days as $value => $label)
                                    <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-line p-3 text-sm transition hover:border-brand">
                                        <input
                                            type="checkbox"
                                            name="repeat_days[]"
                                            value="{{ $value }}"
                                            class="size-4 accent-brand"
                                            {{ in_array($value, old('repeat_days', [])) ? 'checked' : '' }}
                                        >
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('repeat_days')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                            @error('repeat_days.*')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                        {{-- TRAINING TIME --}}
                        <div>
                            <label for="time" class="lbl">
                                Training Time
                            </label>
                            <input
                                id="time"
                                name="training_time"
                                type="time"
                                value="{{ old('training_time') }}"
                                class="field"
                                required
                            >
                            @error('training_time')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                        {{-- TRAINING TYPE --}}
                        <div>
                            <label for="type" class="lbl">
                                Training Type
                            </label>
                            <div class="relative">
                                <select
                                    id="type"
                                    name="training_type"
                                    class="field appearance-none bg-paper pr-10 text-base text-ink"
                                    required
                                >
                                    <option value="">Choose a type</option>
                                    <option value="Easy Run" {{ old('training_type') == 'Easy Run' ? 'selected' : '' }}>
                                        Easy Run
                                    </option>
                                    <option value="Tempo Run" {{ old('training_type') == 'Tempo Run' ? 'selected' : '' }}>
                                        Tempo Run
                                    </option>
                                    <option value="Long Run" {{ old('training_type') == 'Long Run' ? 'selected' : '' }}>
                                        Long Run
                                    </option>
                                    <option value="Recovery Run" {{ old('training_type') == 'Recovery Run' ? 'selected' : '' }}>
                                        Recovery Run
                                    </option>
                                    <option value="Interval Run" {{ old('training_type') == 'Interval Run' ? 'selected' : '' }}>
                                        Interval Run
                                    </option>
                                </select>
                                <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-ink/60">
                                    <svg class="size-4">
                                        <use href="#i-chevron" />
                                    </svg>
                                </span>
                            </div>
                            @error('training_type')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                        {{-- TARGET DISTANCE --}}
                        <div>
                            <label for="km" class="lbl">
                                Target Distance (KM)
                            </label>
                            <input
                                id="km"
                                name="target_distance"
                                type="number"
                                inputmode="decimal"
                                min="0.5"
                                max="100"
                                step="0.5"
                                value="{{ old('target_distance') }}"
                                placeholder="e.g. 5"
                                class="field"
                            >
                            @error('target_distance')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                    {{-- NOTES --}}
                    <div class="mt-6">
                        <div class="mb-2 flex items-baseline justify-between">
                            <label for="notes" class="text-sm font-medium">
                                Notes
                            </label>
                            <span class="text-xs text-muted">
                                Optional
                            </span>
                        </div>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="4"
                            maxlength="300"
                            placeholder="Pace targets, route, how you want to feel..."
                            class="field"
                        >{{ old('notes') }}</textarea>
                        <p class="mt-3 text-xs text-muted">
                            <span id="count">{{ strlen(old('notes', '')) }}</span>/300 characters
                        </p>
                        @error('notes')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                    {{-- GENERAL ERROR --}}
                    @if ($errors->any())
                        <div class="mt-4 rounded-2xl bg-red-50 p-3 text-sm font-medium text-red-700">
                            Please check the form and correct the errors.
                        </div>
                    @endif
                    {{-- BUTTONS --}}
                    <div class="mt-6 flex justify-end gap-3 border-t border-line pt-6">
                        <a
                            href="{{ route('user.training') }}"
                            class="btn-outline"
                        >
                            Cancel
                        </a>
                        <button
                            type="submit"
                            class="btn-primary"
                        >
                            Save Schedule
                        </button>
                    </div>
                </form>
                {{-- TRAINING TYPES INFORMATION --}}
                <aside class="h-fit rounded-[32px] border border-line bg-white p-5">
                    <h2 class="px-3 pt-1 text-xs font-bold uppercase tracking-[0.1em] text-muted">
                        Training Types
                    </h2>
                    <ul class="mt-5 space-y-5">
                        <li class="rounded-2xl px-3">
                            <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-bold bg-green-100 text-green-700">
                                Easy Run
                            </span>
                            <p class="mt-2 text-xs leading-5 text-muted">
                                Comfortable, conversational pace. Builds aerobic base with low fatigue.
                            </p>
                        </li>
                        <li class="rounded-2xl px-3">
                            <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-bold bg-brand-tint text-brand-dark">
                                Tempo Run
                            </span>
                            <p class="mt-2 text-xs leading-5 text-muted">
                                Comfortably hard effort for 20–40 minutes. Improves lactate threshold.
                            </p>
                        </li>
                        <li class="rounded-2xl px-3">
                            <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-bold bg-violet-100 text-violet-700">
                                Long Run
                            </span>
                            <p class="mt-2 text-xs leading-5 text-muted">
                                Your longest run of the week at an easy pace. Builds endurance.
                            </p>
                        </li>
                        <li class="rounded-2xl px-3">
                            <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-bold bg-sky-100 text-sky-700">
                                Recovery Run
                            </span>
                            <p class="mt-2 text-xs leading-5 text-muted">
                                Very easy and short. Helps your legs recover between harder days.
                            </p>
                        </li>
                        <li class="rounded-2xl px-3">
                            <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-bold bg-amber-100 text-amber-700">
                                Interval Run
                            </span>
                            <p class="mt-2 text-xs leading-5 text-muted">
                                Repeats of fast running with recovery jogs. Boosts speed and VO2 max.
                            </p>
                        </li>
                    </ul>
                </aside>
            </div>
        </div>
    </main>
    {{-- NOTES CHARACTER COUNTER --}}
    <script>
        const notes = document.getElementById('notes');
        const count = document.getElementById('count');
        notes.addEventListener('input', function () {
            count.textContent = this.value.length;
        });

        // REPEAT SCHEDULE
        const repeatType = document.getElementById('repeat_type');
        const dateField = document.getElementById('date-field');
        const dateLabel = document.getElementById('date-label');
        const dateDescription = document.getElementById('date-description');
        const repeatDaysField = document.getElementById('repeat-days-field');
        const daysDescription = document.getElementById('days-description');
        const repeatDays = document.querySelectorAll('input[name="repeat_days[]"]');

        function updateRepeatFields() {
            const type = repeatType.value;

            dateLabel.textContent = type === 'once' ? 'Training Date' : 'Start Date';

            if (type === 'once') {
                dateDescription.textContent = 'Choose the date of your training.';
            } else {
                dateDescription.textContent = 'Choose when your recurring schedule starts.';
            }

            if (type === 'weekly' || type === 'custom') {
                repeatDaysField.classList.remove('hidden');

                if (type === 'weekly') {
                    daysDescription.textContent = 'Choose one day for your weekly training.';
                } else {
                    daysDescription.textContent = 'Choose multiple days for your weekly training.';
                }
            } else {
                repeatDaysField.classList.add('hidden');
            }

            repeatDays.forEach(function (checkbox) {
                checkbox.required = type === 'weekly' || type === 'custom';
            });

            if (type === 'weekly') {
                repeatDays.forEach(function (checkbox) {
                    checkbox.addEventListener('change', function () {
                        if (this.checked) {
                            repeatDays.forEach(function (otherCheckbox) {
                                if (otherCheckbox !== checkbox) {
                                    otherCheckbox.checked = false;
                                }
                            });
                        }
                    });
                });
            }
        }

        repeatType.addEventListener('change', updateRepeatFields);

        updateRepeatFields();
    </script>
@endsection