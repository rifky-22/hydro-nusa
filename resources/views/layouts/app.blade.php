<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="HydroNusa — Botol minum modern food-grade, bebas BPA, anti bocor, dan bergaransi resmi 1 tahun." />
    <title>@yield('title', 'HydroNusa — Botol Minum Andalan untuk Setiap Aktivitas')</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <div id="top" class="min-h-screen flex flex-col">

        @if (session('status'))
            <div
                data-flash-toast
                role="status"
                class="fixed top-20 right-4 sm:right-6 z-50 max-w-sm bg-slate-900 text-white px-4 py-3 rounded-2xl shadow-xl border border-teal-500/40 flex items-start gap-3"
            >
                <span class="mt-0.5 w-5 h-5 rounded-full bg-teal-500 text-slate-950 flex items-center justify-center shrink-0">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </span>
                <p class="text-xs sm:text-sm leading-relaxed flex-1">{{ session('status') }}</p>
                <button type="button" data-close-toast aria-label="Tutup notifikasi" class="text-slate-400 hover:text-white text-lg leading-none cursor-pointer">&times;</button>
            </div>
        @endif

        @include('partials.navbar')

        <main class="flex-1">
            @yield('content')
        </main>

        @include('partials.footer')
        @include('partials.chat-widget')
        @include('partials.login-modal')

    </div>
</body>
</html>
