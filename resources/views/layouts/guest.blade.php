<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name', 'PawFinder') }} - PawFinder</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-base-200 min-h-screen flex flex-col">
        <div class="flex-1 flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div>
                <a href="{{ route('home') }}" class="text-3xl font-bold text-primary">
                    🐾 PawFinder
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6">
                {{ $slot }}
            </div>
        </div>

        <footer class="footer footer-center bg-base-100 text-base-content p-6 mt-8 border-t border-base-300">
            <aside>
                <p class="text-sm text-base-content/60">© {{ date('Y') }} PawFinder. All rights reserved.</p>
                <p class="text-sm">
                    <a href="{{ route('contact.form') }}" class="link link-primary">Contact Support</a>
                </p>
            </aside>
        </footer>
    </body>
</html>
