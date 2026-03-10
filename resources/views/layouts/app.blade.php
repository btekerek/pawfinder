<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'PawFinder') }} - PawFinder</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-base-200 font-sans">

    {{-- Navbar --}}
    <div class="navbar bg-base-100 shadow-sm px-4 lg:px-8">
        <div class="navbar-start">
            <div class="dropdown">
                <div tabindex="0" role="button" class="btn btn-ghost lg:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
                    </svg>
                </div>
                <ul tabindex="0" class="menu menu-sm dropdown-content bg-base-100 rounded-box z-10 mt-3 w-56 p-2 shadow">
                    <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                    <li><a href="{{ route('pets.index') }}" class="{{ request()->routeIs('pets.index') || request()->routeIs('pets.show') ? 'active' : '' }}">Pets</a></li>
                    @auth
                        <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a></li>
                        <li><a href="{{ route('favorites.index') }}" class="{{ request()->routeIs('favorites.*') ? 'active' : '' }}">Favorites</a></li>
                    @endauth
                </ul>
            </div>
            <a href="{{ route('home') }}" class="btn btn-ghost text-xl text-primary">
                🐾 PawFinder
            </a>
        </div>

        <div class="navbar-center hidden lg:flex">
            <ul class="menu menu-horizontal px-1 gap-1">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                <li><a href="{{ route('pets.index') }}" class="{{ request()->routeIs('pets.index') || request()->routeIs('pets.show') ? 'active' : '' }}">Pets</a></li>
                @auth
                    <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a></li>
                    <li><a href="{{ route('favorites.index') }}" class="{{ request()->routeIs('favorites.*') ? 'active' : '' }}">Favorites</a></li>
                @endauth
            </ul>
        </div>

        <div class="navbar-end gap-2">
            @auth
                <a href="{{ route('pets.create') }}" class="btn btn-primary btn-sm">+ List a Pet</a>
                <div class="dropdown dropdown-end">
                    <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar placeholder">
                        <div class="bg-primary text-primary-content w-10 rounded-full">
                            <span>{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                        </div>
                    </div>
                    <ul tabindex="0" class="menu menu-sm dropdown-content bg-base-100 rounded-box z-10 mt-3 w-56 p-2 shadow">
                        <li class="menu-title">{{ auth()->user()->name }}</li>
                        <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li><a href="{{ route('pets.my') }}">My Pets</a></li>
                        <li><a href="{{ route('applications.my') }}">My Applications</a></li>
                        <li><a href="{{ route('applications.received') }}">Received Applications</a></li>
                        <li><a href="{{ route('favorites.index') }}">Favorites</a></li>
                        @if(auth()->user()->is_admin)
                            <li class="menu-title mt-2">Admin</li>
                            <li><a href="{{ route('admin.dashboard') }}">Admin Panel</a></li>
                        @endif
                        <div class="divider my-0"></div>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Log in</a>
                @if(Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Sign up</a>
                @endif
            @endauth
        </div>
    </div>

    {{-- Flash messages --}}
    @if(session('success') || session('status'))
        <div class="container mx-auto px-4 mt-4">
            <div role="alert" class="alert alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') ?? session('status') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="container mx-auto px-4 mt-4">
            <div role="alert" class="alert alert-error">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    {{-- Page heading slot (optional) --}}
    @isset($header)
        <div class="container mx-auto px-4 mt-6">
            <div class="bg-base-100 rounded-xl shadow-sm p-6">
                {{ $header }}
            </div>
        </div>
    @endisset

    {{-- Main content --}}
    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="footer footer-center bg-base-100 text-base-content p-6 mt-8 border-t border-base-300">
        <aside>
            <p class="text-sm text-base-content/60">© {{ date('Y') }} PawFinder. All rights reserved.</p>
        </aside>
    </footer>

</body>
</html>
