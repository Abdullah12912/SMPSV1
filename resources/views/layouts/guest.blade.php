<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Login - SMPS V1</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
        </style>
    </head>
    <body class="antialiased text-slate-800 bg-slate-50">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-tr from-slate-100 via-slate-50 to-emerald-50/30 px-4">
            <div class="text-center space-y-2 mb-2">
                <span class="h-12 w-12 rounded-2xl bg-emerald-800 text-white flex items-center justify-center mx-auto text-xl font-black border border-emerald-950 shadow-lg">S</span>
                <h1 class="text-xl font-bold text-slate-900 tracking-tight">Sistem Manajemen Pembinaan Santri</h1>
                <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider">SMPS V1.0 - Bidang Pengasuhan</p>
            </div>

            <div class="w-full sm:max-w-md mt-4 px-6 py-8 bg-white border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden sm:rounded-2xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
