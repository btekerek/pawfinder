<x-app-layout title="Manage Users">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-6">User Management</h1>

        <form method="GET" class="mb-6">
            <div class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or email..."
                       class="input input-bordered flex-1 max-w-md">
                <button type="submit" class="btn btn-primary">Search</button>
                @if(request('search'))
                    <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">Clear</a>
                @endif
            </div>
        </form>

        <div class="overflow-x-auto bg-base-100 rounded-lg shadow-sm">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Pets</th>
                        <th>Applications</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr class="cursor-pointer hover:bg-base-200 transition-colors" onclick="window.location.href='{{ route('admin.users.show', $user) }}'">
                            <td class="font-medium">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->is_admin)
                                    <span class="badge badge-error badge-sm">Admin</span>
                                @else
                                    <span class="badge badge-ghost badge-sm">User</span>
                                @endif
                            </td>
                            <td>
                                @if($user->isSuspended())
                                    <span class="badge badge-warning badge-sm">Suspended</span>
                                @else
                                    <span class="badge badge-success badge-sm">Active</span>
                                @endif
                            </td>
                            <td>{{ $user->pets_count }}</td>
                            <td>{{ $user->adoption_applications_count }}</td>
                            <td class="text-base-content/60">{{ $user->created_at->format('M d, Y') }}</td>
                            <td onclick="event.stopPropagation()">
                                <div class="flex gap-1">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-ghost btn-xs">Edit</a>
                                    @if($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                              onsubmit="return confirm('Delete {{ $user->name }}? This will also delete all their pets and applications.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-error btn-outline btn-xs">Delete</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $users->links() }}</div>
    </div>
</x-app-layout>