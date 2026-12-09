<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>BinsVent — Kantin Kejujuran Kampus</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
        </style>
    </head>
    <body class="bg-gradient-to-br from-amber-50 via-orange-50/40 to-amber-100/60 text-stone-800 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center px-4 py-8">
            <!-- Brand BinsVent -->
            <a href="{{ route('catalog.index') }}" class="flex flex-col items-center gap-2 mb-6 group">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center text-white shadow-lg shadow-amber-500/30 group-hover:scale-105 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" />
                    </svg>
                </div>
                <div class="text-center">
                    <span class="text-2xl font-extrabold tracking-tight text-stone-900">Bins<span class="text-amber-600">Vent</span></span>
                    <p class="text-xs text-stone-500">Kantin Kejujuran Digital Kampus</p>
                </div>
            </a>

            <!-- Kartu Form -->
            <div class="w-full sm:max-w-md px-6 sm:px-8 py-7 bg-white shadow-xl shadow-amber-900/5 border border-amber-100 rounded-3xl">
                {{ $slot }}
            </div>

            <a href="{{ route('catalog.index') }}" class="mt-6 text-xs font-semibold text-stone-500 hover:text-amber-700 transition">
                &larr; Kembali ke Etalase Katalog
            </a>
        </div>
    </body>
</html>