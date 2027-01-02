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
