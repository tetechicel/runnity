@extends('layouts.app')
@section('content')
          <main class="min-w-0 px-4 py-8 sm:px-8 lg:px-8 lg:py-10">
        <div class="mx-auto max-w-[928px]">
          <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">
            Account
          </p>
          <h1
            class="mt-2 font-display text-4xl font-extrabold leading-tight tracking-[-0.03em] sm:text-[40px]"
          >
            Profile
          </h1>
          <p class="mt-3 text-muted">
            Manage your account information and feedback.
          </p>

          <div
            class="mt-8 grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_360px]"
          >
            <div class="space-y-6">
              <section
                class="overflow-hidden rounded-[32px] border border-line bg-white"
              >
                <div
                  class="h-28 bg-ink bg-[radial-gradient(circle_at_18%_75%,#ff7043_0,rgba(255,112,67,0.55)_22%,#242424_62%)]"
                ></div>
                <div class="px-8 pb-8">
                  <div
                    id="avatar"
                    class="-mt-[50px] grid size-[100px] place-items-center rounded-full border-4 border-white bg-gradient-to-br from-brand to-brand-soft font-display text-[40px] font-extrabold text-white"
                    aria-hidden="true"
                  >
                    @if ($user->profile_photo_path)
                      <img id="avatar-photo" src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="{{ $user->name }}" class="h-full w-full rounded-full object-cover" />
                    @else
                      <span id="avatar-initials">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                    @endif
                  </div>
                  <form id="form" action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-5">
                    @csrf
                    @method('PUT')
                    <div>
                    <label for="profile_photo" class="text-sm font-semibold text-brand-dark hover:underline">Change profile photo</label>
                    <input id="profile_photo" name="profile_photo" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="sr-only" />
                    <p class="mt-1 text-xs text-muted">JPG, JPEG, PNG, or WEBP. Maximum 2 MB.</p>
                    @error('profile_photo', 'profile')
                      <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p>
                    @enderror
                    </div>
                    <div>
                      <label for="name" class="lbl">Full Name</label
                      ><input
                        id="name"
                        name="name"
                        class="field h-12 text-base"
                        value="{{ old('name', $user->name) }}"
                        autocomplete="name"
                        required
                      />
                      @error('name', 'profile')
                        <p class="err" role="alert">{{ $message }}</p>
                      @else
                        <p class="err hidden" role="alert"></p>
                      @enderror
                    </div>
                    <div>
                      <label for="email" class="lbl">Email Address</label
                      ><input
                        id="email"
                        name="email"
                        type="email"
                        class="field h-12 bg-paper text-base"
                        value="{{ old('email', $user->email) }}"
                        aria-describedby="email-hint"
                        autocomplete="email"
                        required
                      />
                      @error('email', 'profile')
                        <p class="err" role="alert">{{ $message }}</p>
                      @else
                        <p id="email-hint" class="mt-2 text-xs text-muted">
                          You can update the email address for your account.
                        </p>
                      @enderror
                    </div>
                    @if (session('profile_success'))
                      <p id="saved" class="rounded-2xl bg-emerald-50 p-3 text-sm font-medium text-emerald-700" role="status">
                        {{ session('profile_success') }}
                      </p>
                    @endif
                    <div class="flex items-center gap-4 pt-1">
                      <button type="submit" class="btn-primary h-12 px-6">Save Changes</button>
                      <a
                        href="{{ route('user.dashboard') }}"
                        class="text-sm font-semibold text-ink transition hover:text-brand-dark"
                      >
                        Cancel
                      </a>
                    </div>
                  </form>
                </div>
              </section>

              <section class="rounded-[32px] border border-line bg-white p-8">
                <h2 class="font-display text-xl font-bold tracking-[-0.02em]">Change Password</h2>
                <p class="mt-2 text-sm text-muted">Enter your current password and choose a new one.</p>
                <form action="{{ route('user.profile.password') }}" method="POST" class="mt-5 space-y-5">
                  @csrf
                  @method('PUT')
                  <div>
                    <label for="current_password" class="lbl">Current Password</label>
                    <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="field h-12" required />
                    @error('current_password', 'password')
                      <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p>
                    @enderror
                  </div>
                  <div>
                    <label for="new_password" class="lbl">New Password</label>
                    <input id="new_password" name="new_password" type="password" autocomplete="new-password" class="field h-12" required />
                    <p class="mt-1 text-xs text-muted">At least 8 characters.</p>
                    @error('new_password', 'password')
                      <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p>
                    @enderror
                  </div>
                  <div>
                    <label for="new_password_confirmation" class="lbl">Confirm New Password</label>
                    <input id="new_password_confirmation" name="new_password_confirmation" type="password" autocomplete="new-password" class="field h-12" required />
                  </div>
                  @if (session('password_success'))
                    <p class="rounded-2xl bg-emerald-50 p-3 text-sm font-medium text-emerald-700" role="status">{{ session('password_success') }}</p>
                  @endif
                  <button type="submit" class="btn-primary h-12 px-6">Update Password</button>
                </form>
              </section>

              <div class="grid grid-cols-3 gap-4">
                <div class="rounded-[24px] border border-line bg-white p-5">
                  <span class="text-brand"
                    ><svg class="size-5"><use href="#i-flame" /></svg
                  ></span>
                  <p
                    class="mt-5 font-display text-[28px] font-extrabold leading-8 tracking-[-0.02em]"
                  >
                    {{ $currentStreak }}d
                  </p>
                  <p class="text-sm text-muted">Current streak</p>
                </div>
                <div class="rounded-[24px] border border-line bg-white p-5">
                  <span class="text-brand"
                    ><svg class="size-5"><use href="#i-circle-check" /></svg
                  ></span>
                  <p
                    class="mt-5 font-display text-[28px] font-extrabold leading-8 tracking-[-0.02em]"
                  >
                    {{ $completedSessions }}
                  </p>
                  <p class="text-sm text-muted">Completed</p>
                </div>
                <div class="rounded-[24px] border border-line bg-white p-5">
                  <span class="text-brand"
                    ><svg class="size-5"><use href="#i-ticket" /></svg
                  ></span>
                  <p
                    class="mt-5 font-display text-[28px] font-extrabold leading-8 tracking-[-0.02em]"
                  >
                    {{ $registrationCount }}
                  </p>
                  <p class="text-sm text-muted">Registrations</p>
                </div>
              </div>

              <section class="rounded-[32px] border border-line bg-white p-8">
                <p
                  class="text-[11px] font-bold uppercase tracking-[0.1em] text-brand"
                >
                  My Events
                </p>
                <div
                  class="mt-1 flex flex-wrap items-baseline justify-between gap-x-4"
                >
                  <h2 class="font-display text-xl font-bold tracking-[-0.02em]">
                    Registration status
                  </h2>
                  <p class="text-sm text-muted">
                    Updates appear after admin review.
                  </p>
                </div>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                  <div class="rounded-3xl bg-paper p-4">
                    <div class="flex items-center justify-between px-1">
                      <h3 class="font-display font-bold">Pending Events</h3>
                      <span
                        class="grid size-6 place-items-center rounded-full bg-brand-tint text-xs font-bold text-brand-dark"
                        >{{ $pendingRegistrations->count() }}</span
                      >
                    </div>

                    @forelse ($pendingRegistrations as $registration)
                      <a
                        href="{{ route('user.events.show', $registration->event->id) }}"
                        class="mt-3 block rounded-2xl bg-white p-4 transition hover:shadow-md"
                      >
                        <p class="font-display font-bold">{{ $registration->event->name }}</p>
                        <p class="mt-1 text-sm leading-[22px] text-muted">
                          {{ $registration->event->event_date->format('d M Y') }} · {{ $registration->event->location }}
                        </p>
                        <p class="mt-2 text-xs font-bold leading-4 text-brand-dark">
                          Payment proof awaiting confirmation
                        </p>
                      </a>
                    @empty
                      <p class="mt-3 rounded-2xl bg-white p-4 text-sm text-muted">
                        You don't have any pending events.
                      </p>
                    @endforelse
                  </div>
                  <div class="rounded-3xl bg-paper p-4">
                    <div class="flex items-center justify-between px-1">
                      <h3 class="font-display font-bold">To Go Events</h3>
                      <span
                        class="grid size-6 place-items-center rounded-full bg-emerald-100 text-xs font-bold text-emerald-700"
                        >{{ $toGoRegistrations->count() }}</span
                      >
                    </div>

                    @forelse ($toGoRegistrations as $registration)
                      <a
                        href="{{ route('user.events.show', $registration->event->id) }}"
                        class="mt-3 block rounded-2xl bg-white p-4 transition hover:shadow-md"
                      >
                        <p class="font-display font-bold">{{ $registration->event->name }}</p>
                        <p class="mt-1 text-sm leading-[22px] text-muted">
                          {{ $registration->event->event_date->format('d M Y') }} · {{ $registration->event->location }}
                        </p>
                        <p class="mt-2 text-xs font-bold leading-4 text-emerald-600">
                          Confirmed — see you at the start line
                        </p>
                      </a>
                    @empty
                      <p class="mt-3 rounded-2xl bg-white p-4 text-sm text-muted">
                        You don't have any upcoming confirmed events.
                      </p>
                    @endforelse
                  </div>
                </div>
              </section>
            </div>

            <aside class="space-y-5">
              <section class="rounded-[28px] border border-line bg-white p-6">
                <h2 class="font-display text-lg font-bold tracking-[-0.01em]">
                  Website rating
                </h2>
                @if ($userRating)
                  <p class="mt-2 text-sm leading-5 text-muted">
                    You rated Runnity {{ $userRating->rating }} out of 5 stars. Thank you for your feedback!
                  </p>
                @else
                  <p class="mt-2 text-sm leading-5 text-muted">
                    You haven’t rated Runnity yet. Your feedback helps us improve.
                  </p>
                @endif
                <div
                  class="mt-4 flex items-center justify-between rounded-2xl border border-line px-4 py-3 text-sm"
                >
                  <span class="text-muted">Community average</span
                  ><span class="inline-flex items-center gap-1.5"
                    ><span class="text-brand"
                      ><svg class="size-3.5"><use href="#i-star" /></svg></span
                    ><strong class="font-bold">{{ number_format($averageRating, 1) }}</strong
                    ><span class="text-muted">({{ $totalRatings }})</span></span
                  >
                </div>
                <a href="{{ route('user.rating') }}"  class="btn-primary mt-4 h-12 w-full"
                  >{{ $userRating ? 'Update Rating' : 'Rate Runnity' }}</a
                >
              </section>
              <section class="rounded-[28px] border border-line bg-white p-6">
                <a href="login.html" class="btn-outline h-12 w-full gap-2"
                  ><svg class="size-4"><use href="#i-logout" /></svg> Logout</a
                >

              </section>
            </aside>
          </div>
        </div>
      </main>
<script>
  const profilePhotoInput = document.getElementById('profile_photo');
  if (profilePhotoInput) {
    profilePhotoInput.addEventListener('change', (event) => {
      const file = event.target.files[0];
      if (!file) return;

      const preview = document.createElement('img');
      preview.id = 'avatar-photo';
      preview.alt = 'Profile photo preview';
      preview.className = 'h-full w-full rounded-full object-cover';
      preview.src = URL.createObjectURL(file);
      document.getElementById('avatar').replaceChildren(preview);
    });
  }
</script>
@endsection
