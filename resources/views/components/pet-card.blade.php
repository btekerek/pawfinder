@props(['pet', 'eager' => false])

<a href="{{ route('pets.show', $pet) }}"
   class="group card bg-base-100 shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 overflow-hidden">
    <figure class="aspect-[3/5] bg-gradient-to-br from-base-200 to-base-300 overflow-hidden relative flex items-center justify-center">
        @if($pet->image_url)
            <img
                src="{{ $pet->image_src }}"
                alt="{{ $pet->name }}"
                class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500"
                loading="{{ $eager ? 'eager' : 'lazy' }}"
                fetchpriority="{{ $eager ? 'high' : 'auto' }}"
                decoding="async"
            >
        @else
            <div class="text-6xl">🐾</div>
        @endif
        {{-- Status pill --}}
        <div class="absolute top-3 left-3">
            @if($pet->status === 'available')
                <span class="badge bg-emerald-500 text-white border-0 font-medium shadow">● Available</span>
            @elseif($pet->status === 'pending')
                <span class="badge bg-amber-500 text-white border-0 font-medium shadow">● Pending</span>
            @else
                <span class="badge bg-slate-700 text-white border-0 font-medium shadow">● Adopted</span>
            @endif
        </div>
    </figure>

    <div class="card-body p-6">
        <div class="flex items-start justify-between gap-2">
            <h2 class="text-2xl font-bold truncate">{{ $pet->name }}</h2>
            <span class="badge badge-primary badge-outline shrink-0 text-sm">{{ ucfirst($pet->species) }}</span>
        </div>

        <p class="text-base text-base-content/70 mt-2">
            {{ $pet->breed ?? ucfirst($pet->species) }}
            @if($pet->age) · {{ $pet->age }} yr{{ $pet->age > 1 ? 's' : '' }} @endif
            · {{ ucfirst($pet->gender) }}
        </p>

        <div class="flex flex-wrap gap-2 mt-3">
            <span class="badge badge-ghost">{{ ucfirst(str_replace('_', ' ', $pet->size)) }}</span>
            @if($pet->is_vaccinated)
                <span class="badge bg-emerald-50 text-emerald-700 border-emerald-200">✓ Vaccinated</span>
            @endif
            @if($pet->is_neutered)
                <span class="badge bg-emerald-50 text-emerald-700 border-emerald-200">✓ Neutered</span>
            @endif
        </div>

        @if($pet->location)
            <p class="text-sm text-base-content/60 mt-3 flex items-center gap-1">
                📍 {{ $pet->location }}
            </p>
        @endif
    </div>
</a>
