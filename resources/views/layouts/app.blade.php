<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="HydroNusa: Botol minum modern food-grade, bebas BPA, anti bocor, dan bergaransi resmi 1 tahun." />
    <title>@yield('title', 'HydroNusa: Botol Minum Andalan untuk Setiap Aktivitas')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />
    <link rel="shortcut icon" href="{{ asset('favicon.svg') }}" />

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
                id="vue-flash-toast"
                data-props="{{ json_encode(['message' => session('status')]) }}"
            ></div>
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
