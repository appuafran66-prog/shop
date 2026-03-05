<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased" style="font-family: 'Inter', sans-serif;">
        <div class="flex min-h-screen">
            {{-- Left: Branding Panel --}}
            <div class="hidden lg:flex lg:w-1/2 lg:flex-col lg:justify-between bg-indigo-600 p-12">
                <div>
                    <a href="/" class="flex items-center gap-x-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-white/20">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <span class="text-xl font-bold text-white">{{ config('app.name', 'EcomPro') }}</span>
                    </a>
                </div>
                <div>
                    <blockquote class="space-y-4">
                        <p class="text-2xl font-semibold leading-relaxed text-white/90">"The best e-commerce platform we've ever used. It streamlined our entire operations."</p>
                        <footer class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-full bg-white/20 flex items-center justify-center text-white font-bold">A</div>
                            <div>
                                <p class="text-sm font-semibold text-white">Alex Johnson</p>
                                <p class="text-sm text-indigo-200">Store Manager</p>
                            </div>
                        </footer>
                    </blockquote>
                </div>
                <p class="text-sm text-indigo-200">&copy; {{ date('Y') }} {{ config('app.name', 'EcomPro') }}. All rights reserved.</p>
            </div>

            {{-- Right: Auth Form --}}
            <div class="flex w-full flex-col justify-center px-4 sm:px-6 lg:w-1/2 lg:px-12">
                <div class="mx-auto w-full max-w-sm">
                    {{-- Mobile logo --}}
                    <div class="mb-8 lg:hidden">
                        <a href="/" class="flex items-center gap-x-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-600">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <span class="text-xl font-bold text-gray-900">{{ config('app.name', 'EcomPro') }}</span>
                        </a>
                    </div>

                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
