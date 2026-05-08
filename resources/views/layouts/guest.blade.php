<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="auth-shell font-sans text-slate-900 antialiased">
        <div class="flex min-h-screen flex-col items-center justify-center px-5 py-8 sm:px-6">
            <div class="mb-6">
                <a href="/">
                    <x-application-logo class="h-20 w-20 fill-current text-emerald-700" />
                </a>
            </div>

            <div class="mb-6 max-w-md text-center">
                <p class="text-xs font-semibold uppercase tracking-[0.32em] text-emerald-700">ADN Travel</p>
                <h1 class="mt-3 text-3xl font-semibold text-slate-950">Dang nhap de tiep tuc hanh trinh booking</h1>
                <p class="mt-3 text-sm leading-7 text-slate-600">Tu day, user co the dat tour, tao payment demo va gui review. Admin va staff co luong quan tri rieng sau khi dang nhap.</p>
            </div>

            <div class="auth-card sm:max-w-md">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
