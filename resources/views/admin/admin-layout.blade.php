<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', __('Dashboard')) - FIVE CENTER</title>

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

        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 9999px;
        }
    </style>

    {{-- لو صفحة معينة محتاجة CSS خاص بيها --}}
    @stack('styles')
</head>

<body class="font-sans antialiased text-slate-900 selection:bg-brand-500 selection:text-white">

    <div class="flex min-h-screen">

        {{-- استدعاء القائمة الجانبية --}}
        @include('admin.sidebar')

        <div class="flex-1 flex flex-col min-w-0">

            {{-- استدعاء الهيدر العلوي --}}
            @include('admin.header')

            {{-- محتوى كل صفحة هيتحقن هنا --}}
            <main class="flex-1 p-6 sm:p-8 space-y-6 max-w-[1600px] w-full mx-auto">
                @yield('content')
            </main>

        </div>

    </div>

    {{-- لو صفحة معينة محتاجة JS خاص بيها --}}
    @stack('scripts')
</body>

</html>
