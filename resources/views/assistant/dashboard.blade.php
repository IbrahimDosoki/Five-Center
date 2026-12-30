<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Assistant Dashboard - Five Center EdTech Suite</title>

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

        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 9999px;
        }

        .brand-glow {
            box-shadow: 0 8px 20px -4px rgba(99, 91, 255, 0.45);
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
                            <span>Dashboard</span>
                        </a>
                    </div>

                    <!-- DAILY WORK -->
                    <div>
                        <p class="px-3 text-[10px] font-bold text-slate-500 tracking-widest uppercase mb-2">DAILY WORK
                        </p>
                        <div class="space-y-1">
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-regular fa-calendar-check text-xs w-4 text-center"></i>
                                <span>Today's Sessions</span>
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-regular fa-clipboard text-xs w-4 text-center"></i>
                                <span>Attendance</span>
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-solid fa-clock-rotate-left text-xs w-4 text-center"></i>
                                <span>Attendance History</span>
                            </a>
                        </div>
                    </div>

                    <!-- RECORDS -->
                    <div>
                        <p class="px-3 text-[10px] font-bold text-slate-500 tracking-widest uppercase mb-2">RECORDS</p>
                        <div class="space-y-1">
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-solid fa-user-group text-xs w-4 text-center"></i>
                                <span>Students</span>
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-solid fa-layer-group text-xs w-4 text-center"></i>
                                <span>Groups</span>
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-regular fa-calendar-days text-xs w-4 text-center"></i>
                                <span>Weekly Schedule</span>
                            </a>
                        </div>
                    </div>

                    <!-- ACCOUNT -->
                    <div>
                        <p class="px-3 text-[10px] font-bold text-slate-500 tracking-widest uppercase mb-2">ACCOUNT</p>
                        <div class="space-y-1">
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-regular fa-bell text-xs w-4 text-center"></i>
                                <span>Notifications</span>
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

            <!-- Bottom Assistant Profile -->
            <div class="p-4 border-t border-slate-800/80">
                <div class="flex items-center gap-3 p-2 rounded-xl bg-slate-800/50">
                    <div
                        class="w-9 h-9 rounded-xl bg-amber-500 flex items-center justify-center text-white font-bold text-xs shrink-0">
                        MH
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold text-white truncate">Assistant</p>
                        <p class="text-[11px] text-slate-400 truncate">Attendance Assistant</p>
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
                        <input type="text" placeholder="Search students, groups..."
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

                <!-- Breadcrumb + Header Row -->
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div>
                        <!-- Breadcrumb -->
                        <nav class="flex items-center gap-2 text-xs text-slate-400 mb-2">
                            <a href="#" class="hover:text-slate-600 transition-colors">Assistant</a>
                            <i class="fa-solid fa-chevron-right text-[9px]"></i>
                            <span class="text-slate-500">Overview</span>
                        </nav>

                        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                            Hello, Mariam
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-400 mt-1">
                            Today · Wed 30 Dec
                        </p>
                    </div>

                    <!-- Primary CTA -->
                    <div>
                        <a href="#"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-semibold text-xs sm:text-sm transition-all brand-glow">
                            <i class="fa-regular fa-clipboard text-xs"></i>
                            <span>Take attendance</span>
                        </a>
                    </div>
                </div>

                <!-- 6 KPI Stat Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">

                    <!-- Today's sessions -->
                    <div
                        class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div
                            class="w-9 h-9 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center text-sm mb-6">
                            <i class="fa-regular fa-calendar-days"></i>
                        </div>
                        <p class="text-2xl font-extrabold text-slate-900 leading-tight">0</p>
                        <p class="text-xs text-slate-400 font-medium mt-1">Today's sessions</p>
                    </div>

                    <!-- Need attendance -->
                    <div
                        class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div
                            class="w-9 h-9 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-sm mb-6">
                            <i class="fa-solid fa-circle-exclamation"></i>
                        </div>
                        <p class="text-2xl font-extrabold text-slate-900 leading-tight">0</p>
                        <p class="text-xs text-slate-400 font-medium mt-1">Need attendance</p>
                    </div>

                    <!-- Expected students -->
                    <div
                        class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div
                            class="w-9 h-9 rounded-xl bg-indigo-50 text-brand-500 flex items-center justify-center text-sm mb-6">
                            <i class="fa-solid fa-user-group"></i>
                        </div>
                        <p class="text-2xl font-extrabold text-slate-900 leading-tight">0</p>
                        <p class="text-xs text-slate-400 font-medium mt-1">Expected students</p>
                    </div>

                    <!-- Completed sessions -->
                    <div
                        class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div
                            class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm mb-6">
                            <i class="fa-regular fa-circle-check"></i>
                        </div>
                        <p class="text-2xl font-extrabold text-slate-900 leading-tight">0</p>
                        <p class="text-xs text-slate-400 font-medium mt-1">Completed sessions</p>
                    </div>

                    <!-- Absent -->
                    <div
                        class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div
                            class="w-9 h-9 rounded-xl bg-red-50 text-red-500 flex items-center justify-center text-sm mb-6">
                            <i class="fa-solid fa-user-xmark"></i>
                        </div>
                        <p class="text-2xl font-extrabold text-slate-900 leading-tight">0</p>
                        <p class="text-xs text-slate-400 font-medium mt-1">Absent</p>
                    </div>

                    <!-- Late -->
                    <div
                        class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div
                            class="w-9 h-9 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-sm mb-6">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                        <p class="text-2xl font-extrabold text-slate-900 leading-tight">0</p>
                        <p class="text-xs text-slate-400 font-medium mt-1">Late</p>
                    </div>

                </div>

                <!-- Main Two-Column Empty States -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                    <!-- Groups needing attendance (7 cols) -->
                    <div
                        class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)] flex flex-col">
                        <div class="p-6 pb-5 flex items-start justify-between gap-4">
                            <div>
                                <h2 class="text-base font-bold text-slate-900">Groups needing attendance</h2>
                                <p class="text-xs text-slate-400 mt-0.5">Sessions without a complete register</p>
                            </div>
                            <a href="#"
                                class="text-xs font-semibold text-slate-400 hover:text-brand-500 transition-colors">All
                                sessions</a>
                        </div>

                        <div
                            class="border-t border-slate-100 flex-1 flex flex-col items-center justify-center py-16 px-6 text-center">
                            <div
                                class="w-12 h-12 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-400 text-base mb-4">
                                <i class="fa-solid fa-check-double"></i>
                            </div>
                            <p class="text-sm font-bold text-slate-900">All registers complete</p>
                            <p class="text-xs text-slate-400 mt-1">Nothing needs attention right now.</p>
                        </div>
                    </div>

                    <!-- Today's timetable (5 cols) -->
                    <div
                        class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)] flex flex-col">
                        <div class="p-6 pb-5">
                            <h2 class="text-base font-bold text-slate-900">Today's timetable</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Wed 30 Dec</p>
                        </div>

                        <div
                            class="border-t border-slate-100 flex-1 flex flex-col items-center justify-center py-16 px-6 text-center">
                            <div
                                class="w-12 h-12 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-400 text-base mb-4">
                                <i class="fa-regular fa-calendar-xmark"></i>
                            </div>
                            <p class="text-sm font-bold text-slate-900">No sessions</p>
                            <p class="text-xs text-slate-400 mt-1">There are no classes on this day.</p>
                        </div>
                    </div>

                </div>

            </main>

        </div>

    </div>

</body>

</html>
