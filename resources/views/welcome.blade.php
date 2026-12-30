<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Five Center') }} - Premium Educational Center</title>

    <!-- Fonts (Inter) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS (Use Vite in production: @vite(['resources/css/app.css', 'resources/js/app.js'])) -->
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
            box-shadow: 0 10px 25px -5px rgba(99, 91, 255, 0.4), 0 8px 10px -6px rgba(99, 91, 255, 0.2);
        }
    </style>
</head>
<body class="font-sans antialiased min-h-screen flex flex-col justify-between selection:bg-brand-500 selection:text-white">

    <!-- ================= HEADER ================= -->
    <header class="w-full max-w-[1400px] mx-auto px-6 sm:px-10 lg:px-16 pt-6 pb-4">
        <div class="flex items-center justify-between">
            
            <!-- Logo -->
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-slate-900 flex items-center justify-center text-amber-400 font-extrabold text-lg shadow-sm group-hover:scale-105 transition-transform">
                    5
                </div>
                <div class="flex flex-col">
                    <span class="font-extrabold text-slate-900 tracking-tight text-sm leading-tight">FIVE CENTER</span>
                    <span class="text-[10px] font-semibold text-slate-400 tracking-[0.18em] uppercase leading-tight">Premium Educational Center</span>
                </div>
            </a>

            <!-- Auth Navigation (Dynamic based on login state) -->
            <div class="flex items-center gap-5">
                @auth
                    <!-- If User is Logged In -->
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-brand-500 hover:bg-brand-600 text-white text-sm font-semibold transition-all brand-glow">
                        <i class="fa-solid fa-gauge-high text-xs"></i>
                        <span>Dashboard</span>
                    </a>
                @else
                    <!-- If User is Guest -->
                    <a href="{{ route('login') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800 transition-colors">
                        Sign in
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-brand-500 hover:bg-brand-600 text-white text-sm font-semibold transition-all brand-glow">
                        Create account
                    </a>
                @endauth
            </div>

        </div>
    </header>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="flex-grow w-full max-w-[1400px] mx-auto px-6 sm:px-10 lg:px-16 pt-12 pb-16">
        
        <!-- Hero Section -->
        <div class="max-w-3xl">
            <!-- Location Tag -->
            <p class="text-xs font-bold tracking-widest text-brand-500 uppercase mb-3">
                Khamsa Khafraa
            </p>

            <!-- Main Heading -->
            <h1 class="text-4xl sm:text-5xl lg:text-[56px] font-extrabold text-slate-900 tracking-tight leading-[1.12] mb-6">
                The operating system for <br class="hidden sm:inline" />
                a <span class="text-brand-500">modern</span> tutoring center.
            </h1>

            <!-- Subtitle -->
            <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl mb-8">
                Students, teachers, assistants and administrators each get a focused workspace. Attendance takes minutes, timetables flag conflicts, and every payment stays traceable.
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-wrap items-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-semibold text-sm transition-all brand-glow">
                        <span>Open the platform</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-semibold text-sm transition-all brand-glow">
                        <span>Open the platform</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl bg-white hover:bg-slate-50 text-slate-800 font-semibold text-sm border border-slate-200 shadow-sm transition-all">
                        I'm a new student
                    </a>
                @endauth
            </div>
        </div>

        <!-- Role Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-16">
            
            <!-- Administrator Card -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-[0_2px_10px_-4px_rgba(15,23,42,0.05)] hover:shadow-md hover:border-brand-100 transition-all">
                <div class="text-brand-500 text-xl mb-4">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3 class="text-base font-bold text-slate-900 mb-2">Administrator</h3>
                <p class="text-sm text-slate-500 leading-relaxed">
                    Students, staff, finance, timetables and reports across the whole center.
                </p>
            </div>

            <!-- Teacher Card -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-[0_2px_10px_-4px_rgba(15,23,42,0.05)] hover:shadow-md hover:border-brand-100 transition-all">
                <div class="text-brand-500 text-xl mb-4">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <h3 class="text-base font-bold text-slate-900 mb-2">Teacher</h3>
                <p class="text-sm text-slate-500 leading-relaxed">
                    Your groups, class notes, exam grades and student performance.
                </p>
            </div>

            <!-- Assistant Card -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-[0_2px_10px_-4px_rgba(15,23,42,0.05)] hover:shadow-md hover:border-brand-100 transition-all">
                <div class="text-brand-500 text-xl mb-4">
                    <i class="fa-regular fa-clipboard"></i>
                </div>
                <h3 class="text-base font-bold text-slate-900 mb-2">Assistant</h3>
                <p class="text-sm text-slate-500 leading-relaxed">
                    Fast tablet-friendly attendance for today's sessions.
                </p>
            </div>

            <!-- Student Card -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-[0_2px_10px_-4px_rgba(15,23,42,0.05)] hover:shadow-md hover:border-brand-100 transition-all">
                <div class="text-brand-500 text-xl mb-4">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <h3 class="text-base font-bold text-slate-900 mb-2">Student</h3>
                <p class="text-sm text-slate-500 leading-relaxed">
                    Your timetable, results, attendance and announcements in one place.
                </p>
            </div>

        </div>
    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="w-full max-w-[1400px] mx-auto px-6 sm:px-10 lg:px-16 py-8">
        <div class="text-sm text-slate-400 flex flex-wrap items-center gap-2">
            @auth
                <span>Welcome back!</span>
                <a href="{{ route('dashboard') }}" class="font-semibold text-brand-600 hover:text-brand-700 transition-colors">
                    Go to your dashboard
                </a>
            @else
                <span>Signed in already?</span>
                <a href="{{ route('login') }}" class="font-semibold text-brand-600 hover:text-brand-700 transition-colors">
                    Go to your dashboard
                </a>
                <span class="mx-1 text-slate-300">·</span>
                <span>New here?</span>
                <a href="{{ route('register') }}" class="font-semibold text-brand-600 hover:text-brand-700 transition-colors">
                    Create an account
                </a>
            @endauth
        </div>
    </footer>

</body>
</html>