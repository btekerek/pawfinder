<x-layouts.main :title="$pet->name">
    <div class="container mx-auto px-4 py-8">

        {{-- Breadcrumb --}}
        <div class="breadcrumbs text-sm mb-6">
            <ul>
                <li><a href="{{ route('pets.index') }}">Pets</a></li>
                <li>{{ $pet->name }}</li>
            </ul>
        </div>

        {{-- Main Section --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            {{-- Image --}}
            <div class="rounded-2xl overflow-hidden bg-base-200 aspect-square flex items-center justify-center">
                <img src="{{ asset($pet->image_path) }}" alt="{{ $pet->name }}" class="w-full h-full object-cover" loading="lazy">
            </div>

            {{-- Details --}}
            <div>
                <div class="flex flex-wrap gap-2 mb-3">
                    <span class="badge badge-primary">{{ ucfirst($pet->species) }}</span>
                    @if($pet->status === 'available')
                    <span class="badge badge-success">Available</span>
                    @elseif($pet->status === 'pending')
                    <span class="badge bg-amber-50 text-amber-700 border-amber-200">Pending</span>
                    @else
                    <span class="badge badge-neutral">Adopted</span>
                    @endif
                </div>

                <h1 class="text-3xl font-bold">{{ $pet->name }}</h1>
                <p class="text-base-content/60 mt-1">
                    {{ $pet->breed ?? ucfirst($pet->species) }} · {{ ucfirst($pet->gender) }} · {{ $pet->age ? $pet->age . ' year' . ($pet->age > 1 ? 's' : '') . ' old' : 'Age unknown' }}
                </p>

                {{-- Quick stats --}}
                <div class="grid grid-cols-3 gap-3 mt-6">
                    <div class="bg-base-200 rounded-lg p-3 text-center">
                        <p class="text-xs text-base-content/50">Size</p>
                        <p class="font-semibold">{{ ucfirst(str_replace('_', ' ', $pet->size)) }}</p>
                    </div>
                    <div class="bg-base-200 rounded-lg p-3 text-center">
                        <p class="text-xs text-base-content/50">Weight</p>
                        <p class="font-semibold">{{ $pet->weight ? $pet->weight . ' kg' : '—' }}</p>
                    </div>
                    <div class="bg-base-200 rounded-lg p-3 text-center">
                        <p class="text-xs text-base-content/50">Color</p>
                        <p class="font-semibold">{{ $pet->color ?? '—' }}</p>
                    </div>
                </div>

                {{-- Health badges --}}
                <div class="flex flex-wrap gap-2 mt-4">
                    @if($pet->is_vaccinated)
                    <span class="badge badge-success badge-outline gap-1">✓ Vaccinated</span>
                    @endif
                    @if($pet->is_neutered)
                    <span class="badge badge-success badge-outline gap-1">✓ Neutered</span>
                    @endif
                </div>

                {{-- Tags --}}
                @if($pet->tags->count() > 0)
                <div class="flex flex-wrap gap-2 mt-4">
                    @foreach($pet->tags as $tag)
                    <span class="badge badge-outline">{{ $tag->name }}</span>
                    @endforeach
                </div>
                @endif

                {{-- Location --}}
                @if($pet->location)
                <p class="text-sm text-base-content/60 mt-4">📍 {{ $pet->location }}</p>
                @endif

                {{-- Listed by --}}
                <p class="text-sm text-base-content/60 mt-2">
                    Listed by <span class="font-medium">{{ $pet->user->name }}</span>
                    · {{ $pet->created_at->diffForHumans() }}
                </p>

                {{-- Action buttons --}}
                <div class="flex flex-wrap gap-3 mt-6">
                    @auth
                    @if($pet->user_id !== auth()->id() && $pet->status === 'available')
                    @if($hasApplied)
                    <button class="btn btn-disabled" disabled>Already Applied</button>
                    @else
                    <a href="{{ route('applications.create', $pet) }}" class="btn btn-primary">Apply to Adopt</a>
                    @endif
                    @endif

                    @if($pet->user_id !== auth()->id())
                    <form method="POST" action="{{ route('favorites.toggle', $pet) }}">
                        @csrf
                        <button type="submit" class="btn btn-outline {{ $isFavorited ? 'btn-secondary' : '' }}">
                            {{ $isFavorited ? '♥ Favorited' : '♡ Favorite' }}
                        </button>
                    </form>
                    @endif

                    @if($pet->user_id === auth()->id())
                    <a href="{{ route('pets.edit', $pet) }}" class="btn btn-outline">Edit</a>
                    @endif
                    @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Log in to Apply</a>
                    @endauth
                </div>
            </div>
        </div>

        {{-- Description --}}
        @if($pet->description)
        <div class="mt-10">
            <h2 class="text-xl font-bold mb-3">About {{ $pet->name }}</h2>
            <div class="bg-base-100 rounded-lg p-6 prose max-w-none">
                <p>{{ $pet->description }}</p>
            </div>
        </div>
        @endif

        {{-- Related Pets --}}
        @if($relatedPets->count() > 0)
        <div class="mt-12">
            <h2 class="text-xl font-bold mb-4">You Might Also Like</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($relatedPets as $related)
                <x-pet-card :pet="$related" />
                @endforeach
            </div>
        </div>
        @endif
    </div>
</x-layouts.main>