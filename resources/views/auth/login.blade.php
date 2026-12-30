<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Sign in — {{ config('app.name', 'Five Center') }}</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FontAwesome 6 Icons -->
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
                            500: '#635bff',
                            600: '#5249e8',
                            700: '#4338ca',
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
        .brand-glow {
            box-shadow: 0 6px 16px -4px rgba(99, 91, 255, 0.35);
        }
        .card-shadow {
            box-shadow: 0 12px 32px -8px rgba(15, 23, 42, 0.08), 0 2px 6px -1px rgba(15, 23, 42, 0.04);
        }
    </style>
</head>
<body class="font-sans antialiased min-h-screen flex flex-col justify-between selection:bg-brand-500 selection:text-white">

    <!-- ================= MAIN CONTAINER ================= -->
    <main class="flex-grow flex flex-col items-center justify-center px-4 py-10 sm:py-14">

        <!-- Brand Header -->
        <div class="flex items-center gap-3.5 mb-8">
            <div class="w-12 h-12 rounded-2xl bg-brand-500 flex items-center justify-center text-white font-extrabold text-xl brand-glow">
                5
            </div>
            <div class="flex flex-col">
                <span class="font-extrabold text-slate-900 tracking-tight text-xl leading-tight">FIVE CENTER</span>
                <span class="text-xs font-semibold text-slate-400 tracking-widest uppercase leading-tight mt-0.5">EDUCATIONAL PLATFORM</span>
            </div>
        </div>

        <!-- Login Card -->
        <div class="w-full max-w-[480px] bg-white rounded-3xl p-7 sm:p-10 card-shadow border border-slate-100/80">
            
            <!-- Card Header -->
            <div class="mb-7">
                <p class="text-[11px] font-extrabold tracking-widest text-brand-600 uppercase mb-1.5">
                    WELCOME BACK
                </p>
                <h1 class="text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight mb-2">
                    Sign in to FIVE CENTER
                </h1>
                <p class="text-sm text-slate-500">
                    Use your center email or center credentials to continue.
                </p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif
            <!-- Session Status -->
    {{-- <x-auth-session-status class="mb-4" :status="session('status')" /> --}}

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm font-medium flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                    <div>
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-2">
                        Email address
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-regular fa-envelope text-sm"></i>
                        </div>
                        <input 
                            id="email" 
                            type="email" 
                            name="email" 
                            value="{{ old('email', 'dfdfdfsdf') }}" 
                            required 
                            autofocus 
                            autocomplete="username"
                            placeholder="name@fivecenter.com"
                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all"
                        >
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="password" class="block text-sm font-medium text-slate-700">
                            Password
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700 transition-colors">
                                Forgot password?
                            </a>
                        @endif
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-lock text-sm"></i>
                        </div>
                        <input 
                            id="password" 
                            type="password" 
                            name="password" 
                            required 
                            autocomplete="current-password"
                            placeholder="••••"
                            class="w-full pl-10 pr-11 py-3 rounded-xl border border-slate-200 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all"
                        >
                        <!-- Toggle Password Visibility -->
                        <button 
                            type="button" 
                            onclick="togglePassword()"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none"
                            aria-label="Toggle password visibility"
                        >
                            <i id="eye-icon" class="fa-regular fa-eye text-sm"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center pt-0.5">
                    <input 
                        id="remember_me" 
                        type="checkbox" 
                        name="remember" 
                        {{ old('remember') ? 'checked' : '' }}
                        class="w-4 h-4 rounded border-slate-300 text-brand-500 focus:ring-brand-500/30 cursor-pointer"
                    >
                    <label for="remember_me" class="ml-2.5 text-sm text-slate-600 cursor-pointer select-none">
                        Remember me on this device
                    </label>
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button 
                        type="submit" 
                        class="w-full py-3.5 px-6 rounded-xl bg-brand-500 hover:bg-brand-600 active:bg-brand-700 text-white font-semibold text-sm flex items-center justify-center gap-2 transition-all brand-glow"
                    >
                        <span>Sign in</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>
                </div>
            </form>

            <!-- Register Link -->
            <div class="mt-7 text-center text-sm text-slate-500">
                <span>New student?</span>
                <a href="{{ route('register') }}" class="font-semibold text-brand-600 hover:text-brand-700 underline underline-offset-4 decoration-brand-300 hover:decoration-brand-600 transition-all ml-1">
                    Create an account
                </a>
            </div>

        </div>
    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="py-6 text-center text-xs text-slate-400">
        &copy; {{ date('Y') }} Five Center. All rights reserved.
    </footer>
</body>
</html>
