<x-app-layout title="Dashboard">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-10">
            <div>
                <p class="text-sm text-base-content/60 uppercase tracking-wide font-medium">Dashboard</p>
                <h1 class="text-4xl font-bold tracking-tight mt-1">
                    {{ $greeting === 'welcome' ? 'Welcome' : 'Welcome back' }}, {{ explode(' ', auth()->user()->name)[0] }} 👋
                </h1>
                <p class="text-base-content/60 mt-2">Here's what's happening with your listings today.</p>
            </div>
            <a href="{{ route('pets.create') }}" class="btn btn-lg btn-primary shadow-md">
                + List a New Pet
            </a>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-10">
            <a href="{{ route('pets.my') }}" class="bg-base-100 rounded-2xl shadow-md p-6 hover:shadow-lg hover:-translate-y-0.5 transition-all">
                <div class="flex items-center justify-between">
                    <div class="bg-primary/10 rounded-xl p-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l7-3 7 3z"/></svg>
                    </div>
                    <span class="text-3xl font-bold text-primary">{{ $stats['pets'] }}</span>
                </div>
                <p class="mt-3 text-sm font-medium text-base-content/70">My Listings</p>
            </a>

            <a href="{{ route('applications.my') }}" class="bg-base-100 rounded-2xl shadow-md p-6 hover:shadow-lg hover:-translate-y-0.5 transition-all">
                <div class="flex items-center justify-between">
                    <div class="bg-secondary/10 rounded-xl p-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <span class="text-3xl font-bold text-secondary">{{ $stats['applications'] }}</span>
                </div>
                <p class="mt-3 text-sm font-medium text-base-content/70">My Applications</p>
            </a>

            <a href="{{ route('favorites.index') }}" class="bg-base-100 rounded-2xl shadow-md p-6 hover:shadow-lg hover:-translate-y-0.5 transition-all">
                <div class="flex items-center justify-between">
                    <div class="bg-accent/10 rounded-xl p-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </div>
                    <span class="text-3xl font-bold text-accent">{{ $stats['favorites'] }}</span>
                </div>
                <p class="mt-3 text-sm font-medium text-base-content/70">Favorites</p>
            </a>

            <a href="{{ route('applications.received') }}" class="bg-base-100 rounded-2xl shadow-md p-6 hover:shadow-lg hover:-translate-y-0.5 transition-all">
                <div class="flex items-center justify-between">
                    <div class="bg-amber-100 rounded-xl p-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    </div>
                    <span class="text-3xl font-bold text-amber-600">{{ $stats['received_applications'] }}</span>
                </div>
                <p class="mt-3 text-sm font-medium text-base-content/70">Received</p>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {{-- Recent Pets --}}
            <div class="bg-base-100 rounded-2xl shadow-md p-6">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-bold">My Recent Listings</h2>
                    <a href="{{ route('pets.my') }}" class="link link-primary text-sm">View all →</a>
                </div>
                @if($recentPets->count() > 0)
                    <div class="space-y-3">
                        @foreach($recentPets as $pet)
                            <div class="flex items-center gap-4 p-3 rounded-xl hover:bg-base-200/50 transition-colors cursor-pointer"
                                 role="link"
                                 tabindex="0"
                                 onclick="window.location.href='{{ route('pets.show', $pet) }}'"
                                 onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); window.location.href='{{ route('pets.show', $pet) }}'; }">
                                <div class="w-16 h-16 bg-base-200 rounded-xl flex items-center justify-center flex-shrink-0 overflow-hidden">
                                    <img src="{{ $pet->image_thumb_src }}" class="w-full h-full object-cover" loading="lazy">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <a href="{{ route('pets.show', $pet) }}" class="font-semibold hover:text-primary truncate block">{{ $pet->name }}</a>
                                    <p class="text-sm text-base-content/60 truncate">{{ $pet->breed ?? ucfirst($pet->species) }}</p>
                                </div>
                                @if($pet->status === 'available')
                                    <span class="badge bg-emerald-50 text-emerald-700 border-emerald-200">Available</span>
                                @elseif($pet->status === 'pending')
                                    <span class="badge bg-amber-50 text-amber-700 border-amber-200">Pending</span>
                                @else
                                    <span class="badge bg-slate-100 text-slate-600 border-slate-200">Adopted</span>
                                @endif
                                <a href="{{ route('pets.edit', $pet) }}" class="btn btn-ghost btn-sm" onclick="event.stopPropagation();">Edit</a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-10">
                        <div class="text-5xl mb-3">🐾</div>
                        <p class="text-base-content/60">You haven't listed any pets yet.</p>
                        <a href="{{ route('pets.create') }}" class="btn btn-primary btn-sm mt-4">List Your First Pet</a>
                    </div>
                @endif
            </div>

            {{-- Pending Applications --}}
            <div class="bg-base-100 rounded-2xl shadow-md p-6">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-bold">Pending Applications</h2>
                    <a href="{{ route('applications.received') }}" class="link link-primary text-sm">View all →</a>
                </div>
                @if($pendingApplications->count() > 0)
                    <div class="space-y-3">
                        @foreach($pendingApplications as $application)
                            <a href="{{ route('applications.show', $application) }}"
                               class="block p-4 rounded-xl border border-base-200 hover:border-primary/40 hover:bg-base-200/30 transition-all">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="font-semibold truncate">
                                            {{ $application->user->name }}
                                            <span class="font-normal text-base-content/60">→</span>
                                            {{ $application->pet->name }}
                                        </p>
                                        <p class="text-xs text-base-content/50 mt-1">
                                            Applied {{ $application->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                    <span class="badge bg-amber-50 text-amber-700 border-amber-200 shrink-0">Pending</span>
                                </div>
                                <p class="text-sm mt-2 text-base-content/70 line-clamp-2">
                                    {{ \Str::limit($application->message, 120) }}
                                </p>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-10">
                        <div class="text-5xl mb-3">📭</div>
                        <p class="text-base-content/60">No pending applications right now.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
