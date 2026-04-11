<x-app-layout title="My Pets">
    <div class="container mx-auto px-4 py-8">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <h1 class="text-2xl font-bold">My Pet Listings</h1>
            <a href="{{ route('pets.create') }}" class="btn btn-primary btn-sm">+ List a New Pet</a>
        </div>

        {{-- Status filter --}}
        <div class="flex gap-2 mb-6">
            <a href="{{ route('pets.my') }}"
               class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-ghost' }}">All</a>
            <a href="{{ route('pets.my', ['status' => 'available']) }}"
               class="btn btn-sm {{ request('status') === 'available' ? 'btn-primary' : 'btn-ghost' }}">Available</a>
            <a href="{{ route('pets.my', ['status' => 'pending']) }}"
               class="btn btn-sm {{ request('status') === 'pending' ? 'btn-primary' : 'btn-ghost' }}">Pending</a>
            <a href="{{ route('pets.my', ['status' => 'adopted']) }}"
               class="btn btn-sm {{ request('status') === 'adopted' ? 'btn-primary' : 'btn-ghost' }}">Adopted</a>
        </div>

        @if($pets->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($pets as $pet)
                    <div class="card bg-base-100 shadow-sm hover:shadow-md transition relative overflow-hidden">
                        <a href="{{ route('pets.show', $pet) }}"
                           class="absolute inset-0 z-10"
                           aria-label="View {{ $pet->name }} details"></a>
                        <figure class="h-64 bg-base-200">
                            <img
                                src="{{ $pet->image_thumb_src }}"
                                alt="{{ $pet->name }}"
                                class="w-full h-full object-cover"
                                loading="lazy"
                            >
                        </figure>
                        <div class="card-body p-4 relative z-20">
                            <div class="flex items-center justify-between">
                                <span class="card-title text-base group-hover:text-primary">{{ $pet->name }}</span>
                                @if($pet->status === 'available')
                                    <span class="badge badge-sm bg-emerald-50 text-emerald-700 border-emerald-200">Available</span>
                                @elseif($pet->status === 'pending')
                                    <span class="badge badge-sm bg-amber-50 text-amber-700 border-amber-200">Pending</span>
                                @else
                                    <span class="badge badge-sm bg-slate-100 text-slate-600 border-slate-200">Adopted</span>
                                @endif
                            </div>
                            <p class="text-sm text-base-content/60">{{ $pet->breed ?? ucfirst($pet->species) }}</p>
                            <div class="card-actions justify-end mt-3 relative z-30">
                                <a href="{{ route('pets.edit', $pet) }}" class="btn btn-outline btn-sm">Edit</a>
                                <form method="POST" action="{{ route('pets.destroy', $pet) }}"
                                      onsubmit="return confirm('Are you sure you want to delete {{ $pet->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-error btn-outline btn-sm">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-8">{{ $pets->links() }}</div>
        @else
            <div class="text-center py-16">
                <p class="text-lg text-base-content/40">
                    {{ request('status') === 'adopted' ? "None of your listings have been adopted yet." : "You haven't listed any pets yet." }}
                </p>
                <a href="{{ route('pets.create') }}" class="btn btn-primary mt-4">List a Pet</a>
            </div>
        @endif
    </div>
</x-app-layout>