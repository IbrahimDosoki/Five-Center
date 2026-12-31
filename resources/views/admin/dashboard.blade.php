{{-- <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ __('Admin Dashboard') }}</title>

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
                            500: '#635bff',
                            600: '#5249e8',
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

        /* Custom subtle scrollbar for sidebar */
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
            class="w-[250px] bg-sidebar text-slate-300 flex flex-col justify-between shrink-0 select-none sticky top-0 h-screen overflow-y-auto sidebar-scroll">

            <div>
                <!-- Sidebar Brand Header -->
                <div class="h-16 px-5 flex items-center justify-between border-b border-slate-800/80">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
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
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @foreach (['admin' => 'admin.dashboard', 'teacher' => 'teacher.dashboard', 'assistant' => 'assistant.dashboard', 'student' => 'student.dashboard'] as $role => $route)
                        @if (auth()->check() && auth()->user()->role === $role)
                            <x-nav-link :href="route($route)" :active="request()->routeIs($route)">
                                {{ __('Dashboard') }}
                            </x-nav-link>
                        @endif
                    @endforeach
                </div>

                <!-- Navigation Links -->
                <nav class="p-4 space-y-6 text-sm">

                    <!-- OVERVIEW -->
                    <div>
                        <p class="px-3 text-[10px] font-bold text-slate-500 tracking-widest uppercase mb-2">OVERVIEW</p>
                        <a href="#"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-brand-500/15 text-white font-semibold border-l-2 border-brand-500">
                            <i class="fa-solid fa-table-cells-large text-brand-400 text-xs w-4 text-center"></i>
                            <span>{{ Auth::user()->role }} Dashboard</span>
                        </a>
                    </div>

                    <!-- MANAGEMENT -->
                    <div>
                        <p class="px-3 text-[10px] font-bold text-slate-500 tracking-widest uppercase mb-2">MANAGEMENT
                        </p>
                        <div class="space-y-1">
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-solid fa-user-plus text-xs w-4 text-center"></i>
                                <span>Students</span>
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-solid fa-graduation-cap text-xs w-4 text-center"></i>
                                <span>Teachers</span>
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-solid fa-user-gear text-xs w-4 text-center"></i>
                                <span>Assistants</span>
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-solid fa-book-open text-xs w-4 text-center"></i>
                                <span>Subjects</span>
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-solid fa-layer-group text-xs w-4 text-center"></i>
                                <span>Groups &amp; Classes</span>
                            </a>
                        </div>
                    </div>

                    <!-- OPERATIONS -->
                    <div>
                        <p class="px-3 text-[10px] font-bold text-slate-500 tracking-widest uppercase mb-2">OPERATIONS
                        </p>
                        <div class="space-y-1">
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-regular fa-calendar-days text-xs w-4 text-center"></i>
                                <span>Schedule</span>
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-regular fa-clipboard text-xs w-4 text-center"></i>
                                <span>Attendance</span>
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-regular fa-file-lines text-xs w-4 text-center"></i>
                                <span>Exams &amp; Results</span>
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-regular fa-credit-card text-xs w-4 text-center"></i>
                                <span>Payments &amp; Finance</span>
                            </a>
                        </div>
                    </div>

                    <!-- INSIGHTS -->
                    <div>
                        <p class="px-3 text-[10px] font-bold text-slate-500 tracking-widest uppercase mb-2">INSIGHTS</p>
                        <div class="space-y-1">
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-solid fa-chart-column text-xs w-4 text-center"></i>
                                <span>Reports &amp; Analytics</span>
                            </a>
                        </div>
                    </div>

                    <!-- SYSTEM -->
                    <div>
                        <p class="px-3 text-[10px] font-bold text-slate-500 tracking-widest uppercase mb-2">SYSTEM</p>
                        <div class="space-y-1">
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-solid fa-gear text-xs w-4 text-center"></i>
                                <span>Settings</span>
                            </a>
                        </div>
                    </div>

                </nav>
            </div>

            <!-- Bottom Admin Profile -->
            <div class="p-4 border-t border-slate-800/80">
                <div class="flex items-center gap-3 p-2 rounded-xl bg-slate-800/50">
                    <div
                        class="w-9 h-9 rounded-xl bg-pink-600 flex items-center justify-center text-white font-bold text-xs shrink-0">
                        NA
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
                        <input type="text" placeholder="Search students, teachers, groups..."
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
                                <a href="{{route('profile.edit')}}"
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

                <!-- Dark Hero Banner -->
                <div
                    class="bg-[#0d1220] text-white rounded-2xl p-6 sm:p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-6 shadow-sm">
                    <div>
                        <p class="text-xs font-bold tracking-wider text-amber-400 uppercase mb-1.5">
                            WEDNESDAY, 30 DECEMBER 2026
                        </p>
                        <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight mb-1">
                            Good evening, Dr.
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-400">
                            Here is how the center is performing today.
                        </p>
                    </div>

                    <div class="flex items-center gap-8 sm:gap-10">
                        <div class="text-center sm:text-right">
                            <p class="text-2xl font-extrabold text-white leading-none">159</p>
                            <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider mt-1.5">
                                STUDENTS</p>
                        </div>
                        <div class="text-center sm:text-right">
                            <p class="text-2xl font-extrabold text-white leading-none">10</p>
                            <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider mt-1.5">ACTIVE
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions Row -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="#"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-brand-500 hover:bg-brand-600 text-white text-xs sm:text-sm font-semibold shadow-sm transition-colors">
                        <i class="fa-solid fa-user-plus text-xs"></i>
                        <span>Add student</span>
                    </a>
                    <a href="#"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs sm:text-sm font-semibold shadow-sm transition-colors">
                        <i class="fa-regular fa-calendar-plus text-slate-500 text-xs"></i>
                        <span>Schedule session</span>
                    </a>
                    <a href="#"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs sm:text-sm font-semibold shadow-sm transition-colors">
                        <i class="fa-solid fa-dollar-sign text-slate-500 text-xs"></i>
                        <span>Record payment</span>
                    </a>
                    <a href="#"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs sm:text-sm font-semibold shadow-sm transition-colors">
                        <i class="fa-regular fa-file-lines text-slate-500 text-xs"></i>
                        <span>Create exam</span>
                    </a>
                    <a href="#"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-slate-500 hover:text-slate-800 text-xs sm:text-sm font-medium transition-colors">
                        <i class="fa-solid fa-download text-xs"></i>
                        <span>Export reports</span>
                    </a>
                </div>

                <!-- Stat Cards Grid (Row 1) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-7 gap-4">

                    <!-- Total Students -->
                    <div
                        class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div
                            class="w-9 h-9 rounded-xl bg-indigo-50 text-brand-500 flex items-center justify-center text-sm mb-5">
                            <i class="fa-solid fa-user-plus"></i>
                        </div>
                        <p class="text-2xl font-extrabold text-slate-900 leading-tight">159</p>
                        <p class="text-xs text-slate-400 font-medium mt-1">Total students</p>
                    </div>

                    <!-- Teachers -->
                    <div
                        class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div
                            class="w-9 h-9 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center text-sm mb-5">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <p class="text-2xl font-extrabold text-slate-900 leading-tight">11</p>
                        <p class="text-xs text-slate-400 font-medium mt-1">Teachers</p>
                    </div>

                    <!-- Assistants -->
                    <div
                        class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div
                            class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm mb-5">
                            <i class="fa-solid fa-user-gear"></i>
                        </div>
                        <p class="text-2xl font-extrabold text-slate-900 leading-tight">5</p>
                        <p class="text-xs text-slate-400 font-medium mt-1">Assistants</p>
                    </div>

                    <!-- Active Classes -->
                    <div
                        class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div
                            class="w-9 h-9 rounded-xl bg-indigo-50 text-brand-500 flex items-center justify-center text-sm mb-5">
                            <i class="fa-solid fa-layer-group"></i>
                        </div>
                        <p class="text-2xl font-extrabold text-slate-900 leading-tight">10</p>
                        <p class="text-xs text-slate-400 font-medium mt-1">Active classes</p>
                    </div>

                    <!-- Today's Sessions -->
                    <div
                        class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div
                            class="w-9 h-9 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-sm mb-5">
                            <i class="fa-regular fa-calendar-days"></i>
                        </div>
                        <p class="text-2xl font-extrabold text-slate-900 leading-tight">4</p>
                        <p class="text-xs text-slate-400 font-medium mt-1">Today's sessions</p>
                    </div>

                    <!-- Attendance Rate -->
                    <div
                        class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div
                            class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm mb-5">
                            <i class="fa-regular fa-clipboard"></i>
                        </div>
                        <p class="text-2xl font-extrabold text-slate-900 leading-tight">0%</p>
                        <p class="text-xs text-slate-400 font-medium mt-1">Attendance rate</p>
                    </div>

                    <!-- Collected This Month -->
                    <div
                        class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)] flex flex-col justify-end">
                        <p class="text-sm font-extrabold text-slate-500 leading-tight mb-1">EGP</p>
                        <p class="text-2xl font-extrabold text-slate-900 leading-tight">109,500</p>
                        <p class="text-xs text-slate-400 font-medium mt-1">Collected this month</p>
                    </div>

                </div>

                <!-- Row 2: Pending Payments Card -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-7 gap-4">
                    <div
                        class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div
                            class="w-9 h-9 rounded-xl bg-red-50 text-red-500 flex items-center justify-center text-sm mb-5">
                            <i class="fa-solid fa-circle-exclamation"></i>
                        </div>
                        <p class="text-2xl font-extrabold text-slate-900 leading-tight">EGP 74,100</p>
                        <p class="text-xs text-slate-400 font-medium mt-1">Pending payments</p>
                    </div>
                </div>

                <!-- Charts Section -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                    <!-- Revenue Analytics (Bar Chart) -->
                    <div
                        class="lg:col-span-7 bg-white rounded-2xl p-6 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
                            <div>
                                <h2 class="text-base font-bold text-slate-900">Revenue analytics</h2>
                                <p class="text-xs text-slate-400 mt-0.5">Collected vs outstanding subscriptions, by
                                    month</p>
                            </div>
                            <div class="flex items-center gap-4 text-xs font-medium text-slate-500">
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-sm bg-brand-500 inline-block"></span>
                                    Collected
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-sm bg-amber-400 inline-block"></span>
                                    Outstanding
                                </span>
                            </div>
                        </div>

                        <!-- CSS Bar Chart -->
                        <div class="relative pt-4">
                            <div class="space-y-5 text-xs text-slate-400">
                                <!-- Grid Line 180,000 -->
                                <div class="flex items-center gap-4">
                                    <span class="w-14 text-right shrink-0">180,000</span>
                                    <div class="flex-1 border-b border-slate-100"></div>
                                </div>
                                <!-- Grid Line 160,000 -->
                                <div class="flex items-center gap-4">
                                    <span class="w-14 text-right shrink-0">160,000</span>
                                    <div class="flex-1 border-b border-slate-100"></div>
                                </div>
                                <!-- Grid Line 140,000 -->
                                <div class="flex items-center gap-4">
                                    <span class="w-14 text-right shrink-0">140,000</span>
                                    <div class="flex-1 border-b border-slate-100"></div>
                                </div>
                                <!-- Grid Line 120,000 -->
                                <div class="flex items-center gap-4">
                                    <span class="w-14 text-right shrink-0">120,000</span>
                                    <div class="flex-1 border-b border-slate-100"></div>
                                </div>
                                <!-- Grid Line 100,000 -->
                                <div class="flex items-center gap-4">
                                    <span class="w-14 text-right shrink-0">100,000</span>
                                    <div class="flex-1 border-b border-slate-100"></div>
                                </div>
                                <!-- Grid Line 80,000 -->
                                <div class="flex items-center gap-4">
                                    <span class="w-14 text-right shrink-0">80,000</span>
                                    <div class="flex-1 border-b border-slate-100"></div>
                                </div>
                                <!-- Grid Line 60,000 -->
                                <div class="flex items-center gap-4">
                                    <span class="w-14 text-right shrink-0">60,000</span>
                                    <div class="flex-1 border-b border-slate-100"></div>
                                </div>
                                <!-- Grid Line 40,000 -->
                                <div class="flex items-center gap-4">
                                    <span class="w-14 text-right shrink-0">40,000</span>
                                    <div class="flex-1 border-b border-slate-100"></div>
                                </div>
                            </div>

                            <!-- Bars Overlay -->
                            <div class="absolute inset-0 left-[72px] flex items-end justify-around pt-4 pb-0">
                                <!-- Bar 1 -->
                                <div class="w-6 sm:w-8 bg-brand-500 rounded-t-lg h-[82%]"></div>
                                <!-- Bar 2 -->
                                <div class="w-6 sm:w-8 bg-brand-500 rounded-t-lg h-[82%]"></div>
                                <!-- Bar 3 -->
                                <div class="w-6 sm:w-8 bg-brand-500 rounded-t-lg h-[74%]"></div>
                                <!-- Bar 4 -->
                                <div class="w-6 sm:w-8 bg-brand-500 rounded-t-lg h-[55%]"></div>
                                <!-- Bar 5 (with amber outstanding stack) -->
                                <div class="w-6 sm:w-8 flex flex-col justify-end h-[55%]">
                                    <div class="w-full bg-amber-400 rounded-t-lg h-[34%]"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Attendance Statistics (Donut Chart) -->
                    <div
                        class="lg:col-span-5 bg-white rounded-2xl p-6 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div class="flex items-start justify-between gap-4 mb-6">
                            <div>
                                <h2 class="text-base font-bold text-slate-900">Attendance statistics</h2>
                                <p class="text-xs text-slate-400 mt-0.5">Today · 0 records</p>
                            </div>
                            <span
                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-600 text-xs font-semibold">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                0% present
                            </span>
                        </div>

                        <div class="flex flex-col sm:flex-row items-center justify-center gap-8 py-4">
                            <!-- CSS Donut Chart -->
                            <div class="relative w-44 h-44 rounded-full flex items-center justify-center"
                                style="background: conic-gradient(
                                     #16a34a 0deg 305deg,
                                     #ef4444 305deg 345deg,
                                     #f59e0b 345deg 355deg,
                                     #94a3b8 355deg 360deg
                                 );">
                                <!-- Inner White Circle -->
                                <div class="w-28 h-28 rounded-full bg-white"></div>
                            </div>

                            <!-- Legend -->
                            <div class="space-y-3 text-xs font-medium text-slate-600">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-3 h-3 rounded-full bg-emerald-600 inline-block"></span>
                                    <span>Present</span>
                                </div>
                                <div class="flex items-center gap-2.5">
                                    <span class="w-3 h-3 rounded-full bg-amber-500 inline-block"></span>
                                    <span>Late</span>
                                </div>
                                <div class="flex items-center gap-2.5">
                                    <span class="w-3 h-3 rounded-full bg-red-500 inline-block"></span>
                                    <span>Absent</span>
                                </div>
                                <div class="flex items-center gap-2.5">
                                    <span class="w-3 h-3 rounded-full bg-slate-400 inline-block"></span>
                                    <span>Excused</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </main>

        </div>

    </div>

