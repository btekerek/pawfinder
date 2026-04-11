<x-app-layout title="Admin Dashboard">
    <div class="container mx-auto px-4 py-8">
        <div class="flex items-center gap-3 mb-8">
            <h1 class="text-2xl font-bold">Admin Dashboard</h1>
            <span class="badge badge-error">Superuser</span>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="stat bg-base-100 rounded-lg shadow-sm">
                <div class="stat-title">Total Users</div>
                <div class="stat-value text-primary">{{ $stats['users'] }}</div>
            </div>
            <div class="stat bg-base-100 rounded-lg shadow-sm">
                <div class="stat-title">Total Pets</div>
                <div class="stat-value text-secondary">{{ $stats['pets'] }}</div>
            </div>
            <div class="stat bg-base-100 rounded-lg shadow-sm">
                <div class="stat-title">Applications</div>
                <div class="stat-value text-accent">{{ $stats['applications'] }}</div>
            </div>
            <div class="stat bg-base-100 rounded-lg shadow-sm">
                <div class="stat-title">Pending</div>
                <div class="stat-value text-warning">{{ $stats['pending'] }}</div>
            </div>
            <div class="stat bg-base-100 rounded-lg shadow-sm">
                <a href="{{ route('chat.index') }}" class="block">
                    <div class="stat-title">Unread Messages</div>
                    <div class="stat-value text-error">{{ $stats['unread_messages'] }}</div>
                </a>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="bg-warning/10 border border-warning/30 rounded-lg p-4 mb-8">
            <h2 class="font-semibold mb-2">Quick Actions</h2>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm">Manage Users</a>
                <a href="{{ route('admin.pets.index') }}" class="btn btn-sm btn-primary">Manage Pets</a>
                <a href="{{ route('admin.tags.index') }}" class="btn btn-sm btn-secondary">Manage Tags</a>
                <a href="{{ route('admin.applications.index') }}" class="btn btn-sm btn-accent">Applications</a>
                @php
                    $__chatUnread = \App\Models\Message::where('sender_id','!=',auth()->id())
                        ->whereNull('read_at')
                        ->whereHas('conversation', fn($q) => $q->where('user1_id',auth()->id())->orWhere('user2_id',auth()->id()))
                        ->count();
                @endphp
                <a href="{{ route('chat.index') }}" class="btn btn-sm btn-error">
                    Messages
                    @if($__chatUnread) <span class="badge badge-xs ml-1">{{ $__chatUnread }}</span> @endif
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {{-- Recent Users --}}
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold">Recent Users</h2>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-ghost btn-sm">View all →</a>
                </div>
                <div class="overflow-x-auto bg-base-100 rounded-lg shadow-sm">
                    <table class="table table-sm">
                        <thead><tr><th>Name</th><th>Email</th><th>Role</th></tr></thead>
                        <tbody>
                            @foreach($recentUsers as $user)
                                <tr class="cursor-pointer hover:bg-base-200 transition-colors" onclick="window.location.href='{{ route('admin.users.show', $user) }}'">
                                    <td class="font-medium">{{ $user->name }}</td>
                                    <td class="text-base-content/60">{{ $user->email }}</td>
                                    <td>
                                        @if($user->is_admin)
                                            <span class="badge badge-error badge-sm">Admin</span>
                                        @else
                                            <span class="badge badge-ghost badge-sm">User</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Recent Pets --}}
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold">Recent Pet Listings</h2>
                    <a href="{{ route('admin.pets.index') }}" class="btn btn-ghost btn-sm">View all →</a>
                </div>
                <div class="overflow-x-auto bg-base-100 rounded-lg shadow-sm">
                    <table class="table table-sm">
                        <thead><tr><th>Name</th><th>Species</th><th>Owner</th><th>Status</th></tr></thead>
                        <tbody>
                            @foreach($recentPets as $pet)
                                <tr class="cursor-pointer hover:bg-base-200 transition-colors" onclick="window.location.href='{{ route('pets.show', $pet) }}'">
                                    <td class="font-medium">{{ $pet->name }}</td>
                                    <td>{{ ucfirst($pet->species) }}</td>
                                    <td class="text-base-content/60">{{ $pet->user->name }}</td>
                                    <td>
                                        @if($pet->status === 'available')
                                            <span class="badge badge-sm bg-emerald-50 text-emerald-700 border-emerald-200">Available</span>
                                        @elseif($pet->status === 'pending')
                                            <span class="badge badge-sm bg-amber-50 text-amber-700 border-amber-200">Pending</span>
                                        @else
                                            <span class="badge badge-sm bg-slate-100 text-slate-600 border-slate-200">Adopted</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>