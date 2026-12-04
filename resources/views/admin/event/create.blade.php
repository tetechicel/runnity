<div
    id="addEventModal"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-sm"
    role="dialog"
    aria-modal="true"
    aria-labelledby="event-modal-title"
>
    <form
        id="event-modal-form"
        action="{{ route('admin.events.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="flex max-h-[92vh] w-full max-w-[448px] flex-col rounded-[32px] bg-white shadow-[0_25px_50px_-12px_rgba(0,0,0,0.35)]"
    >
        @csrf

        <div class="flex items-center justify-between px-7 pb-3 pt-7">
            <h2 id="event-modal-title" class="font-display text-xl font-bold tracking-[-0.02em]">
                Add event
            </h2>
            <button
                type="button"
                onclick="closeModal('addEventModal')"
                aria-label="Close"
                class="grid size-9 place-items-center rounded-full text-ink/60 transition hover:bg-paper hover:text-ink"
            >
                <svg class="size-4"><use href="#i-x" /></svg>
            </button>
        </div>

        <div class="space-y-5 overflow-y-auto px-7 pb-2 pt-3">

            <div>
                <div class="mb-2"><label for="e-name" class="lbl mb-0">Event name</label></div>
                <input id="e-name" name="name" type="text" placeholder="Bandung Night Run" class="field" maxlength="150" value="{{ old('name') }}" required />
                <p class="err hidden" role="alert"></p>
            </div>

            <div>
                <div class="mb-2"><label for="e-city" class="lbl mb-0">City</label></div>
                <input id="e-city" name="city" type="text" placeholder="Bandung" class="field" value="{{ old('city') }}" required />
                <p class="err hidden" role="alert"></p>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <div class="mb-2"><label for="e-date" class="lbl mb-0">Date</label></div>
                    <input id="e-date" name="date" type="date" class="field" value="{{ old('date') }}" required />
                    <p class="err hidden" role="alert"></p>
                </div>
                <div>
                    <div class="mb-2"><label for="e-time" class="lbl mb-0">Time</label></div>
                    <input id="e-time" name="time" type="time" class="field" value="{{ old('time') }}" required />
                    <p class="err hidden" role="alert"></p>
                </div>
            </div>

            <div>
                <div class="mb-2"><label for="e-registration-deadline" class="lbl mb-0">Registration deadline</label></div>
                <input id="e-registration-deadline" name="registration_deadline" type="datetime-local" class="field" value="{{ old('registration_deadline') }}" required />
                @error('registration_deadline')
                    <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="mb-2"><label for="e-venue" class="lbl mb-0">Venue</label></div>
                <input id="e-venue" name="venue" type="text" placeholder="Gedung Sate" class="field" value="{{ old('venue') }}" required />
                <p class="err hidden" role="alert"></p>
            </div>

            <div>
                <div class="mb-2"><label for="e-loc" class="lbl mb-0">Location</label></div>
                <input id="e-loc" name="location" type="text" placeholder="Jl. Diponegoro No.22, Bandung" class="field" value="{{ old('location') }}" required />
                <p class="err hidden" role="alert"></p>
            </div>

            <div>
                <div class="mb-2"><label for="e-fee" class="lbl mb-0">Registration fee (IDR)</label></div>
                <input id="e-fee" name="registration_fee" type="number" class="field" min="0" step="1000" value="{{ old('registration_fee', 150000) }}" required />
                <p class="err hidden" role="alert"></p>
            </div>

            <div>
                <div class="mb-2"><label for="e-cats" class="lbl mb-0">Categories (comma separated)</label></div>
                <input id="e-cats" name="categories" type="text" class="field" value="{{ old('categories', '5K Fun Run, 10K Open') }}" />
                <p class="err hidden" role="alert"></p>
            </div>

            {{-- EVENT POSTER --}}
            <div>
                <div class="mb-2">
                    <label for="e-poster" class="lbl mb-0">Event poster</label>
                </div>
                <input
                    id="e-poster"
                    name="poster"
                    type="file"
                    accept="image/*"
                    class="field"
                />
                <p class="err hidden" role="alert"></p>
            </div>

            <div>
                <div class="mb-2"><label for="e-desc" class="lbl mb-0">Description</label></div>
                <textarea id="e-desc" name="description" rows="4" placeholder="What makes this event special?" class="field" required>{{ old('description') }}</textarea>
                <p class="err hidden" role="alert"></p>
            </div>

        </div>

        <div class="px-7 pb-7 pt-5">
            <button type="submit" class="btn-primary h-12 w-full">Save Event</button>
        </div>
    </form>
</div>
