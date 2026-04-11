<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $metaDescription ?? 'Find adoptable pets, save favorites, and connect with pet owners on PawFinder.' }}">
    <title>{{ $title ?? config('app.name', 'PawFinder') }} - PawFinder</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-base-200 font-sans overflow-x-hidden">

    {{-- Navbar --}}
    <div class="navbar bg-base-100 shadow-md px-4 lg:px-8 py-4">
        <div class="navbar-start">
            <div class="dropdown">
                <button type="button" tabindex="0" aria-label="Open navigation menu" class="btn btn-ghost btn-lg lg:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
                    </svg>
                </button>
                <ul tabindex="0" class="menu menu-lg dropdown-content bg-base-100 rounded-box z-10 mt-3 w-56 p-3 shadow-xl">
                    <li><a href="{{ route('home') }}" class="text-lg {{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                    <li><a href="{{ route('pets.index') }}" class="text-lg {{ request()->routeIs('pets.index') || request()->routeIs('pets.show') ? 'active' : '' }}">Pets</a></li>
                    @auth
                        @if(auth()->user()->is_admin)
                            <li>
                                <details>
                                    <summary class="text-lg {{ request()->routeIs('admin.*') ? 'active' : '' }}">Dashboard</summary>
                                    <ul>
                                        <li><a href="{{ route('admin.dashboard') }}">Overview</a></li>
                                        <li><a href="{{ route('admin.users.index') }}">Manage Users</a></li>
                                        <li><a href="{{ route('admin.pets.index') }}">Manage Pets</a></li>
                                        <li><a href="{{ route('admin.tags.index') }}">Manage Tags</a></li>
                                        <li><a href="{{ route('admin.applications.index') }}">Manage Applications</a></li>
                                        <li><a href="{{ route('admin.contact.index') }}">Contact Messages</a></li>
                                    </ul>
                                </details>
                            </li>
                        @else
                            <li><a href="{{ route('dashboard') }}" class="text-lg {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a></li>
                        @endif
                        <li><a href="{{ route('favorites.index') }}" class="text-lg {{ request()->routeIs('favorites.*') ? 'active' : '' }}">Favorites</a></li>
                        @php
                            $__chatUnread = \App\Models\Message::where('sender_id','!=',auth()->id())->whereNull('read_at')->whereHas('conversation',fn($q)=>$q->where('user1_id',auth()->id())->orWhere('user2_id',auth()->id()))->count();
                        @endphp
                        <li>
                            <a href="{{ route('chat.index') }}" class="text-lg {{ request()->routeIs('chat.*') ? 'active' : '' }}">
                                Messages
                                @if($__chatUnread) <span class="badge badge-primary badge-sm ml-1">{{ $__chatUnread }}</span> @endif
                            </a>
                        </li>
                    @endauth
                    @if(!auth()->check() || (auth()->check() && !auth()->user()->is_admin))
                    <li><a href="{{ route('contact.form') }}" class="text-lg {{ request()->routeIs('contact.form') ? 'active' : '' }}">Contact</a></li>
                    @endif
                </ul>
            </div>
            <a href="{{ route('home') }}" class="btn btn-ghost text-3xl font-bold text-primary px-2">
                🐾 PawFinder
            </a>
        </div>

        <div class="navbar-center hidden lg:flex">
            <ul class="menu menu-horizontal px-1 gap-2">
                <li><a href="{{ route('home') }}" class="text-lg {{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                <li><a href="{{ route('pets.index') }}" class="text-lg {{ request()->routeIs('pets.index') || request()->routeIs('pets.show') ? 'active' : '' }}">Pets</a></li>
                @auth
                    @if(auth()->user()->is_admin)
                        <li>
                            <details>
                                <summary class="text-lg {{ request()->routeIs('admin.*') ? 'active' : '' }}">Dashboard</summary>
                                <ul class="p-2 bg-base-100 rounded-box shadow-lg z-20 min-w-56">
                                    <li><a href="{{ route('admin.dashboard') }}">Overview</a></li>
                                    <li><a href="{{ route('admin.users.index') }}">Manage Users</a></li>
                                    <li><a href="{{ route('admin.pets.index') }}">Manage Pets</a></li>
                                    <li><a href="{{ route('admin.tags.index') }}">Manage Tags</a></li>
                                    <li><a href="{{ route('admin.applications.index') }}">Manage Applications</a></li>
                                    <li><a href="{{ route('admin.contact.index') }}">Contact Messages</a></li>
                                </ul>
                            </details>
                        </li>
                    @else
                        <li><a href="{{ route('dashboard') }}" class="text-lg {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a></li>
                    @endif
                    <li><a href="{{ route('favorites.index') }}" class="text-lg {{ request()->routeIs('favorites.*') ? 'active' : '' }}">Favorites</a></li>
                    <li>
                        <a href="{{ route('chat.index') }}" class="text-lg {{ request()->routeIs('chat.*') ? 'active' : '' }}">
                            Messages
                            @php
                                $__chatUnread = \App\Models\Message::where('sender_id','!=',auth()->id())->whereNull('read_at')->whereHas('conversation',fn($q)=>$q->where('user1_id',auth()->id())->orWhere('user2_id',auth()->id()))->count();
                            @endphp
                            @if($__chatUnread) <span class="badge badge-primary badge-sm ml-1">{{ $__chatUnread }}</span> @endif
                        </a>
                    </li>
                @endauth
                @if(!auth()->check() || (auth()->check() && !auth()->user()->is_admin))
                <li><a href="{{ route('contact.form') }}" class="text-lg {{ request()->routeIs('contact.form') ? 'active' : '' }}">Contact</a></li>
                @endif
            </ul>
        </div>

        <div class="navbar-end gap-3">
            @auth
                <a href="{{ route('pets.create') }}" class="btn btn-primary btn-md lg:btn-lg">+ List a Pet</a>
                <div class="dropdown dropdown-end">
                    <div tabindex="0" role="button" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-base-200 transition-colors cursor-pointer">
                        <div class="w-12 h-12 bg-primary text-primary-content rounded-full flex items-center justify-center text-base font-bold" style="line-height: 1;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                        <span class="flex items-center text-sm font-medium">{{ auth()->user()->name }}</span>
                    </div>
                    <ul tabindex="0" class="menu menu-lg dropdown-content bg-base-100 rounded-box z-10 mt-3 w-56 p-3 shadow-xl">
                        <li class="menu-title text-lg">{{ auth()->user()->name }}</li>
                        <li><a href="{{ auth()->user()->is_admin ? route('admin.dashboard') : route('dashboard') }}" class="w-full text-base">Dashboard</a></li>
                        <li><a href="{{ route('pets.my') }}" class="w-full text-base">My Pets</a></li>
                        <li><a href="{{ route('applications.my') }}" class="w-full text-base">My Applications</a></li>
                        <li><a href="{{ route('applications.received') }}" class="w-full text-base">Received Applications</a></li>
                        <li><a href="{{ route('favorites.index') }}" class="w-full text-base">Favorites</a></li>
                        <li>
                            <a href="{{ route('chat.index') }}" class="w-full flex items-center justify-between text-base">
                                <span>Messages</span>
                                @php
                                    $__chatUnread = \App\Models\Message::where('sender_id','!=',auth()->id())->whereNull('read_at')->whereHas('conversation',fn($q)=>$q->where('user1_id',auth()->id())->orWhere('user2_id',auth()->id()))->count();
                                @endphp
                                @if($__chatUnread) <span class="badge badge-primary badge-xs">{{ $__chatUnread }}</span> @endif
                            </a>
                        </li>
                        @if(!auth()->user()->is_admin)
                        <li><a href="{{ route('contact.form') }}" class="w-full text-base">Contact Admin</a></li>
                        @endif
                        <div class="divider my-2"></div>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="w-full">
                                @csrf
                                <button type="submit" class="w-full h-full px-0 py-0 text-left text-base hover:bg-base-100">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost btn-md lg:btn-lg text-base">Log in</a>
                @if(Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-primary btn-md lg:btn-lg">Sign up</a>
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
                <span>{!! session('error') !!}</span>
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
