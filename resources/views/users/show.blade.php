<x-layouts.main :title="$user->name . ' Profile'">
    <div class="container mx-auto px-4 py-8">
        <div class="bg-base-100 rounded-2xl shadow-sm p-6 md:p-8 mb-8">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-primary/20 text-primary flex items-center justify-center overflow-hidden">
                    @if($user->avatar_url)
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-lg font-semibold">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                    @endif
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold">{{ $user->name }}</h1>
                    <p class="text-sm text-base-content/60">Member since {{ $user->created_at->format('M Y') }}</p>
                </div>
            </div>

            @if($user->bio)
                <p class="mt-4 text-base-content/80">{{ $user->bio }}</p>
            @endif
        </div>

        <div class="flex items-end justify-between mb-4">
            <h2 class="text-xl md:text-2xl font-semibold">
                {{ $isOwner ? 'Your Listings' : $user->name . '\'s Listings' }}
            </h2>
            <span class="text-sm text-base-content/60">{{ $pets->total() }} pet{{ $pets->total() === 1 ? '' : 's' }}</span>
        </div>

        @if($pets->isEmpty())
            <div class="bg-base-100 rounded-xl shadow-sm p-10 text-center text-base-content/60">
                {{ $isOwner ? 'You have no listings yet.' : 'No available listings yet.' }}
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($pets as $pet)
                    <x-pet-card :pet="$pet" image-frame-class="aspect-[4/3]" />
                @endforeach
            </div>
            <div class="mt-8">
                {{ $pets->links() }}
            </div>
        @endif
    </div>
</x-layouts.main>
