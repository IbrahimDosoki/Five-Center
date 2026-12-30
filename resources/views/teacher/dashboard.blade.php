<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Teacher Dashboard - Five Center EdTech Suite</title>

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
            box-shadow: 0 8px 20px -4px rgba(99, 91, 255, 0.4);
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

                    <!-- TEACHING -->
                    <div>
                        <p class="px-3 text-[10px] font-bold text-slate-500 tracking-widest uppercase mb-2">TEACHING</p>
                        <div class="space-y-1">
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-solid fa-layer-group text-xs w-4 text-center"></i>
                                <span>My Groups</span>
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-solid fa-user-group text-xs w-4 text-center"></i>
                                <span>My Students</span>
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-regular fa-calendar-days text-xs w-4 text-center"></i>
                                <span>My Schedule</span>
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-regular fa-clipboard text-xs w-4 text-center"></i>
                                <span>Attendance Overview</span>
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-regular fa-file-lines text-xs w-4 text-center"></i>
                                <span>Exams</span>
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors">
                                <i class="fa-solid fa-chart-column text-xs w-4 text-center"></i>
                                <span>Student Results</span>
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

            <!-- Bottom Teacher Profile -->
            <div class="p-4 border-t border-slate-800/80">
                <div class="flex items-center gap-3 p-2 rounded-xl bg-slate-800/50">
                    <div
                        class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center text-white font-bold text-xs shrink-0">
                        AI
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold text-white truncate">Teacher</p>
                        <p class="text-[11px] text-slate-400 truncate">Mathematics Teacher</p>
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
                            <a href="#" class="hover:text-slate-600 transition-colors">Teacher</a>
                            <i class="fa-solid fa-chevron-right text-[9px]"></i>
                            <span class="text-slate-500">Overview</span>
                        </nav>

                        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                            Good evening, Ahmed
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-400 mt-1">
                            Here is your teaching day at a glance.
                        </p>
                    </div>

                    <!-- Quick Action Buttons -->
                    <div class="flex items-center gap-3">
                        <a href="#"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-semibold text-xs sm:text-sm transition-all brand-glow">
                            <i class="fa-regular fa-file-lines text-xs"></i>
                            <span>New exam</span>
                        </a>
                        <a href="#"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 font-semibold text-xs sm:text-sm shadow-sm transition-colors">
                            <i class="fa-regular fa-clipboard text-xs text-slate-500"></i>
                            <span>Attendance</span>
                        </a>
                    </div>
                </div>

                <!-- 4 KPI Stat Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                    <!-- My groups -->
                    <div
                        class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div
                            class="w-9 h-9 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center text-sm mb-6">
                            <i class="fa-solid fa-layer-group"></i>
                        </div>
                        <p class="text-2xl font-extrabold text-slate-900 leading-tight">2</p>
                        <p class="text-xs text-slate-400 font-medium mt-1">My groups</p>
                    </div>

                    <!-- Students -->
                    <div
                        class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div
                            class="w-9 h-9 rounded-xl bg-indigo-50 text-brand-500 flex items-center justify-center text-sm mb-6">
                            <i class="fa-solid fa-user-group"></i>
                        </div>
                        <p class="text-2xl font-extrabold text-slate-900 leading-tight">32</p>
                        <p class="text-xs text-slate-400 font-medium mt-1">Students</p>
                    </div>

                    <!-- Classes today -->
                    <div
                        class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div
                            class="w-9 h-9 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-sm mb-6">
                            <i class="fa-regular fa-calendar-days"></i>
                        </div>
                        <p class="text-2xl font-extrabold text-slate-900 leading-tight">1</p>
                        <p class="text-xs text-slate-400 font-medium mt-1">Classes today</p>
                    </div>

                    <!-- Attendance rate -->
                    <div
                        class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div
                            class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm mb-6">
                            <i class="fa-solid fa-gauge-high"></i>
                        </div>
                        <p class="text-2xl font-extrabold text-slate-900 leading-tight">89%</p>
                        <p class="text-xs text-slate-400 font-medium mt-1">Attendance rate</p>
                    </div>

                </div>

                <!-- Middle Section: Today's Classes (7 cols) + Attendance This Term (5 cols) -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                    <!-- Today's classes -->
                    <div
                        class="lg:col-span-7 bg-white rounded-2xl p-6 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)] flex flex-col">
                        <div class="flex items-start justify-between gap-4 mb-5">
                            <div>
                                <h2 class="text-base font-bold text-slate-900">Today's classes</h2>
                                <p class="text-xs text-slate-400 mt-0.5">Wed 30 Dec</p>
                            </div>
                            <a href="#"
                                class="text-xs font-semibold text-slate-400 hover:text-brand-500 transition-colors">Full
                                schedule</a>
                        </div>

                        <!-- Class Card -->
                        <div
                            class="border border-slate-200/80 rounded-xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-slate-50/40">
                            <div class="flex items-start sm:items-center gap-5">
                                <span class="text-xs font-bold text-slate-700 shrink-0 pt-1 sm:pt-0">8:30 AM</span>
                                <div>
                                    <p class="text-sm font-extrabold text-slate-900 leading-snug">
                                        Math Foundations 9
                                    </p>
                                    <p class="text-xs text-slate-400 mt-1">
                                        Room B2 · 90 min · Mathematics
                                    </p>
                                </div>
                            </div>
                            <a href="#"
                                class="inline-flex items-center justify-center px-8 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-slate-800 border border-slate-200 text-xs font-bold shadow-sm transition-colors shrink-0">
                                Open
                            </a>
                        </div>
                    </div>

                    <!-- Attendance this term -->
                    <div
                        class="lg:col-span-5 bg-white rounded-2xl p-6 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)] flex flex-col justify-between">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Attendance this term</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Present and late count as attended</p>
                        </div>

                        <!-- Donut Chart & Legend -->
                        <div class="my-6 flex flex-col items-center">
                            <div class="relative w-40 h-40 rounded-full flex items-center justify-center"
                                style="background: conic-gradient(
                                     #16a34a 0deg 290deg,
                                     #ef4444 290deg 330deg,
                                     #94a3b8 330deg 355deg,
                                     #f59e0b 355deg 360deg
                                 );">
                                <div class="w-24 h-24 rounded-full bg-white"></div>
                            </div>

                            <!-- Legend -->
                            <div
                                class="flex flex-wrap items-center justify-center gap-4 mt-5 text-[11px] font-medium text-slate-500">
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 inline-block"></span>
                                    Present
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-400 inline-block"></span>
                                    Late
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-slate-400 inline-block"></span>
                                    Excused
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-red-500 inline-block"></span>
                                    Absent
                                </span>
                            </div>
                        </div>

                        <!-- 4 Mini Breakdown Boxes -->
                        <div class="grid grid-cols-4 gap-2.5 pt-2">
                            <div class="rounded-xl bg-slate-50 p-3 text-center">
                                <p class="text-lg font-extrabold text-slate-900 leading-tight">110</p>
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mt-1">PRESENT
                                </p>
                            </div>
                            <div class="rounded-xl bg-amber-50/70 p-3 text-center">
                                <p class="text-lg font-extrabold text-amber-600 leading-tight">0</p>
                                <p class="text-[9px] font-bold text-amber-500/80 uppercase tracking-wider mt-1">LATE
                                </p>
                            </div>
                            <div class="rounded-xl bg-red-50/70 p-3 text-center">
                                <p class="text-lg font-extrabold text-red-600 leading-tight">14</p>
                                <p class="text-[9px] font-bold text-red-400 uppercase tracking-wider mt-1">ABSENT</p>
                            </div>
                            <div class="rounded-xl bg-slate-100/70 p-3 text-center">
                                <p class="text-lg font-extrabold text-slate-800 leading-tight">4</p>
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mt-1">EXCUSED
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Bottom Section: Upcoming Exams (7 cols) + Recent Performance (5 cols) -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                    <!-- Upcoming exams -->
                    <div
                        class="lg:col-span-7 bg-white rounded-2xl p-6 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div class="flex items-start justify-between gap-4 mb-5">
                            <div>
                                <h2 class="text-base font-bold text-slate-900">Upcoming exams</h2>
                                <p class="text-xs text-slate-400 mt-0.5">Scheduled assessments in your groups</p>
                            </div>
                            <a href="#"
                                class="text-xs font-semibold text-slate-400 hover:text-brand-500 transition-colors">Manage</a>
                        </div>

                        <div
                            class="border border-slate-200/80 rounded-xl p-4 bg-slate-50/40 flex items-center justify-between">
                            <div>
                                <p class="text-sm font-bold text-slate-900">Mathematics</p>
                                <p class="text-xs text-slate-400 mt-0.5">Math Foundations 9 · 30 Dec 2026</p>
                            </div>
                            <span
                                class="px-2.5 py-1 rounded-lg bg-indigo-50 text-brand-600 text-xs font-semibold">Scheduled</span>
                        </div>
                    </div>

                    <!-- Recent performance -->
                    <div
                        class="lg:col-span-5 bg-white rounded-2xl p-6 border border-slate-200/70 shadow-[0_2px_8px_-4px_rgba(15,23,42,0.04)]">
                        <div class="flex items-start justify-between gap-4 mb-5">
                            <div>
                                <h2 class="text-base font-bold text-slate-900">Recent performance</h2>
                                <p class="text-xs text-slate-400 mt-0.5">Average score per graded exam</p>
                            </div>
                            <a href="#"
                                class="text-xs font-semibold text-slate-400 hover:text-brand-500 transition-colors">Student
                                results</a>
                        </div>

                        <div
                            class="border border-slate-200/80 rounded-xl p-4 bg-slate-50/40 flex items-center justify-between">
                            <div>
                                <p class="text-sm font-bold text-slate-900">Mathematics Quiz 1</p>
                                <p class="text-xs text-slate-400 mt-0.5">Math Foundations 9</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg bg-indigo-50 text-brand-600 text-xs font-extrabold">83
                                · B</span>
                        </div>
                    </div>

                </div>

            </main>

        </div>

    </div>

</body>

</html>
