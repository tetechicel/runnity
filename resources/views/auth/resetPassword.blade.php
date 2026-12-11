<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password — Runnity</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/utilities.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/components-auth.css') }}">
</head>
<body class="bg-paper font-sans text-ink antialiased">
    <main class="flex min-h-screen items-center justify-center px-6 py-10 sm:px-10">
        <section class="w-full max-w-[448px]">
            <a href="{{ route('home') }}" class="mb-8 flex items-center gap-2.5">
                <span class="grid size-9 place-items-center rounded-xl bg-brand text-white">R</span>
                <span class="font-display text-xl font-extrabold tracking-[-0.025em]">Runnity</span>
            </a>
            <h1 class="font-display text-4xl font-extrabold leading-[1.1] tracking-[-0.02em]">Set a new password</h1>
            <p class="mt-3 text-base leading-6 text-muted">Choose a new password for your Runnity account.</p>
            <form action="{{ route('password.update') }}" method="POST" class="mt-8 space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div>
                    <label for="email" class="label">Email Address</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" required class="input">
                    @error('email')<p class="field-error" role="alert" style="display:block">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="label">New Password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required class="input">
                    @error('password')<p class="field-error" role="alert" style="display:block">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="label">Confirm New Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="input">
                </div>
                <button type="submit" class="btn-primary">Reset Password</button>
            </form>
            <a href="{{ route('login') }}" class="mt-6 flex justify-center text-sm font-semibold transition hover:text-brand">Back to Login</a>
        </section>
    </main>
</body>
</html>
