<x-app-layout title="User: {{ $user->name }}">
    <div class="container mx-auto px-4 py-8 max-w-5xl space-y-8">

        {{-- Back link --}}
        <a href="{{ route('admin.users.index') }}" class="btn btn-ghost btn-sm">← Back to Users</a>

        {{-- Profile card --}}
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <div class="flex flex-wrap items-start gap-6">
                    <div class="w-20 h-20 rounded-full bg-primary text-primary-content flex items-center justify-center text-2xl font-bold shrink-0">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-3 mb-1">
                            <h1 class="text-2xl font-bold">{{ $user->name }}</h1>
                            @if($user->is_admin)
                                <span class="badge badge-error">Admin</span>
                            @else
                                <span class="badge badge-ghost">User</span>
                            @endif
                            @if($user->isSuspended())
                                <span class="badge badge-warning">Suspended</span>
                            @endif
                        </div>
                        <p class="text-base-content/60">{{ $user->email }}</p>
                        @if($user->phone)
                            <p class="text-base-content/60 text-sm mt-0.5">{{ $user->phone }}</p>
                        @endif
                        @if($user->bio)
                            <p class="mt-3 text-sm">{{ $user->bio }}</p>
                        @endif
                        <p class="text-xs text-base-content/40 mt-3">Joined {{ $user->created_at->format('F j, Y') }}</p>
                    </div>
                    <div class="flex gap-2 shrink-0">
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline btn-sm">Edit</a>
                    </div>
                </div>

                {{-- Stats --}}
                <div class="stats stats-horizontal shadow mt-6 w-full">
                    <div class="stat">
                        <div class="stat-title">Listings</div>
                        <div class="stat-value text-2xl">{{ $user->pets_count }}</div>
                    </div>
                    <div class="stat">
                        <div class="stat-title">Applications sent</div>
                        <div class="stat-value text-2xl">{{ $user->adoption_applications_count }}</div>
                    </div>
                    <div class="stat">
                        <div class="stat-title">Favorites</div>
                        <div class="stat-value text-2xl">{{ $user->favorites_count }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pet listings --}}
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h2 class="card-title text-base mb-4">Pet Listings</h2>
                @if($pets->isEmpty())
                    <p class="text-base-content/40 text-sm">This user hasn't listed any pets.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Species</th>
                                    <th>Breed</th>
                                    <th>Status</th>
                                    <th>Listed</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pets as $pet)
                                    <tr class="cursor-pointer hover:bg-base-200 transition-colors" onclick="window.location.href='{{ route('pets.show', $pet) }}'">
                                        <td class="font-medium">{{ $pet->name }}</td>
                                        <td>{{ ucfirst($pet->species) }}</td>
                                        <td class="text-base-content/60">{{ $pet->breed ?? '—' }}</td>
                                        <td>
                                            @if($pet->status === 'available')
                                                <span class="badge badge-sm bg-emerald-50 text-emerald-700 border-emerald-200">Available</span>
                                            @elseif($pet->status === 'pending')
                                                <span class="badge badge-sm bg-amber-50 text-amber-700 border-amber-200">Pending</span>
                                            @else
                                                <span class="badge badge-sm bg-slate-100 text-slate-600 border-slate-200">Adopted</span>
                                            @endif
                                        </td>
                                        <td class="text-base-content/60">{{ $pet->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <a href="{{ route('pets.show', $pet) }}" class="btn btn-ghost btn-xs">View</a>
                                            <a href="{{ route('pets.edit', $pet) }}" class="btn btn-ghost btn-xs">Edit</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        {{-- Adoption applications --}}
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h2 class="card-title text-base mb-4">Adoption Applications Sent</h2>
                @if($applications->isEmpty())
                    <p class="text-base-content/40 text-sm">This user hasn't submitted any applications.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Pet</th>
                                    <th>Status</th>
                                    <th>Submitted</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($applications as $application)
                                    <tr class="cursor-pointer hover:bg-base-200 transition-colors" onclick="window.location.href='{{ route('applications.show', $application) }}'">
                                        <td class="font-medium">
                                            @if($application->pet)
                                                {{ $application->pet->name }}
                                                <span class="text-base-content/50 text-xs">({{ ucfirst($application->pet->species) }})</span>
                                            @else
                                                <span class="text-base-content/40">Deleted pet</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($application->status === 'pending')
                                                <span class="badge badge-sm bg-amber-50 text-amber-700 border-amber-200">Pending</span>
                                            @elseif($application->status === 'approved')
                                                <span class="badge badge-sm bg-emerald-50 text-emerald-700 border-emerald-200">Approved</span>
                                            @else
                                                <span class="badge badge-sm bg-rose-50 text-rose-700 border-rose-200">Rejected</span>
                                            @endif
                                        </td>
                                        <td class="text-base-content/60">{{ $application->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <a href="{{ route('applications.show', $application) }}" class="btn btn-ghost btn-xs">View</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

    </div>
</x-app-layout>
