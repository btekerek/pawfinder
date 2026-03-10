<x-app-layout title="Manage Tags">
    <div class="container mx-auto px-4 py-8 max-w-2xl">
        <h1 class="text-2xl font-bold mb-6">Tag Management</h1>

        {{-- Add new tag --}}
        <div class="card bg-base-100 shadow-sm mb-6">
            <div class="card-body">
                <h2 class="card-title text-base">Add New Tag</h2>
                <form method="POST" action="{{ route('admin.tags.store') }}" class="flex gap-2">
                    @csrf
                    <input type="text" name="name" placeholder="Tag name" class="input input-bordered flex-1" required>
                    <button type="submit" class="btn btn-primary">Add</button>
                </form>
                @error('name')
                    <p class="text-error text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Tags list --}}
        <div class="overflow-x-auto bg-base-100 rounded-lg shadow-sm">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Pets Using</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tags as $tag)
                        <tr>
                            <td>
                                <form method="POST" action="{{ route('admin.tags.update', $tag) }}" class="flex gap-2 items-center">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="name" value="{{ $tag->name }}" class="input input-bordered input-sm w-40">
                                    <button type="submit" class="btn btn-ghost btn-xs">Save</button>
                                </form>
                            </td>
                            <td>
                                <span class="badge badge-ghost">{{ $tag->pets_count }}</span>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.tags.destroy', $tag) }}"
                                      onsubmit="return confirm('Delete tag &quot;{{ $tag->name }}&quot;? It will be removed from all pets.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-error btn-outline btn-xs">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>