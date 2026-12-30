<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Forgot Password - Five Center</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS (Use @vite(['resources/css/app.css']) in production) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#5b52f0',
                            600: '#4e46dc',
                            700: '#4139c4',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #f8f9fc;
            color: #0f172a;
        }

        .card-shadow {
            box-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.05), 0 0 1px 1px rgba(15, 23, 42, 0.04);
        }

        .brand-shadow {
            box-shadow: 0 8px 20px -4px rgba(91, 82, 240, 0.35);
        }

        .input-focus-ring:focus-within {
            border-color: #5b52f0;
            box-shadow: 0 0 0 3px rgba(91, 82, 240, 0.12);
        }
    </style>
</head>

<body
    class="font-sans antialiased min-h-screen flex flex-col justify-between items-center px-4 py-10 sm:py-16 selection:bg-brand-500 selection:text-white">

    <!-- Top Spacer for vertical balance -->
    <div class="hidden sm:block"></div>

    <!-- Main Auth Container -->
    <main class="w-full max-w-[440px] flex flex-col items-center">

        <!-- Brand Header -->
        <div class="flex items-center gap-3.5 mb-8">
            <div
                class="w-12 h-12 rounded-2xl bg-brand-500 flex items-center justify-center text-white font-extrabold text-xl brand-shadow">
                5
            </div>
            <div class="flex flex-col">
                <span class="font-extrabold text-slate-900 tracking-tight text-base leading-tight">FIVE CENTER</span>
                <span
                    class="text-xs font-medium text-slate-500 tracking-wider uppercase leading-tight mt-0.5">EDUCATIONAL
                    PLATFORM</span>
            </div>
        </div>

        <!-- Recovery Card -->
        <div class="w-full bg-white rounded-2xl p-7 sm:p-9 card-shadow border border-slate-100/80">

            <!-- Back to Sign In -->
            <div class="mb-6">
                <a href="{{ route('login') }}"
                    class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-slate-800 transition-colors group">
                    <i class="fa-solid fa-arrow-left text-xs transition-transform group-hover:-translate-x-0.5"></i>
                    <span>Back to sign in</span>
                </a>
            </div>

            <!-- Heading -->
            <div class="mb-6">
                <p class="text-xs font-bold tracking-wider text-brand-500 uppercase mb-1.5">
                    ACCOUNT RECOVERY
                </p>
                <h1 class="text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight mb-2.5">
                    Forgot your password?
                </h1>
                <p class="text-sm text-slate-500 leading-relaxed">
                    Enter the email linked to your account and we will send a secure reset link.
                </p>
            </div>

            <!-- Session Status (Success Message) -->
            @if (session('status'))
                <div
                    class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm flex items-start gap-3">
                    <i class="fa-solid fa-circle-check mt-0.5 text-emerald-500"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <!-- Forgot Password Form -->
            <form method="POST" action="{{ route('password.email') }}" class="space-y-5" novalidate>
                @csrf

                <!-- Email Address Field -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                        Email address
                    </label>
                    <div
                        class="relative flex items-center rounded-xl border border-slate-200 bg-white input-focus-ring transition-all {{ $errors->has('email') ? 'border-red-400' : '' }}">
                        <span class="pl-4 text-slate-400 text-sm">
                            <i class="fa-regular fa-envelope"></i>
                        </span>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                            placeholder="name@example.com" required autofocus autocomplete="username"
                            class="w-full px-3.5 py-3.5 text-sm text-slate-900 placeholder-slate-400 bg-transparent border-0 focus:ring-0 focus:outline-none">
                    </div>

                    <!-- Validation Error -->
                    @error('email')
                        <p class="mt-2 text-xs font-medium text-red-600 flex items-center gap-1.5">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="pt-1">
                    <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-xl bg-brand-500 hover:bg-brand-600 active:bg-brand-700 text-white font-semibold text-sm transition-all brand-shadow focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2">
                        <span>Send reset link</span>
                        <!-- Triangle exclamation icon matching screenshot -->
                        <i class="fa-solid fa-triangle-exclamation text-xs opacity-90"></i>
                    </button>
                </div>
            </form>

        </div>

        <!-- Footer / Copyright -->
        <footer class="mt-8 text-center">
            <p class="text-xs text-slate-400 font-medium">
                &copy; {{ date('Y') }} Five Center. All rights reserved.
            </p>
        </footer>

    </main>

    <!-- Bottom Spacer for vertical balance -->
    <div class="hidden sm:block"></div>

</body>

</html>
