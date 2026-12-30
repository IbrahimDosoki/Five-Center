<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Student Dashboard - Five Center EdTech Suite</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        sidebar: '#0f1321',
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            400: '#818cf8',
                            500: '#5e5ce6',
                            600: '#4f4cd8',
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

        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 9999px;
        }
    </style>
</head>

<body class="font-sans antialiased text-slate-900 selection:bg-brand-500 selection:text-white">

    <div class="flex min-h-screen">

        <!-- ================= SIDEBAR ================= -->
        <aside
            class="w-[240px] bg-sidebar text-slate-300 flex flex-col justify-between shrink-0 select-none sticky top-0 h-screen overflow-y-auto sidebar-scroll">

            <div>
                <!-- Sidebar Brand Header -->
                <div class="h-16 px-5 flex items-center justify-between border-b border-slate-800/80">
                    <a href="#" class="flex items-center gap-3">
                        <div
                            class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-brand-500 flex items-center justify-center text-white font-extrabold text-base shadow-md">
                            5
                        </div>
                        <div class="flex flex-col">
                            <span class="font-extrabold text-white text-sm tracking-tight leading-tight">FIVE
                                CENTER</span>
                            <span
                                class="text-[9px] font-bold text-indigo-400 tracking-[0.16em] uppercase leading-tight">EDTECH
                                SUITE</span>
                        </div>
                    </a>
                    <button type="button"
                        class="w-7 h-7 rounded-lg bg-slate-800/80 hover:bg-slate-700 flex items-center justify-center text-slate-400 text-xs transition-colors"
                        title="Collapse sidebar">
                        <i class="fa-solid fa-bars-staggered"></i>
                    </button>
                </div>

                <!-- Navigation Links -->
                <nav class="p-4 space-y-6 text-sm">

                    <!-- OVERVIEW -->
                    <div>
                        <p class="px-3 text-[10px] font-bold text-slate-500 tracking-widest uppercase mb-2">OVERVIEW</p>
                        <a href="#"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-brand-500/15 text-white font-semibold border-l-2 border-brand-500">
                            <i class="fa-solid fa-table-cells-large text-brand-400 text-xs w-4 text-center"></i>
                            <span>My Dashboard</span>
                        </a>
                    </div>

                    <!-- LEARNING -->
                    <div>
                        <p class="px-3 text-[10px] font-bold text-slate-500 tracking-widest uppercase mb-2">LEARNING</p>
                        <div class="space-y-1">
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-regular fa-calendar-days text-xs w-4 text-center"></i>
                                <span>My Schedule</span>
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-solid fa-layer-group text-xs w-4 text-center"></i>
                                <span>My Groups</span>
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-solid fa-graduation-cap text-xs w-4 text-center"></i>
                                <span>My Teachers</span>
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-regular fa-clipboard text-xs w-4 text-center"></i>
                                <span>My Attendance</span>
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-regular fa-file-lines text-xs w-4 text-center"></i>
                                <span>Exams &amp; Results</span>
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-regular fa-credit-card text-xs w-4 text-center"></i>
                                <span>My Payments</span>
                            </a>
                        </div>
                    </div>

                    <!-- CENTER -->
                    <div>
                        <p class="px-3 text-[10px] font-bold text-slate-500 tracking-widest uppercase mb-2">CENTER</p>
                        <div class="space-y-1">
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-solid fa-bullhorn text-xs w-4 text-center"></i>
                                <span>Announcements</span>
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-regular fa-user text-xs w-4 text-center"></i>
                                <span>My Profile</span>
                            </a>
                        </div>
                    </div>

                </nav>
            </div>

            <!-- Bottom Student Profile -->
            <div class="p-4 border-t border-slate-800/80">
                <div class="flex items-center gap-3 p-2 rounded-xl bg-slate-800/50">
                    <div
                        class="w-9 h-9 rounded-xl bg-teal-500 flex items-center justify-center text-white font-bold text-xs shrink-0">
                        OE
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold text-white truncate">{{ Auth::user()->name }}</p>
                        <p class="text-[11px] text-slate-400 truncate">{{ Auth::user()->role }}</p>
                    </div>
                </div>
            </div>

        </aside>

        <!-- ================= MAIN AREA ================= -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- Top Header -->
            <header
                class="h-16 bg-white border-b border-slate-200/80 px-6 flex items-center justify-between gap-4 sticky top-0 z-20">

                <!-- Search Bar -->
                <div class="flex-1 max-w-md mx-auto">
                    <div class="relative flex items-center">
                        <span class="absolute left-3.5 text-slate-400 text-xs">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </span>
                        <input type="text" placeholder="Search teachers, groups..."
                            class="w-full pl-9 pr-16 py-2 text-xs sm:text-sm bg-slate-50 border border-slate-200/90 rounded-xl text-slate-700 placeholder-slate-400 focus:outline-none focus:border-brand-500 focus:bg-white transition-all">
                        <span
                            class="absolute right-2.5 px-2 py-0.5 text-[10px] font-semibold text-slate-400 bg-white border border-slate-200 rounded-md">
                            Ctrl K
                        </span>
                    </div>
                </div>

                <!-- Right Actions & Profile Dropdown -->
                <div class="flex items-center gap-3 relative">
                    <!-- Notification Bell -->
                    <button type="button"
                        class="w-10 h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 flex items-center justify-center text-slate-600 relative transition-colors">
                        <i class="fa-regular fa-bell text-sm"></i>
                        <span
                            class="w-2 h-2 rounded-full bg-amber-500 absolute top-2.5 right-2.5 ring-2 ring-white"></span>
                    </button>

                    <!-- Avatar Dropdown (Pure HTML + Tailwind, No JS) -->
                    <details class="relative group">
                        <!-- Toggle Button -->
                        <summary
                            class="w-10 h-10 rounded-xl bg-pink-600 text-white font-bold text-xs flex items-center justify-center shadow-sm cursor-pointer list-none [&::-webkit-details-marker]:hidden select-none">
                            DH
                        </summary>

                        <!-- Dropdown Menu (Hidden automatically when <details> is closed) -->
                        <div
                            class="absolute right-0 mt-2 w-64 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50">
                            <!-- User Info -->
                            <div class="px-4 py-3 border-b border-slate-100 flex items-center gap-3">
                                <div
                                    class="w-9 h-9 rounded-xl bg-pink-600 text-white font-bold text-xs flex items-center justify-center shrink-0">
                                    DH
                                </div>
                                <div class="overflow-hidden">
                                    <p class="text-sm font-bold text-slate-900 truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-slate-400 truncate">{{ Auth::user()->email }}</p>
                                </div>
                            </div>

                            <!-- Dropdown Links -->
                            <div class="py-1.5 text-sm text-slate-700">
                                <a href="{{ route('profile.edit') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 hover:bg-slate-50 transition-colors">
                                    <i class="fa-regular fa-user text-slate-400 text-xs w-4 text-center"></i>
                                    <span>Settings &amp; Profile</span>
                                </a>
                                <a href="#"
                                    class="flex items-center gap-3 px-4 py-2.5 hover:bg-slate-50 transition-colors">
                                    <i class="fa-solid fa-sliders text-slate-400 text-xs w-4 text-center"></i>
                                    <span>Preferences</span>
                                </a>
                                <a href="#"
                                    class="flex items-center gap-3 px-4 py-2.5 hover:bg-slate-50 transition-colors">
                                    <i class="fa-regular fa-moon text-slate-400 text-xs w-4 text-center"></i>
                                    <span>Toggle dark theme</span>
                                </a>
                            </div>

                            <!-- Sign Out -->
                            <div class="border-t border-slate-100 pt-1.5 mt-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full flex items-center gap-3 px-4 py-2.5 text-red-600 hover:bg-red-50/60 transition-colors font-medium text-left cursor-pointer">
                                        <i class="fa-solid fa-arrow-right-from-bracket text-xs w-4 text-center"></i>
                                        <span>{{ __('Sign out') }}</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </details>
                </div>

            </header>

            <!-- Main Dashboard Content -->
            <main class="flex-1 p-6 sm:p-8 space-y-6 max-w-[1600px] w-full mx-auto">

                <!-- Purple Welcome Banner -->
                <div
                    class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#635bff] to-[#746cff] text-white p-7 sm:p-8 shadow-sm">

                    <div class="relative z-10 max-w-xl">
                        <p class="text-[11px] font-bold tracking-widest text-amber-300 uppercase mb-1.5">
                            GOOD AFTERNOON
                        </p>
                        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight mb-2">
                            Welcome back, Omar!
                        </h1>
                        <p class="text-sm text-indigo-100 mb-6">
                            Your next class is <span class="font-bold text-white">Thu at 10:15 AM</span> in room Room
                            A1.
                        </p>

                        <div class="flex flex-wrap items-center gap-3">
                            <a href="#"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold text-xs sm:text-sm shadow-sm transition-colors">
                                <i class="fa-regular fa-calendar-days text-xs"></i>
                                <span>My schedule</span>
                            </a>
                            <a href="#"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-semibold text-xs sm:text-sm border border-white/20 backdrop-blur-sm transition-colors">
                                <i class="fa-solid fa-trophy text-xs"></i>
                                <span>My results</span>
                            </a>
                        </div>
                    </div>

                    <!-- Right Decorative Attendance Ring -->
                    <div class="hidden md:flex items-center justify-center absolute right-8 top-1/2 -translate-y-1/2">
                        <div class="relative w-36 h-36 flex items-center justify-center">
                            <!-- Outer decorative partial arc -->
                            <div
                                class="absolute -inset-4 rounded-full border-[14px] border-white/15 border-t-transparent border-l-transparent rotate-12">
                            </div>
                            <!-- Main 75% Progress Ring -->
                            <div class="w-28 h-28 rounded-full flex items-center justify-center"
                                style="background: conic-gradient(#fbbf24 0deg 270deg, rgba(255,255,255,0.25) 270deg 360deg);">
                                <div
                                    class="w-20 h-20 rounded-full bg-[#6b63ff] flex flex-col items-center justify-center">
                                    <span class="text-xl font-extrabold text-white leading-none">75%</span>
                                    <span class="text-[10px] font-medium text-indigo-100 mt-1">attendance</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- 4 KPI Stat Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                    <!-- Overall average -->
                    <div
                        class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div
                            class="w-9 h-9 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center text-sm mb-4">
                            <i class="fa-solid fa-arrow-trend-up"></i>
                        </div>
                        <p class="text-2xl font-extrabold text-slate-900 leading-tight">81%</p>
                        <p class="text-xs text-slate-400 font-medium mt-1">Overall average</p>
                    </div>

                    <!-- Attendance -->
                    <div
                        class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div
                            class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm mb-4">
                            <i class="fa-regular fa-calendar-check"></i>
                        </div>
                        <p class="text-2xl font-extrabold text-slate-900 leading-tight">75%</p>
                        <p class="text-xs text-slate-400 font-medium mt-1">Attendance</p>
                    </div>

                    <!-- Exams graded -->
                    <div
                        class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div
                            class="w-9 h-9 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-sm mb-4">
                            <i class="fa-regular fa-file-lines"></i>
                        </div>
                        <p class="text-2xl font-extrabold text-slate-900 leading-tight">2</p>
                        <p class="text-xs text-slate-400 font-medium mt-1">Exams graded</p>
                    </div>

                    <!-- Balance due -->
                    <div
                        class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div
                            class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm mb-4">
                            <i class="fa-solid fa-wallet"></i>
                        </div>
                        <p class="text-2xl font-extrabold text-slate-900 leading-tight">EGP 0</p>
                        <p class="text-xs text-slate-400 font-medium mt-1">Balance due</p>
                    </div>

                </div>

                <!-- Row 2: Upcoming Classes (7 cols) + Performance Chart (5 cols) -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                    <!-- Upcoming classes -->
                    <div
                        class="lg:col-span-7 bg-white rounded-2xl p-6 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div class="flex items-start justify-between gap-4 mb-6">
                            <div>
                                <h2 class="text-base font-bold text-slate-900">Upcoming classes</h2>
                                <p class="text-xs text-slate-400 mt-0.5">Math Excellence 12</p>
                            </div>
                            <a href="#"
                                class="text-xs font-semibold text-slate-400 hover:text-brand-500 transition-colors">Full
                                week</a>
                        </div>

                        <div class="space-y-3.5">
                            <!-- Class 1 -->
                            <div
                                class="flex items-center gap-4 p-4 rounded-xl bg-slate-50/70 border border-slate-200/60">
                                <div
                                    class="w-12 h-12 rounded-xl bg-slate-900 text-white flex flex-col items-center justify-center shrink-0">
                                    <span class="text-sm font-extrabold leading-none">31</span>
                                    <span class="text-[9px] font-bold text-amber-400 uppercase mt-0.5">DEC</span>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-900">10:15 AM · 90 min</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Ahmed Ibrahim · Room Room A1</p>
                                </div>
                            </div>

                            <!-- Class 2 -->
                            <div
                                class="flex items-center gap-4 p-4 rounded-xl bg-slate-50/70 border border-slate-200/60">
                                <div
                                    class="w-12 h-12 rounded-xl bg-slate-900 text-white flex flex-col items-center justify-center shrink-0">
                                    <span class="text-sm font-extrabold leading-none">2</span>
                                    <span class="text-[9px] font-bold text-amber-400 uppercase mt-0.5">JAN</span>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-900">10:15 AM · 90 min</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Ahmed Ibrahim · Room Room A1</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Performance Chart -->
                    <div
                        class="lg:col-span-5 bg-white rounded-2xl p-6 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div class="flex items-start justify-between gap-4 mb-6">
                            <div>
                                <h2 class="text-base font-bold text-slate-900">Performance</h2>
                                <p class="text-xs text-slate-400 mt-0.5">Your score in each graded exam</p>
                            </div>
                            <a href="#"
                                class="text-xs font-semibold text-slate-400 hover:text-brand-500 transition-colors">All
                                results</a>
                        </div>

                        <!-- CSS Bar Chart -->
                        <div class="relative pt-2">
                            <div class="space-y-4 text-[11px] text-slate-400">
                                <div class="flex items-center gap-3">
                                    <span class="w-6 text-right">90</span>
                                    <div class="flex-1 border-b border-slate-100"></div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="w-6 text-right">80</span>
                                    <div class="flex-1 border-b border-slate-100"></div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="w-6 text-right">70</span>
                                    <div class="flex-1 border-b border-slate-100"></div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="w-6 text-right">60</span>
                                    <div class="flex-1 border-b border-slate-100"></div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="w-6 text-right">50</span>
                                    <div class="flex-1 border-b border-slate-100"></div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="w-6 text-right">40</span>
                                    <div class="flex-1 border-b border-slate-100"></div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="w-6 text-right">30</span>
                                    <div class="flex-1 border-b border-slate-100"></div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="w-6 text-right">20</span>
                                    <div class="flex-1 border-b border-slate-100"></div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="w-6 text-right">10</span>
                                    <div class="flex-1 border-b border-slate-100"></div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="w-6 text-right">0</span>
                                    <div class="flex-1 border-b border-slate-100"></div>
                                </div>
                            </div>

                            <!-- Bars Overlay -->
                            <div class="absolute inset-0 left-9 flex items-end justify-around pb-5">
                                <!-- Bar 1: Mathematics Mid-Term (~83%) -->
                                <div class="w-7 sm:w-8 bg-amber-400 rounded-t-lg h-[80%]"></div>
                                <!-- Bar 2: Mathematics Quiz (~78%) -->
                                <div class="w-7 sm:w-8 bg-amber-400 rounded-t-lg h-[74%]"></div>
                            </div>
                        </div>

                        <!-- X-Axis Labels -->
                        <div class="flex items-center justify-around pl-9 mt-2 text-[11px] text-slate-400 font-medium">
                            <span>Mathematics Mid-Term</span>
                            <span>Mathematics Quiz</span>
                        </div>
                    </div>

                </div>

                <!-- Row 3: Latest Results + Payments -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                    <!-- Latest results -->
                    <div
                        class="lg:col-span-7 bg-white rounded-2xl p-6 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div class="mb-4">
                            <h2 class="text-base font-bold text-slate-900">Latest results</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Read-only, set by your teacher</p>
                        </div>
                        <div class="border-t border-slate-100 pt-4">
                            <div
                                class="flex items-center justify-between py-3 px-4 rounded-xl bg-slate-50/70 border border-slate-200/60">
                                <div>
                                    <p class="text-sm font-bold text-slate-900">Mathematics Mid-Term</p>
                                    <p class="text-xs text-slate-400">Graded by Ahmed Ibrahim</p>
                                </div>
                                <span
                                    class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-xs">75
                                    / 90</span>
                            </div>
                        </div>
                    </div>

                    <!-- Payments -->
                    <div
                        class="lg:col-span-5 bg-white rounded-2xl p-6 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h2 class="text-base font-bold text-slate-900">Payments</h2>
                                <p class="text-xs text-slate-400 mt-0.5">You are all caught up</p>
                            </div>
                            <a href="#"
                                class="text-xs font-semibold text-slate-400 hover:text-brand-500 transition-colors">History</a>
                        </div>
                        <div
                            class="mt-5 p-4 rounded-xl bg-emerald-50/70 border border-emerald-100 text-emerald-700 text-xs font-medium flex items-center gap-2.5">
                            <i class="fa-solid fa-circle-check text-emerald-500"></i>
                            <span>No outstanding balance due for this term.</span>
                        </div>
                    </div>

                </div>

            </main>

        </div>

    </div>

</body>

</html>
