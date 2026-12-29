<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Five Center') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-[#f8fafc] min-h-screen flex flex-col">

    <!-- Container -->
    <div class="max-w-7xl mx-auto w-full px-6 flex-grow">
        
        <!-- Header -->
        <header class="flex items-center justify-between py-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gray-900 text-white font-bold flex items-center justify-center text-lg shadow-sm">5</div>
                <div>
                    <span class="block font-bold text-gray-900 text-sm tracking-tight">FIVE CENTER</span>
                    <span class="block text-[10px] text-gray-500 uppercase tracking-widest font-semibold">PREMIUM EDUCATIONAL CENTER</span>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-indigo-600 transition">Sign in</a>
                <a href="{{ route('register') }}" class="px-5 py-2 bg-indigo-600 text-white rounded-full text-sm font-semibold hover:bg-indigo-700 transition shadow-sm">Create account</a>
            </div>
        </header>

        <!-- Main Content -->
        <main class="py-16">
            <div class="text-xs font-bold text-indigo-700 uppercase tracking-widest mb-4">MIT ABU GHALIB · DAMIETTA</div>
            <h1 class="text-7xl font-extrabold text-gray-900 leading-[1.05] max-w-4xl">
                The operating system for a <span class="text-indigo-600">modern</span> tutoring center.
            </h1>
            <p class="mt-6 text-xl text-gray-600 max-w-2xl">
                Students, teachers, assistants and administrators each get a focused workspace. Attendance takes minutes, timetables flag conflicts, and every payment stays traceable.
            </p>
            
            <div class="mt-10 flex gap-4">
                <a href="{{ url('/dashboard') }}" class="px-6 py-3 bg-indigo-600 text-white rounded-xl font-semibold hover:bg-indigo-700 transition shadow-sm">Open the platform →</a>
                <a href="{{ route('register') }}" class="px-6 py-3 bg-white text-gray-900 rounded-xl font-semibold border border-gray-200 hover:border-gray-300 transition">I'm a new student</a>
            </div>

            <!-- Features Grid -->
            <div class="mt-16 grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $features = [
                        ['title' => 'Administrator', 'desc' => 'Students, staff, finance, timetables and reports across the whole center.'],
                        ['title' => 'Teacher', 'desc' => 'Your groups, class notes, exam grades and student performance.'],
                        ['title' => 'Assistant', 'desc' => 'Fast tablet-friendly attendance for today\'s sessions.'],
                        ['title' => 'Student', 'desc' => 'Your timetable, results, attendance and announcements in one place.'],
                    ];
                @endphp
                @foreach($features as $feature)
                    <div class="p-6 bg-white rounded-2xl border border-gray-200 shadow-sm">
                        <div class="mb-4 text-indigo-700">
                             <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                        </div>
                        <h3 class="font-bold text-gray-900">{{ $feature['title'] }}</h3>
                        <p class="mt-2 text-sm text-gray-500">{{ $feature['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </main>
    </div>

    <!-- Footer -->
    <footer class="max-w-7xl mx-auto w-full px-6 py-8 text-sm text-gray-500">
        Signed in already? <a href="{{ url('/dashboard') }}" class="text-indigo-700 font-medium hover:underline">Go to your dashboard</a> · 
        New here? <a href="{{ route('register') }}" class="text-indigo-700 font-medium hover:underline">Create an account</a>
    </footer>

</body>
</html>
