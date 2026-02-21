<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Mehnikah') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/landing.css', 'resources/js/app.js'])
        
        <style>
            body { font-family: 'Montserrat', sans-serif; }
            .font-serif { font-family: 'Playfair Display', serif; }
        </style>
    </head>
    <body class="bg-zinc-50 text-zinc-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center p-6 sm:pt-0">
            <div class="mb-8" data-aos="fade-down">
                <a href="/" class="flex items-center gap-2 group">
                    <div class="w-12 h-12 bg-zinc-900 text-white rounded-2xl shadow-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                        <span class="text-xl font-bold">M</span>
                    </div>
                    <span class="text-2xl font-serif font-black uppercase tracking-tighter">Mehnikah</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md bg-white p-10 rounded-[2.5rem] border border-zinc-200 shadow-2xl overflow-hidden relative">
                <!-- Decorative element -->
                <div class="absolute -top-12 -right-12 w-32 h-32 bg-indigo-50 rounded-full blur-3xl opacity-50"></div>
                <div class="absolute -bottom-12 -left-12 w-32 h-32 bg-pink-50 rounded-full blur-3xl opacity-50"></div>
                
                <div class="relative">
                    {{ $slot }}
                </div>
            </div>

            <div class="mt-8 text-center" data-aos="fade-up">
                <p class="text-xs text-zinc-400 font-medium italic">&copy; 2026 Mehnikah - Crafted for your special moments.</p>
            </div>
        </div>
    </body>
</html>
