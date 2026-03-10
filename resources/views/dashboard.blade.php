<x-app-layout title="Dashboard">
    <div class="container mx-auto px-4 py-8">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold">My Dashboard</h1>
                <p class="text-base-content/60">Welcome back, {{ auth()->user()->name }}!</p>
            </div>
            <a href="{{ route('pets.create') }}" class="btn btn-primary">+ List a New Pet</a>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="stat bg-base-100 rounded-lg shadow-sm">
                <div class="stat-title">My Listings</div>
                <div class="stat-value text-primary">{{ $stats['pets'] }}</div>
            </div>
            <div class="stat bg-base-100 rounded-lg shadow-sm">
                <div class="stat-title">My Applications</div>
                <div class="stat-value text-secondary">{{ $stats['applications'] }}</div>
            </div>
            <div class="stat bg-base-100 rounded-lg shadow-sm">
                <div class="stat-title">Favorites</div>
                <div class="stat-value text-accent">{{ $stats['favorites'] }}</div>
            </div>
            <div class="stat bg-base-100 rounded-lg shadow-sm">
                <div class="stat-title">Received Applications</div>
                <div class="stat-value">{{ $stats['received_applications'] }}</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {{-- Recent Pets --}}
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold">My Recent Listings</h2>
                    <a href="{{ route('pets.my') }}" class="btn btn-ghost btn-sm">View all →</a>
                </div>
                @if($recentPets->count() > 0)
                    <div class="space-y-3">
                        @foreach($recentPets as $pet)
                            <div class="flex items-center gap-4 bg-base-100 rounded-lg p-4 shadow-sm">
                                <div class="w-16 h-16 bg-base-200 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                                    @if($pet->image_url)
                                        <img src="{{ asset($pet->image_path) }}" class="w-full h-full object-cover" loading="lazy">
                                    @else
                                        <span class="text-2xl">🐾</span>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <a href="{{ route('pets.show', $pet) }}" class="font-semibold hover:text-primary">{{ $pet->name }}</a>
                                    <p class="text-sm text-base-content/60">{{ $pet->breed ?? ucfirst($pet->species) }}</p>
                                </div>
                                @if($pet->status === 'available')
                                    <span class="badge badge-sm bg-emerald-50 text-emerald-700 border-emerald-200">Available</span>
                                @elseif($pet->status === 'pending')
                                    <span class="badge badge-sm bg-amber-50 text-amber-700 border-amber-200">Pending</span>
                                @else
                                    <span class="badge badge-sm bg-slate-100 text-slate-600 border-slate-200">Adopted</span>
                                @endif
                                <a href="{{ route('pets.edit', $pet) }}" class="btn btn-ghost btn-xs">Edit</a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-base-100 rounded-lg p-8 text-center shadow-sm">
                        <p class="text-base-content/40">You haven't listed any pets yet.</p>
                        <a href="{{ route('pets.create') }}" class="btn btn-primary btn-sm mt-3">List Your First Pet</a>
                    </div>
                @endif
            </div>

            {{-- Pending Applications for your pets --}}
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold">Pending Applications</h2>
                    <a href="{{ route('applications.received') }}" class="btn btn-ghost btn-sm">
                        View all →
                    </a>
                </div>
                @if($pendingApplications->count() > 0)
                    <div class="space-y-3">
                        @foreach($pendingApplications as $application)
                            <a href="{{ route('applications.show', $application) }}"
                               class="block bg-base-100 rounded-lg p-4 shadow-sm hover:shadow-md transition-shadow">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-semibold">
                                            {{ $application->user->name }}
                                            <span class="font-normal text-base-content/60">
                                                wants to adopt
                                            </span>
                                            <span class="font-medium">
                                                {{ $application->pet->name }}
                                            </span>
                                        </p>
                                        <p class="text-xs text-base-content/50 mt-1">
                                            Applied {{ $application->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                    <span class="badge badge-sm bg-amber-50 text-amber-700 border-amber-200">
                                        Pending
                                    </span>
                                </div>
                                <p class="text-sm mt-2 text-base-content/70">
                                    {{ \Str::limit($application->message, 100) }}
                                </p>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="bg-base-100 rounded-lg p-8 text-center shadow-sm">
                        <p class="text-base-content/40">No pending applications.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>