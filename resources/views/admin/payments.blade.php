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

            @if (session('success'))
                <p role="status" class="mt-4 rounded-2xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">{{ session('success') }}</p>
            @endif
            @if (session('error'))
                <p role="alert" class="mt-4 rounded-2xl bg-red-50 px-4 py-3 text-sm font-medium text-red-700">{{ session('error') }}</p>
            @endif

            <div class="mt-4">
                <button
                    type="button"
                    onclick="openBulkApproveModal()"
                    @disabled($approvablePendingCount === 0)
                    class="btn-primary h-11 px-5 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    Approve All Payments ({{ $approvablePendingCount }})
                </button>
            </div>

            <div id="bulk-approve-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4" role="dialog" aria-modal="true" aria-labelledby="bulk-approve-title" onclick="if (event.target === this) closeBulkApproveModal()">
                <div class="w-full max-w-[440px] rounded-[28px] bg-white p-6 shadow-xl">
                    <h2 id="bulk-approve-title" class="font-display text-xl font-bold">Approve all pending payments?</h2>
                    <p class="mt-3 text-sm leading-6 text-muted">
                        This will approve <strong class="text-ink">{{ $approvablePendingCount }}</strong> pending payment(s) with uploaded payment proof.
                    </p>
                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" onclick="closeBulkApproveModal()" class="inline-flex h-11 items-center justify-center rounded-full border border-line px-5 text-sm font-semibold text-ink transition hover:bg-paper">Cancel</button>
                        <form action="{{ route('admin.registrations.approve-pending') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-primary h-11 px-5">Confirm Approve All</button>
                        </form>
                    </div>
                </div>
            </div>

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
                                    <button
                                        type="button"
                                        class="btn-primary h-11 gap-2 px-5"

                                        const proofModal = document.getElementById('proof-modal');
                                        document.body.appendChild(proofModal);

                                        onclick="openProofModal(
                                            '{{ asset('storage/' . $registration->payment_proof) }}',
                                            '{{ $registration->registration_status === 'pending' ? route('admin.registrations.approve', $registration->id) : '' }}',
                                            '{{ $registration->registration_status === 'pending' ? route('admin.registrations.reject', $registration->id) : '' }}'
                                        )"
                                    >
                                        <svg class="size-4"><use href="#i-receipt" /></svg>
                                        {{ $registration->registration_status === 'pending' ? 'Review proof' : 'View proof' }}
                                    </button>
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

    <!-- PAYMENT PROOF MODAL -->
    <div
        id="proof-modal"
        style="position: fixed; inset: 0; z-index: 99999;"
        class="hidden items-center justify-center overflow-y-auto bg-black/50 p-4 backdrop-blur-sm"
        role="dialog"
        aria-modal="true"
        aria-labelledby="proof-title"
        onclick="if(event.target === this) closeProofModal()"
    >
        <div
            style="width: min(700px, calc(100vw - 32px)); max-height: 85vh; flex: none;"
            class="relative flex flex-col overflow-hidden rounded-[28px] bg-white shadow-[0_25px_50px_-12px_rgba(0,0,0,0.35)] md:flex-row"
        >
            <!-- LEFT: PAYMENT PROOF -->
            <div class="flex min-h-0 w-full flex-col bg-paper p-5 md:w-[40%] md:p-6">
                <div class="mb-4">
                    <p class="text-xs font-bold uppercase tracking-[0.12em] text-muted">
                        Payment Proof
                    </p>
                </div>

                <div class="flex min-h-[180px] flex-1 items-center justify-center overflow-hidden rounded-2xl border border-line bg-white p-2">
                    <img
                        id="proof-image"
                        src=""
                        alt="Payment proof"
                        class="max-h-[55vh] w-full object-contain"
                    />
                </div>
                                <div class="mt-3 text-right">
                    <a
                        id="proof-open"
                        href="#"
                        target="_blank"
                        class="text-xs font-semibold text-primary transition hover:underline"
                    >
                        Open image
                    </a>
                </div>
            </div>

            <!-- RIGHT: REVIEW ACTIONS -->
            <div class="flex w-full flex-col p-6 md:w-[60%] md:p-7">                
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.12em] text-brand">
                            Registration Review
                        </p>
                        <h2 id="proof-title" class="mt-2 font-display text-xl font-bold tracking-[-0.02em]">
                            Review payment proof
                        </h2>
                        <p class="mt-2 text-sm leading-6 text-muted">
                            Check the payment proof before approving or rejecting this registration.
                        </p>
                    </div>

                    <button
                        type="button"
                        onclick="closeProofModal()"
                        class="grid size-9 shrink-0 place-items-center rounded-full text-ink/50 transition hover:bg-paper hover:text-ink"
                        aria-label="Close modal"
                    >
                        <svg class="size-5"><use href="#i-x" /></svg>
                    </button>
                </div>

                <div id="review-actions" class="mt-6 flex flex-1 flex-col">
                    <div>
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <label for="rejection-note" class="text-sm font-semibold">
                                Rejection note
                            </label>
                            <span class="text-xs text-muted">Required when rejecting</span>
                        </div>

                        <textarea
                            id="rejection-note"
                            rows="4"
                            placeholder="Explain why this payment proof is rejected..."
                            class="field mt-2 w-full resize-none"
                        ></textarea>
                    </div>

                    <div class="mt-auto flex flex-col gap-3 pt-6">
                        <form id="approve-form" method="POST" action="">
                            @csrf
                            <button type="submit" class="btn-primary h-11 w-full justify-center">
                                <svg class="size-4"><use href="#i-check" /></svg>
                                Approve Registration
                            </button>
                        </form>

                        <form id="reject-form" method="POST" action="">
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex h-11 w-full items-center justify-center rounded-full bg-red-600 px-6 text-sm font-semibold text-white transition hover:bg-red-700"
                            >
                                Reject Registration
                            </button>
                        </form>
                    </div>
                </div>

                <div id="reviewed-message" class="mt-6 hidden">
                    <p class="rounded-2xl bg-paper p-4 text-sm leading-6 text-muted">
                        This registration has already been reviewed. No further action is available.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openBulkApproveModal() {
            const modal = document.getElementById('bulk-approve-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeBulkApproveModal() {
            const modal = document.getElementById('bulk-approve-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function openProofModal(imageUrl, approveUrl, rejectUrl) {
            const modal = document.getElementById('proof-modal');
            const image = document.getElementById('proof-image');

            image.src = imageUrl;
            document.getElementById('proof-open').href = imageUrl;

            document.getElementById('approve-form').action = approveUrl;
            document.getElementById('reject-form').action = rejectUrl;

            document.getElementById('rejection-note').value = '';

            const isPending = approveUrl !== '';

            document.getElementById('review-actions').classList.toggle('hidden', !isPending);
            document.getElementById('reviewed-message').classList.toggle('hidden', isPending);

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeProofModal() {
            const modal = document.getElementById('proof-modal');

            modal.classList.add('hidden');
            modal.classList.remove('flex');

            document.getElementById('proof-image').src = '';
        }

        document.getElementById('reject-form').addEventListener('submit', function (event) {
            const note = document.getElementById('rejection-note');

            if (!note.value.trim()) {
                event.preventDefault();
                note.focus();
                note.setCustomValidity('Please provide a rejection reason.');
                note.reportValidity();
                return;
            }

            note.setCustomValidity('');

            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'rejection_note';
            hiddenInput.value = note.value.trim();

            this.appendChild(hiddenInput);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeProofModal();
            }
        });
    </script>
@endsection
