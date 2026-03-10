<x-layouts.main title="Browse Pets">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold">All Pets</h1>
        <p class="text-base-content/60 mt-1">Find your perfect companion</p>

        {{-- Filters --}}
        <form method="GET" action="{{ route('pets.index') }}" class="mt-6">
            <div class="flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-[200px]">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Search by name or breed..."
                           class="input input-bordered w-full" />
                </div>
                <select name="species" class="select select-bordered">
                    <option value="">All Species</option>
                    @foreach(['dog', 'cat', 'rabbit', 'bird', 'reptile', 'other'] as $species)
                        <option value="{{ $species }}" {{ request('species') === $species ? 'selected' : '' }}>
                            {{ ucfirst($species) }}
                        </option>
                    @endforeach
                </select>
                <select name="size" class="select select-bordered">
                    <option value="">All Sizes</option>
                    @foreach(['small', 'medium', 'large', 'extra_large'] as $size)
                        <option value="{{ $size }}" {{ request('size') === $size ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $size)) }}
                        </option>
                    @endforeach
                </select>
                <select name="gender" class="select select-bordered">
                    <option value="">Any Gender</option>
                    <option value="male" {{ request('gender') === 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ request('gender') === 'female' ? 'selected' : '' }}>Female</option>
                </select>
                <button type="submit" class="btn btn-primary">Search</button>
                @if(request()->hasAny(['search', 'species', 'size', 'gender']))
                    <a href="{{ route('pets.index') }}" class="btn btn-ghost">Clear</a>
                @endif
            </div>
        </form>

        {{-- Results --}}
        <div class="mt-8">
            @if($pets->count() > 0)
                <p class="text-sm text-base-content/60 mb-4">{{ $pets->total() }} pet(s) found</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($pets as $pet)
                        <x-pet-card :pet="$pet" />
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $pets->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <p class="text-lg text-base-content/40">No pets found matching your criteria.</p>
                    <a href="{{ route('pets.index') }}" class="btn btn-ghost mt-4">Clear filters</a>
                </div>
            @endif
        </div>
    </div>
</x-layouts.main>