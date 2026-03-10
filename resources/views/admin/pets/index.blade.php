<x-app-layout title="Manage Pets">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-6">Pet Management</h1>

        <form method="GET" class="mb-6">
            <div class="flex flex-wrap gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or breed..."
                       class="input input-bordered flex-1 max-w-md">
                <select name="status" class="select select-bordered">
                    <option value="">All Status</option>
                    @foreach(['available', 'pending', 'adopted'] as $s)
                        <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary">Filter</button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.pets.index') }}" class="btn btn-ghost">Clear</a>
                @endif
            </div>
        </form>

        <div class="overflow-x-auto bg-base-100 rounded-lg shadow-sm">
            <table class="table">
                <thead>
                    <tr>
                        <th>Pet</th>
                        <th>Species</th>
                        <th>Owner</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pets as $pet)
                        <tr>
                            <td>
                                <a href="{{ route('pets.show', $pet) }}" class="font-medium hover:text-primary">{{ $pet->name }}</a>
                                <p class="text-xs text-base-content/60">{{ $pet->breed }}</p>
                            </td>
                            <td>{{ ucfirst($pet->species) }}</td>
                            <td>{{ $pet->user->name }}</td>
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
                                <div class="flex gap-1">
                                    <a href="{{ route('pets.edit', $pet) }}" class="btn btn-ghost btn-xs">Edit</a>
                                    <form method="POST" action="{{ route('admin.pets.destroy', $pet) }}"
                                          onsubmit="return confirm('Delete {{ $pet->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-error btn-outline btn-xs">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $pets->links() }}</div>
    </div>
</x-app-layout>