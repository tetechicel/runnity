@extends('layouts.app')
@section('content')
<main class="min-w-0 px-4 py-8 sm:px-8 lg:px-8 lg:py-10">
    <div id="root" class="mx-auto max-w-[928px]">
        <a
            href="{{ route('user.events.show', $event->id) }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-ink/60 transition hover:text-ink"
        >
            <svg class="size-4"><use href="#i-back" /></svg>
            Back to event
        </a>
        <p class="mt-6 text-xs font-bold uppercase tracking-[0.16em] text-brand">
            Event registration
        </p>
        <h1 class="mt-2 font-display text-4xl font-extrabold leading-tight tracking-[-0.03em] sm:text-[40px]">
            Register for {{ $event->name }}
        </h1>
        <p class="mt-3 max-w-[580px] leading-6 text-muted">
            Complete the registration form below to join this event.
        </p>
        <div class="mt-8 grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">
            <div class="rounded-[32px] border border-line bg-white p-8">
                <form
                    action="{{ route('user.events.register', $event->id) }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-6"
                >
                    @csrf
                    <div>
                        <label class="lbl" for="event-name">Event Name</label>
                        <input
                            id="event-name"
                            class="field bg-paper text-base"
                            value="{{ $event->name }}"
                            readonly
                        />
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="lbl" for="name">Full Name</label>
                            <input
                                id="name"
                                class="field bg-paper text-base"
                                value="{{ $user->name }}"
                                readonly
                            />
                        </div>
                        <div>
                            <label class="lbl" for="email">Email Address</label>
                            <input
                                id="email"
                                type="email"
                                class="field bg-paper text-base"
                                value="{{ $user->email }}"
                                readonly
                            />
                        </div>
                    </div>
                    @if ($event->registration_fee > 0)
                        <div class="rounded-2xl border border-brand/25 bg-brand-tint p-5">
                            <p class="text-sm font-bold text-brand-dark">
                                Payment Instructions
                            </p>
                            <p class="mt-1 text-sm leading-6 text-ink/70">
                                {{ $event->payment_instructions ?? 'Please contact the event organizer for payment instructions.' }}
                            </p>
                            <p class="mt-3 font-display text-[32px] font-extrabold leading-9 tracking-[-0.02em]">
                                Rp {{ number_format($event->registration_fee, 0, ',', '.') }}
                            </p>
                        </div>
                    @else
                        <div class="rounded-2xl border border-green-200 bg-green-50 p-5">
                            <p class="text-sm font-bold text-green-700">
                                Free Registration
                            </p>
                            <p class="mt-1 text-sm text-green-700">
                                This event does not require any payment.
                            </p>
                        </div>
                    @endif
                    @if ($event->registration_fee > 0)
                        <div>
                            <label class="lbl" for="payment_proof">
                                Payment Proof
                            </label>
                            <input
                                id="payment_proof"
                                type="file"
                                name="payment_proof"
                                accept=".jpg,.jpeg,.png"
                                class="field text-base"
                                required
                            />
                            <p class="mt-2 text-xs text-muted">
                                Upload JPG, JPEG, or PNG. Maximum file size: 2 MB.
                            </p>
                            @error('payment_proof')
                                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="lbl" for="phone">
                                Phone Number
                            </label>
                            <input
                                id="phone"
                                type="tel"
                                name="phone"
                                value="{{ old('phone') }}"
                                class="field text-base"
                                placeholder="Enter your phone number"
                                required
                            />
                            @error('phone')
                                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="lbl" for="category">
                                Participant Category
                            </label>
                            <select
                                id="category"
                                name="category"
                                class="field bg-paper text-base"
                            >
                                <option value="">Select Category</option>
                                @foreach (array_filter(preg_split('/[,;|]+/', $event->categories ?? '')) as $category)
                                    <option
                                        value="{{ trim($category) }}"
                                        @selected(old('category') === trim($category))
                                    >
                                        {{ trim($category) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category')
                                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 border-t border-line pt-6">
                        <a
                            href="{{ route('user.events.show', $event->id) }}"
                            class="btn-outline h-12"
                        >
                            Cancel
                        </a>
                        <button
                            type="submit"
                            class="btn-primary h-12 px-6"
                        >
                            Submit Registration
                        </button>
                    </div>
                </form>
            </div>
            <aside class="overflow-hidden rounded-[32px] border border-line bg-white">
                <div class="relative h-[160px] bg-gradient-to-br from-brand-tint to-brand/20">
                    @if ($event->poster)
                        <img
                            src="{{ asset('storage/' . $event->poster) }}"
                            alt="{{ $event->name }}"
                            class="size-full object-cover"
                        />
                    @endif
                </div>
                <div class="p-6">
                    <h2 class="font-display text-xl font-bold tracking-[-0.02em]">
                        {{ $event->name }}
                    </h2>
                    <ul class="mt-4 space-y-3 text-[15px] text-ink/70">
                        <li>
                            {{ $event->event_date->format('l, d F Y') }}
                        </li>
                        <li>
                            {{ $event->event_date->format('H:i') }} WIB
                        </li>
                        <li>
                            {{ $event->venue }}, {{ $event->city }}
                        </li>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</main>
@endsection