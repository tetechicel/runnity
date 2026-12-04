@extends('layouts.app')

@section('content')
    <main class="min-w-0 px-4 py-8 sm:px-8 lg:px-8 lg:py-10">
        <div class="mx-auto max-w-[928px]">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">Account</p>
            <h1 class="mt-2 font-display text-4xl font-extrabold leading-tight tracking-[-0.03em] sm:text-[40px]">My Profile</h1>
            <p class="mt-3 text-muted">Manage your personal information and account security.</p>

            @if (session('profile_success'))
                <div class="mt-6 rounded-2xl bg-emerald-50 p-4 text-sm font-medium text-emerald-700" role="status">{{ session('profile_success') }}</div>
            @endif
            @if (session('password_success'))
                <div class="mt-6 rounded-2xl bg-emerald-50 p-4 text-sm font-medium text-emerald-700" role="status">{{ session('password_success') }}</div>
            @endif

            <div class="mt-8 grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">
                <div class="space-y-6">
                    <section class="rounded-[28px] border border-line bg-white p-6 sm:p-8">
                        <div>
                            <h2 class="font-display text-xl font-bold tracking-[-0.02em]">Profile Information</h2>
                            <p class="mt-1 text-sm text-muted">Update your name, email, and profile photo.</p>
                        </div>

                        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-5">
                            @csrf
                            @method('PUT')

                            <div class="flex flex-wrap items-center gap-5">
                                <div class="grid size-24 shrink-0 place-items-center overflow-hidden rounded-full border border-line bg-gradient-to-br from-brand to-brand-soft font-display text-3xl font-extrabold text-white">
                                    @if ($user->profile_photo_path)
                                        <img id="profile-photo-preview" src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                                    @else
                                        <img id="profile-photo-preview" src="" alt="Profile photo preview" class="hidden h-full w-full object-cover">
                                        <svg id="profile-photo-default" class="size-10"><use href="#i-user" /></svg>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <label for="profile_photo" class="lbl">Profile photo</label>
                                    <input id="profile_photo" name="profile_photo" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="field">
                                    <p class="mt-1 text-xs text-muted">JPG, JPEG, PNG, or WEBP. Maximum 2 MB.</p>
                                    @error('profile_photo', 'profile')
                                        <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label for="name" class="lbl">Full name</label>
                                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" autocomplete="name" class="field h-12 text-base" required>
                                @error('name', 'profile')
                                    <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="lbl">Email address</label>
                                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" autocomplete="email" class="field h-12 text-base" required>
                                @error('email', 'profile')
                                    <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex justify-end pt-1">
                                <button type="submit" class="btn-primary h-12 px-6">Save Changes</button>
                            </div>
                        </form>
                    </section>

                    <section class="rounded-[28px] border border-line bg-white p-6 sm:p-8">
                        <div>
                            <h2 class="font-display text-xl font-bold tracking-[-0.02em]">Change Password</h2>
                            <p class="mt-1 text-sm text-muted">Use a strong password you do not use elsewhere.</p>
                        </div>

                        <form action="{{ route('admin.profile.password') }}" method="POST" class="mt-6 space-y-5">
                            @csrf
                            @method('PUT')

                            <div>
                                <label for="current_password" class="lbl">Current password</label>
                                <div class="relative">
                                    <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="field h-12 pr-20" required>
                                    <button type="button" onclick="togglePassword('current_password', this)" class="absolute inset-y-0 right-3 text-sm font-semibold text-muted hover:text-brand" aria-label="Show current password">Show</button>
                                </div>
                                @error('current_password', 'password')
                                    <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="new_password" class="lbl">New password</label>
                                <div class="relative">
                                    <input id="new_password" name="new_password" type="password" autocomplete="new-password" class="field h-12 pr-20" required>
                                    <button type="button" onclick="togglePassword('new_password', this)" class="absolute inset-y-0 right-3 text-sm font-semibold text-muted hover:text-brand" aria-label="Show new password">Show</button>
                                </div>
                                <p class="mt-1 text-xs text-muted">At least 8 characters, including letters and numbers.</p>
                                @error('new_password', 'password')
                                    <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="new_password_confirmation" class="lbl">Confirm new password</label>
                                <div class="relative">
                                    <input id="new_password_confirmation" name="new_password_confirmation" type="password" autocomplete="new-password" class="field h-12 pr-20" required>
                                    <button type="button" onclick="togglePassword('new_password_confirmation', this)" class="absolute inset-y-0 right-3 text-sm font-semibold text-muted hover:text-brand" aria-label="Show password confirmation">Show</button>
                                </div>
                            </div>

                            <div class="flex justify-end pt-1">
                                <button type="submit" class="btn-primary h-12 px-6">Update Password</button>
                            </div>
                        </form>
                    </section>
                </div>

                <section class="rounded-[28px] border border-line bg-white p-6 sm:p-8">
                    <h2 class="font-display text-xl font-bold tracking-[-0.02em]">Account Information</h2>
                    <dl class="mt-5 space-y-5">
                        <div>
                            <dt class="text-sm text-muted">Account role</dt>
                            <dd class="mt-1 font-semibold">{{ ucfirst($user->role) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-muted">Member since</dt>
                            <dd class="mt-1 font-semibold">{{ $user->created_at->format('d F Y') }}</dd>
                        </div>
                    </dl>
                    <p class="mt-6 rounded-2xl bg-paper p-4 text-sm leading-6 text-muted">Your role and account creation date are shown for reference and cannot be edited here.</p>
                </section>
            </div>
        </div>
    </main>

    <script>
        const profilePhotoInput = document.getElementById('profile_photo');
        if (profilePhotoInput) {
            profilePhotoInput.addEventListener('change', (event) => {
                const file = event.target.files[0];
                if (!file) return;

                const preview = document.getElementById('profile-photo-preview');
                const fallback = document.getElementById('profile-photo-default');
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
                if (fallback) fallback.classList.add('hidden');
            });
        }

        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            button.textContent = isHidden ? 'Hide' : 'Show';
            button.setAttribute('aria-label', `${isHidden ? 'Hide' : 'Show'} ${inputId.replaceAll('_', ' ')}`);
        }
    </script>
@endsection
