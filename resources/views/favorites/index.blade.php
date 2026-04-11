<x-app-layout title="My Favorites">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-2">My Favorite Pets</h1>
        <p class="text-base-content/60 mb-6">Pets you've saved for later</p>

        @if($pets->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($pets as $pet)
                    <x-pet-card :pet="$pet" :eager="$loop->first" image-frame-class="aspect-[4/3]" />
                @endforeach
            </div>
            <div class="mt-8">{{ $pets->links() }}</div>
        @else
            <div class="text-center py-16">
                <p class="text-lg text-base-content/40">No favorites yet.</p>
                <a href="{{ route('pets.index') }}" class="btn btn-primary mt-4">Browse Pets</a>
            </div>
        @endif
    </div>
</x-app-layout>