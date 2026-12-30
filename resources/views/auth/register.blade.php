<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Create Account - Five Center</title>

    <!-- Fonts (Inter) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS (Use @vite(['resources/css/app.css', 'resources/js/app.js']) in production) -->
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
                            500: '#5b4eff',
                            600: '#4e41e6',
                            700: '#3f33c4',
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
            box-shadow: 0 8px 20px -4px rgba(91, 78, 255, 0.35);
        }
        .logo-glow {
            box-shadow: 0 8px 16px -4px rgba(91, 78, 255, 0.4);
        }
    </style>
</head>
<body class="font-sans antialiased min-h-screen flex flex-col justify-between items-center px-4 py-8 sm:py-12 selection:bg-brand-500 selection:text-white">

    <!-- ================= TOP LOGO ================= -->
    <header class="w-full flex justify-center mb-8">
        <a href="{{ url('/') }}" class="flex items-center gap-3 group">
            <div class="w-11 h-11 rounded-xl bg-brand-500 flex items-center justify-center text-white font-extrabold text-lg logo-glow group-hover:scale-105 transition-transform">
                5
            </div>
            <div class="flex flex-col">
                <span class="font-extrabold text-slate-900 tracking-tight text-base leading-tight">FIVE CENTER</span>
                <span class="text-[10px] font-semibold text-slate-400 tracking-[0.15em] uppercase leading-tight">Educational Platform</span>
            </div>
        </a>
    </header>

    <!-- ================= REGISTER CARD ================= -->
    <main class="w-full max-w-[460px] bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_30px_rgb(0,0,0,0.04)] p-7 sm:p-10">
        
        <!-- Card Header -->
        <div class="mb-7">
            <p class="text-[11px] font-bold tracking-widest text-brand-500 uppercase mb-1.5">
                Join Five Center
            </p>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight mb-2">
                Create your student account
            </h1>
            <p class="text-sm text-slate-500">
                Staff accounts are created by the center administrator.
            </p>
        </div>

        <!-- Validation Errors Alert -->
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                <div class="flex items-center gap-2 font-semibold mb-1">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>Please fix the following errors:</span>
                </div>
                <ul class="list-disc list-inside space-y-1 text-xs pl-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <!-- Full Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Full name
                </label>
                <input 
                    id="name" 
                    name="name" 
                    type="text" 
                    value="{{ old('name') }}" 
                    placeholder="e.g. Nour Ahmed Hassan" 
                    required 
                    autofocus
                    class="w-full px-4 py-3 rounded-xl border text-sm text-slate-900 placeholder-slate-400 transition-all outline-none
                    @error('name') border-red-400 focus:border-red-500 focus:ring-2 focus:ring-red-100 @else border-brand-500 ring-2 ring-brand-500/15 focus:border-brand-600 focus:ring-brand-500/25 @enderror"
                >
                @error('name')
                    <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Email address
                </label>
                <input 
                    id="email" 
                    name="email" 
                    type="email" 
                    value="{{ old('email') }}" 
                    placeholder="you@example.com" 
                    required
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm text-slate-900 placeholder-slate-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/15 transition-all outline-none"
                >
                @error('email')
                    <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Create Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Create password
                </label>
                <div class="relative">
                    <input 
                        id="password" 
                        name="password" 
                        type="password" 
                        placeholder="8+ characters" 
                        required
                        class="w-full px-4 py-3 pr-11 rounded-xl border border-slate-200 text-sm text-slate-900 placeholder-slate-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/15 transition-all outline-none"
                    >
                    <button 
                        type="button" 
                        onclick="togglePassword('password', 'eye-password')"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition-colors"
                        aria-label="Toggle password visibility"
                    >
                        <i id="eye-password" class="fa-regular fa-eye text-sm"></i>
                    </button>
                </div>
                @error('password')
                    <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Repeat Password -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Repeat password
                </label>
                <div class="relative">
                    <input 
                        id="password_confirmation" 
                        name="password_confirmation" 
                        type="password" 
                        placeholder="Confirm your password" 
                        required
                        class="w-full px-4 py-3 pr-11 rounded-xl border border-slate-200 text-sm text-slate-900 placeholder-slate-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/15 transition-all outline-none"
                    >
                    <button 
                        type="button" 
                        onclick="togglePassword('password_confirmation', 'eye-confirm')"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition-colors"
                        aria-label="Toggle confirm password visibility"
                    >
                        <i id="eye-confirm" class="fa-regular fa-eye text-sm"></i>
                    </button>
                </div>
                @error('password_confirmation')
                    <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button 
                    type="submit" 
                    class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl bg-brand-500 hover:bg-brand-600 active:scale-[0.99] text-white text-sm font-semibold transition-all brand-glow"
                >
                    <span>Create account</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </button>
            </div>
        </form>

        <!-- Divider -->
        <div class="border-t border-slate-100 my-6"></div>

        <!-- Sign In Link -->
        <p class="text-center text-sm text-slate-500">
            Already registered? 
            <a href="{{ route('login') }}" class="font-semibold text-brand-500 hover:text-brand-600 underline underline-offset-4 decoration-brand-500/40 hover:decoration-brand-600 transition-all">
                Sign in
            </a>
        </p>
    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="mt-8 text-center">
        <p class="text-xs text-slate-400">
            &copy; {{ date('Y') }} Five Center. All rights reserved.
        </p>
    </footer>
</body>
</html>