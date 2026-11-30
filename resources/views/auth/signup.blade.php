<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up – WordToday</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

{{-- Kelas yang dipakai bersama agar tidak diulang di setiap field --}}
@php
    $input = 'h-11 w-full rounded-md border bg-white text-sm text-gray-900 placeholder:text-gray-400 transition focus:outline-none focus:ring-2';
    $inputOk = 'border-gray-300 focus:border-gray-900 focus:ring-gray-900/10';
    $inputError = 'border-red-500 focus:border-red-500 focus:ring-red-500/20';

    $icon = 'pointer-events-none absolute inset-y-0 left-0 flex w-11 items-center justify-center text-sm transition-colors';
    $iconOk = 'text-gray-400 group-focus-within:text-gray-900';
    $iconError = 'text-red-500';
@endphp

<body>
    <main class="flex min-h-screen items-center justify-center bg-gray-100 px-4 py-10 font-roboto">
        <form action="{{ route('register') }}" method="POST"
            class="relative w-full max-w-md rounded-xl bg-white px-6 pb-8 pt-14 shadow-md sm:px-10">
            @csrf

            <a href="/" aria-label="Back to home"
                class="absolute left-4 top-4 flex h-9 w-9 items-center justify-center rounded-full text-gray-600 transition hover:bg-gray-100 hover:text-gray-900">
                <i class="fa-solid fa-arrow-left-long" aria-hidden="true"></i>
            </a>

            <header class="text-center">
                <h1 class="font-montserrat text-2xl font-bold text-gray-900">Register Account</h1>
                <p class="mx-auto mt-1 max-w-xs text-xs text-gray-700">Enter your data below to register account</p>
            </header>

            <div class="mt-8 space-y-4">
                {{-- Username --}}
                <div>
                    <label for="username" class="mb-2 block text-sm font-semibold text-gray-600">Username</label>
                    <div class="group relative">
                        <span class="{{ $icon }} @error('username') {{ $iconError }} @else {{ $iconOk }} @enderror">
                            <i class="fa-solid fa-user" aria-hidden="true"></i>
                        </span>
                        <input type="text" id="username" name="username" value="{{ old('username') }}"
                            placeholder="Enter your username" autocomplete="username" required
                            @error('username') aria-invalid="true" aria-describedby="username-error" @enderror
                            class="{{ $input }} pl-11 pr-3 @error('username') {{ $inputError }} @else {{ $inputOk }} @enderror">
                    </div>
                    @error('username')
                        <p id="username-error" role="alert" class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-gray-600">Email</label>
                    <div class="group relative">
                        <span class="{{ $icon }} @error('email') {{ $iconError }} @else {{ $iconOk }} @enderror">
                            <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                        </span>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            placeholder="Enter your email" autocomplete="email" required
                            @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                            class="{{ $input }} pl-11 pr-3 @error('email') {{ $inputError }} @else {{ $inputOk }} @enderror">
                    </div>
                    @error('email')
                        <p id="email-error" role="alert" class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-gray-600">Password</label>
                    <div class="group relative">
                        <span class="{{ $icon }} @error('password') {{ $iconError }} @else {{ $iconOk }} @enderror">
                            <i class="fa-solid fa-lock" aria-hidden="true"></i>
                        </span>
                        <input type="password" id="password" name="password"
                            placeholder="Create a strong password" autocomplete="new-password" required
                            @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                            class="{{ $input }} pl-11 pr-11 @error('password') {{ $inputError }} @else {{ $inputOk }} @enderror">
                        <button type="button" data-toggle-password="password" aria-label="Show password"
                            class="absolute inset-y-0 right-0 flex w-11 items-center justify-center text-gray-500 transition hover:text-gray-900">
                            <i class="fa-regular fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                    @error('password')
                        <p id="password-error" role="alert" class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Confirm password --}}
                <div>
                    <label for="confirmPassword" class="mb-2 block text-sm font-semibold text-gray-600">Confirm Password</label>
                    <div class="group relative">
                        <span class="{{ $icon }} {{ $iconOk }}">
                            <i class="fa-solid fa-lock" aria-hidden="true"></i>
                        </span>
                        <input type="password" id="confirmPassword" name="password_confirmation"
                            placeholder="Confirm your password" autocomplete="new-password" required
                            class="{{ $input }} {{ $inputOk }} pl-11 pr-11">
                        <button type="button" data-toggle-password="confirmPassword" aria-label="Show password"
                            class="absolute inset-y-0 right-0 flex w-11 items-center justify-center text-gray-500 transition hover:text-gray-900">
                            <i class="fa-regular fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="mt-6">
                <button type="submit"
                    class="w-full rounded-md bg-gray-900 py-2.5 text-sm font-bold text-white transition hover:bg-gray-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:ring-offset-2">
                    Sign Up
                </button>
                <p class="mt-3 text-center text-xs text-gray-600">
                    Already have an account?
                    <a href="{{ route('login') }}" class="font-semibold text-gray-900 underline-offset-4 hover:underline">Login</a>
                </p>
            </div>
        </form>
    </main>

    <script>
        // Tombol tampilkan/sembunyikan password
        document.querySelectorAll('[data-toggle-password]').forEach((button) => {
            const input = document.getElementById(button.dataset.togglePassword);
            const icon = button.querySelector('i');

            button.addEventListener('click', () => {
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                icon.classList.toggle('fa-eye', !show);
                icon.classList.toggle('fa-eye-slash', show);
                button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            });
        });
    </script>
</body>
</html>
