<x-layouts.main title="Browse Pets">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- Page header --}}
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-4xl font-bold tracking-tight">Browse Pets</h1>
                <p class="text-base-content/60 mt-2 text-lg">Find the perfect companion for your home</p>
            </div>
            @auth
                <a href="{{ route('pets.create') }}" class="btn btn-primary self-start sm:self-end">+ List a Pet</a>
            @endauth
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('pets.index') }}"
              class="bg-base-100 rounded-2xl shadow-md p-5 lg:p-6">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <div class="md:col-span-4">
                    <label class="text-xs uppercase tracking-wide text-base-content/50 font-medium">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Name or breed..."
                           class="input input-bordered w-full mt-1" />
                </div>
                <div class="md:col-span-3">
                    <label class="text-xs uppercase tracking-wide text-base-content/50 font-medium">Species</label>
                    <select name="species" class="select select-bordered w-full mt-1">
                        <option value="">All species</option>
                        @foreach(['dog', 'cat', 'rabbit', 'bird', 'reptile', 'other'] as $species)
                            <option value="{{ $species }}" {{ request('species') === $species ? 'selected' : '' }}>
                                {{ ucfirst($species) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="text-xs uppercase tracking-wide text-base-content/50 font-medium">Size</label>
                    <select name="size" class="select select-bordered w-full mt-1">
                        <option value="">Any</option>
                        @foreach(['small', 'medium', 'large', 'extra_large'] as $size)
                            <option value="{{ $size }}" {{ request('size') === $size ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $size)) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="text-xs uppercase tracking-wide text-base-content/50 font-medium">Gender</label>
                    <select name="gender" class="select select-bordered w-full mt-1">
                        <option value="">Any</option>
                        <option value="male" {{ request('gender') === 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ request('gender') === 'female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>
                <div class="md:col-span-1 flex items-end">
                    <button type="submit" class="btn btn-primary w-full">Search</button>
                </div>
            </div>
            @if(request()->hasAny(['search', 'species', 'size', 'gender']))
                <div class="mt-4">
                    <a href="{{ route('pets.index') }}" class="link link-hover text-sm text-base-content/60">
                        × Clear filters
                    </a>
                </div>
            @endif
        </form>

        {{-- Results --}}
        <div class="mt-8">
            @if($pets->count() > 0)
                <p class="text-sm text-base-content/60 mb-5">
                    Showing <span class="font-semibold text-base-content">{{ $pets->total() }}</span>
                    pet{{ $pets->total() !== 1 ? 's' : '' }}
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($pets as $pet)
                        <x-pet-card :pet="$pet" />
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $pets->links() }}
                </div>
            @else
                <div class="text-center py-20 bg-base-100 rounded-2xl shadow-md">
                    <div class="text-6xl mb-4">🐾</div>
                    <p class="text-xl font-semibold">No pets found</p>
                    <p class="text-base-content/60 mt-2">Try adjusting your filters or check back later.</p>
                    <a href="{{ route('pets.index') }}" class="btn btn-primary mt-6">Clear filters</a>
                </div>
            @endif
        </div>
    </div>
</x-layouts.main>
