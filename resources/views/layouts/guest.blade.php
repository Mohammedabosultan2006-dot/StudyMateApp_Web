<!DOCTYPE html>
<html lang="ar" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'StudyMate') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=cairo:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased">
        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-10 bg-slate-50">
            <a href="/" class="mb-8 inline-flex items-center gap-3 text-slate-950">
                <span class="grid h-12 w-12 place-items-center rounded-lg bg-cyan-500 text-xl font-black text-white">SM</span>
                <span class="text-2xl font-extrabold">StudyMate</span>
            </a>

            <div class="w-full sm:max-w-md rounded-lg border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/70">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
