<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .light-card {
            background: #ffffff;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.01);
        }
    </style>
</head>

<body class="antialiased text-slate-900 bg-white">
    <div class="min-h-screen relative">
        {{-- Aksen Latar Belakang Terang --}}
        <div class="absolute top-0 left-0 right-0 h-64 bg-linear-to-b from-emerald-50/50 to-transparent -z-10"></div>

        @include('layouts.navigation')

        @isset($header)
            <header class="pt-10 pb-4">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center space-x-3">
                        <div class="h-8 w-1.5 bg-emerald-500 rounded-full"></div>
                        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
                            {{ $header }}
                        </h1>
                    </div>
                </div>
            </header>
        @endisset

        <main class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>

</html>