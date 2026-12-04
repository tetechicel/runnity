<div
    id="editEventModal{{ $event->id }}"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-sm"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modalTitle{{ $event->id }}"
>
    <form
            id="eventForm{{ $event->id }}"
            action="{{ route('admin.events.update', $event->id) }}"
            method="POST"
            enctype="multipart/form-data"
            class="flex max-h-[92vh] w-full max-w-[448px] flex-col rounded-[32px] bg-white shadow-[0_25px_50px_-12px_rgba(0,0,0,0.35)]"
        >
            @csrf
            @method('PUT')

            <div class="flex items-center justify-between px-7 pb-3 pt-7">
                <h2 id="modalTitle{{ $event->id }}" class="font-display text-xl font-bold tracking-[-0.02em]">
                    Edit event
                </h2>
                <button
                    type="button"
                    onclick="closeModal('editEventModal{{ $event->id }}')"
                    aria-label="Close"
                    class="grid size-9 place-items-center rounded-full text-ink/60 transition hover:bg-paper hover:text-ink"
                >
                    <svg class="size-4"><use href="#i-x" /></svg>
                </button>
            </div>

            <div class="space-y-5 overflow-y-auto px-7 pb-2 pt-3">
            <label class="lbl mb-2 block">
                Event name
                <input name="name" type="text" value="{{ $event->name }}" class="field">
            </label>
            <label class="lbl mb-2 block">
                City
                <input name="city" type="text" value="{{ $event->city }}" class="field">
            </label>
            <div class="grid grid-cols-2 gap-3">
                <label class="lbl mb-2 block min-w-0">
                    Date
                    <input name="date" type="date" value="{{ $event->event_date->format('Y-m-d') }}" class="field">
                </label>
                <label class="lbl mb-2 block min-w-0">
                    Time
                    <input name="time" type="time" value="{{ $event->event_date->format('H:i') }}" class="field">
                </label>
            </div>
            <label class="lbl mb-2 block">
                Registration deadline
                <input name="registration_deadline" type="datetime-local" value="{{ old('registration_deadline', $event->registration_deadline?->format('Y-m-d\\TH:i')) }}" class="field" required>
                @error('registration_deadline')
                    <span class="mt-1 block text-sm text-red-600" role="alert">{{ $message }}</span>
                @enderror
            </label>
            <label class="lbl mb-2 block">
                Venue
                <input name="venue" type="text" value="{{ $event->venue }}" class="field">
            </label>
            <label class="lbl mb-2 block">
                Location
                <input name="location" type="text" value="{{ $event->location }}" class="field">
            </label>
            <label class="lbl mb-2 block">
                Registration fee (IDR)
                <input name="registration_fee" type="number" min="0" value="{{ $event->registration_fee }}" class="field">
            </label>
            <label class="lbl mb-2 block">
                Categories (comma separated)
                <input name="categories" type="text" value="{{ $event->categories }}" class="field">
            </label>
            <label class="lbl mb-2 block">
                Description
                <textarea name="description" rows="4" class="field resize-none leading-6">{{ $event->description }}</textarea>
            </label>
            <label class="lbl mb-2 block">
                Poster
                @if ($event->poster)
                    <img src="{{ asset('storage/' . $event->poster) }}" alt="{{ $event->name }}" class="h-16 w-24 rounded-2xl object-cover">
                @endif
                <input name="poster" type="file" accept="image/jpeg,image/png,image/webp" class="field">
            </label>
            </div>

            <div class="px-7 pb-7 pt-5">
                <button type="submit" class="btn-primary h-12 w-full">
                    Save Event
                </button>
            </div>
    </form>
</div>