</body>

</html> --}}
@extends('admin.admin-layout')

@section('title', __('Admin Dashboard'))

@section('content')
    <!-- Dark Hero Banner -->
    <div
        class="bg-[#0d1220] text-white rounded-2xl p-6 sm:p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-6 shadow-sm">
        <div>
            <p class="text-xs font-bold tracking-wider text-amber-400 uppercase mb-1.5">
                {{ now()->format('l, d F Y') }}
            </p>
            <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight mb-1">
                Good evening, {{ Auth::user()->name }}.
            </h1>
            <p class="text-xs sm:text-sm text-slate-400">
                Here is how the center is performing today.
            </p>
        </div>

        <div class="flex items-center gap-8 sm:gap-10">
            <div class="text-center sm:text-right">
                <p class="text-2xl font-extrabold text-white leading-none">159</p>
                <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider mt-1.5">STUDENTS</p>
            </div>
            <div class="text-center sm:text-right">
                <p class="text-2xl font-extrabold text-white leading-none">10</p>
                <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider mt-1.5">ACTIVE</p>
            </div>
        </div>
    </div>

    <!-- Stat Cards Grid (Row 1) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-7 gap-4">

        <!-- Total Students -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
            <div class="w-9 h-9 rounded-xl bg-indigo-50 text-brand-500 flex items-center justify-center text-sm mb-5">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 leading-tight">159</p>
            <p class="text-xs text-slate-400 font-medium mt-1">Total students</p>
        </div>

        <!-- Teachers -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
            <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center text-sm mb-5">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 leading-tight">11</p>
            <p class="text-xs text-slate-400 font-medium mt-1">Teachers</p>
        </div>

        <!-- Assistants -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
            <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm mb-5">
                <i class="fa-solid fa-user-gear"></i>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 leading-tight">5</p>
            <p class="text-xs text-slate-400 font-medium mt-1">Assistants</p>
        </div>

        <!-- Active Classes -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
            <div class="w-9 h-9 rounded-xl bg-indigo-50 text-brand-500 flex items-center justify-center text-sm mb-5">
                <i class="fa-solid fa-layer-group"></i>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 leading-tight">10</p>
            <p class="text-xs text-slate-400 font-medium mt-1">Active classes</p>
        </div>

        <!-- Today's Sessions -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
            <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-sm mb-5">
                <i class="fa-regular fa-calendar-days"></i>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 leading-tight">4</p>
            <p class="text-xs text-slate-400 font-medium mt-1">Today's sessions</p>
        </div>

        <!-- Attendance Rate -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
            <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm mb-5">
                <i class="fa-regular fa-clipboard"></i>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 leading-tight">0%</p>
            <p class="text-xs text-slate-400 font-medium mt-1">Attendance rate</p>
        </div>

        <!-- Collected This Month -->
        <div
            class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)] flex flex-col justify-end">
            <p class="text-sm font-extrabold text-slate-500 leading-tight mb-1">EGP</p>
            <p class="text-2xl font-extrabold text-slate-900 leading-tight">109,500</p>
            <p class="text-xs text-slate-400 font-medium mt-1">Collected this month</p>
        </div>

    </div>

    <!-- Row 2: Pending Payments Card -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-7 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
            <div class="w-9 h-9 rounded-xl bg-red-50 text-red-500 flex items-center justify-center text-sm mb-5">
                <i class="fa-solid fa-circle-exclamation"></i>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 leading-tight">EGP 74,100</p>
            <p class="text-xs text-slate-400 font-medium mt-1">Pending payments</p>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Revenue Analytics (Bar Chart) -->
        <div
            class="lg:col-span-7 bg-white rounded-2xl p-6 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
            <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Revenue analytics</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Collected vs outstanding subscriptions, by
                        month</p>
                </div>
                <div class="flex items-center gap-4 text-xs font-medium text-slate-500">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-brand-500 inline-block"></span>
                        Collected
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-amber-400 inline-block"></span>
                        Outstanding
                    </span>
                </div>
            </div>

            <!-- CSS Bar Chart -->
            <div class="relative pt-4">
                <div class="space-y-5 text-xs text-slate-400">
                    <!-- Grid Line 180,000 -->
                    <div class="flex items-center gap-4">
                        <span class="w-14 text-right shrink-0">180,000</span>
                        <div class="flex-1 border-b border-slate-100"></div>
                    </div>
                    <!-- Grid Line 160,000 -->
                    <div class="flex items-center gap-4">
                        <span class="w-14 text-right shrink-0">160,000</span>
                        <div class="flex-1 border-b border-slate-100"></div>
                    </div>
                    <!-- Grid Line 140,000 -->
                    <div class="flex items-center gap-4">
                        <span class="w-14 text-right shrink-0">140,000</span>
                        <div class="flex-1 border-b border-slate-100"></div>
                    </div>
                    <!-- Grid Line 120,000 -->
                    <div class="flex items-center gap-4">
                        <span class="w-14 text-right shrink-0">120,000</span>
                        <div class="flex-1 border-b border-slate-100"></div>
                    </div>
                    <!-- Grid Line 100,000 -->
                    <div class="flex items-center gap-4">
                        <span class="w-14 text-right shrink-0">100,000</span>
                        <div class="flex-1 border-b border-slate-100"></div>
                    </div>
                    <!-- Grid Line 80,000 -->
                    <div class="flex items-center gap-4">
                        <span class="w-14 text-right shrink-0">80,000</span>
                        <div class="flex-1 border-b border-slate-100"></div>
                    </div>
                    <!-- Grid Line 60,000 -->
                    <div class="flex items-center gap-4">
                        <span class="w-14 text-right shrink-0">60,000</span>
                        <div class="flex-1 border-b border-slate-100"></div>
                    </div>
                    <!-- Grid Line 40,000 -->
                    <div class="flex items-center gap-4">
                        <span class="w-14 text-right shrink-0">40,000</span>
                        <div class="flex-1 border-b border-slate-100"></div>
                    </div>
                </div>

                <!-- Bars Overlay -->
                <div class="absolute inset-0 left-[72px] flex items-end justify-around pt-4 pb-0">
                    <!-- Bar 1 -->
                    <div class="w-6 sm:w-8 bg-brand-500 rounded-t-lg h-[82%]"></div>
                    <!-- Bar 2 -->
                    <div class="w-6 sm:w-8 bg-brand-500 rounded-t-lg h-[82%]"></div>
                    <!-- Bar 3 -->
                    <div class="w-6 sm:w-8 bg-brand-500 rounded-t-lg h-[74%]"></div>
                    <!-- Bar 4 -->
                    <div class="w-6 sm:w-8 bg-brand-500 rounded-t-lg h-[55%]"></div>
                    <!-- Bar 5 (with amber outstanding stack) -->
                    <div class="w-6 sm:w-8 flex flex-col justify-end h-[55%]">
                        <div class="w-full bg-amber-400 rounded-t-lg h-[34%]"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Statistics (Donut Chart) -->
        <div
            class="lg:col-span-5 bg-white rounded-2xl p-6 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
            <div class="flex items-start justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Attendance statistics</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Today · 0 records</p>
                </div>
                <span
                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-600 text-xs font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    0% present
                </span>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-8 py-4">
                <!-- CSS Donut Chart -->
                <div class="relative w-44 h-44 rounded-full flex items-center justify-center"
                    style="background: conic-gradient(
                                     #16a34a 0deg 305deg,
                                     #ef4444 305deg 345deg,
                                     #f59e0b 345deg 355deg,
                                     #94a3b8 355deg 360deg
                                 );">
                    <!-- Inner White Circle -->
                    <div class="w-28 h-28 rounded-full bg-white"></div>
                </div>

                <!-- Legend -->
                <div class="space-y-3 text-xs font-medium text-slate-600">
                    <div class="flex items-center gap-2.5">
                        <span class="w-3 h-3 rounded-full bg-emerald-600 inline-block"></span>
                        <span>Present</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="w-3 h-3 rounded-full bg-amber-500 inline-block"></span>
                        <span>Late</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="w-3 h-3 rounded-full bg-red-500 inline-block"></span>
                        <span>Absent</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="w-3 h-3 rounded-full bg-slate-400 inline-block"></span>
                        <span>Excused</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
