@extends('layouts.app')

@section('content')
    <main class="min-w-0 px-4 py-8 sm:px-8 lg:px-8 lg:py-10">
        <div class="mx-auto max-w-[928px]">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">Runnity Administration</p>
            <h1 class="mt-2 font-display text-4xl font-extrabold leading-tight tracking-[-0.03em] sm:text-[40px]">Registration Review</h1>
            <p class="mt-3 text-muted">Review payment proof and monitor event registrations.</p>

            <nav role="tablist" aria-label="Admin sections" class="mt-8 flex gap-1 overflow-x-auto rounded-[24px] border border-line bg-white p-1.5">
                <a href="{{ route('admin.dashboard') }}" role="tab" aria-selected="false" class="inline-flex items-center rounded-full px-4 py-2.5 text-sm font-semibold text-ink/60 transition hover:text-ink">Overview</a>
                <a href="{{ route('admin.events') }}" role="tab" aria-selected="false" class="inline-flex items-center rounded-full px-4 py-2.5 text-sm font-semibold text-ink/60 transition hover:text-ink">Events</a>
                <a href="{{ route('admin.communities') }}" role="tab" aria-selected="false" class="inline-flex items-center rounded-full px-4 py-2.5 text-sm font-semibold text-ink/60 transition hover:text-ink">Communities</a>
                <a href="{{ route('admin.registrations') }}" role="tab" aria-selected="true" class="inline-flex items-center rounded-full bg-ink px-4 py-2.5 text-sm font-semibold text-white">Registrations<span class="ml-2 inline-grid size-[18px] place-items-center rounded-full bg-brand text-[10px] font-bold text-white">{{ $pendingCount }}</span></a>
            </nav>

            <form method="GET" action="{{ route('admin.registrations') }}" class="mt-6 flex flex-col gap-3 sm:flex-row">
                <label class="min-w-0 flex-1">
                    <span class="sr-only">Search registrations</span>
                    <input name="q" type="search" value="{{ $search }}" placeholder="Search participant, email, phone, category, or event..." class="h-[52px] w-full rounded-[24px] border border-line bg-white px-5 text-sm outline-none transition placeholder:text-muted focus:border-brand focus:ring-2 focus:ring-brand/30" />
                </label>
                <button type="submit" class="btn-primary h-[52px] px-6">Search</button>
                <a href="{{ route('admin.registrations') }}" class="inline-flex h-[52px] items-center justify-center rounded-[24px] px-5 text-sm font-semibold text-ink/60 transition hover:text-brand">Reset</a>
            </form>

            <ul class="mt-7 space-y-3">
                @forelse ($registrations as $registration)
                    @php
                        $statusClasses = match ($registration->registration_status) {
                            'approved' => 'bg-emerald-50 text-emerald-700',
                            'rejected' => 'bg-red-50 text-red-700',
                            default => 'bg-brand-tint text-brand-dark',
                        };
                    @endphp
                    <li class="rounded-[28px] border border-line bg-white p-5">
                        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                            <div class="min-w-0">
                                <p class="flex flex-wrap items-center gap-2 font-display font-bold tracking-[-0.01em]">
                                    {{ $registration->user?->name ?? $registration->full_name }}
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $statusClasses }}">{{ ucfirst($registration->registration_status) }}</span>
                                </p>
                                <p class="mt-1 text-[15px] text-muted">
                                    {{ $registration->event?->name ?? 'Event unavailable' }}
                                    @if ($registration->category)
                                        · {{ $registration->category }}
                                    @endif
                                </p>
                                <p class="mt-0.5 text-xs text-muted">{{ $registration->email }} · {{ $registration->phone }}</p>
                                <p class="mt-1 text-xs text-muted">Registered {{ $registration->created_at->format('d M Y, H:i') }}</p>
                                @if ($registration->rejection_note)
                                    <p class="mt-2 text-sm text-red-700">{{ $registration->rejection_note }}</p>
                                @endif
                            </div>
                            <div class="flex shrink-0 items-center gap-3">
                                @if ($registration->payment_proof)
                                    <a href="{{ asset('storage/' . $registration->payment_proof) }}" target="_blank" rel="noopener" class="btn-primary h-11 gap-2 px-5"><svg class="size-4"><use href="#i-receipt" /></svg>View proof</a>
                                @else
                                    <span class="rounded-xl border border-line bg-paper px-4 py-3 text-xs text-muted">No payment proof</span>
                                @endif
                            </div>
                        </div>
                    </li>
                @empty
                    <li class="rounded-3xl border border-dashed border-line bg-white p-10 text-center text-sm text-muted">
                        {{ $search ? 'No registrations match your search.' : 'No registrations have been submitted yet.' }}
                    </li>
                @endforelse
            </ul>

            <div class="mt-6">{{ $registrations->links() }}</div>
        </div>
    </main>
@endsection
