@props(['pet', 'eager' => false, 'imageFrameClass' => 'aspect-[3/5]'])

@php
    $cardImageSources = [];
    if ($pet->relationLoaded('images') && $pet->images->isNotEmpty()) {
        foreach ($pet->images as $image) {
            $cardImageSources[] = str_starts_with($image->path, 'pets/')
                ? asset('storage/' . $image->path)
                : asset('images/' . ltrim($image->path, '/'));
        }
    } elseif ($pet->image_src) {
        $cardImageSources[] = $pet->image_src;
    }
@endphp

<div class="group card bg-base-100 shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 overflow-hidden relative">
    <a href="{{ route('pets.show', $pet) }}" class="absolute inset-0 z-10" aria-label="View {{ $pet->name }} details"></a>
    <figure class="{{ $imageFrameClass }} bg-gradient-to-br from-base-200 to-base-300 overflow-hidden relative flex items-center justify-center">
        @if(count($cardImageSources))
            <img
                src="{{ $cardImageSources[0] }}"
                data-images='@json($cardImageSources)'
                data-index="0"
                alt="{{ $pet->name }}"
                class="pet-card-main-image w-full h-full object-contain group-hover:scale-105 transition-transform duration-500"
                loading="{{ $eager ? 'eager' : 'lazy' }}"
                fetchpriority="{{ $eager ? 'high' : 'auto' }}"
                decoding="async"
            >

            @if(count($cardImageSources) > 1)
                <button type="button"
                        class="absolute left-2 top-1/2 -translate-y-1/2 z-20 btn btn-circle btn-xs btn-neutral/80"
                        onclick="event.preventDefault(); event.stopPropagation(); window.pawfinderCycleCardImage(this, -1);"
                        aria-label="Previous photo">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                </button>
                <button type="button"
                        class="absolute right-2 top-1/2 -translate-y-1/2 z-20 btn btn-circle btn-xs btn-neutral/80"
                        onclick="event.preventDefault(); event.stopPropagation(); window.pawfinderCycleCardImage(this, 1);"
                        aria-label="Next photo">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                </button>
            @endif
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
</div>

@once
    <script>
    (function () {
        if (window.pawfinderCycleCardImage) return;
        window.pawfinderCycleCardImage = function (btn, direction) {
            var figure = btn.closest('figure');
            if (!figure) return;
            var img = figure.querySelector('.pet-card-main-image');
            if (!img) return;

            var sources = [];
            try {
                sources = JSON.parse(img.dataset.images || '[]');
            } catch (e) {
                sources = [];
            }
            if (!sources.length) return;

            var index = parseInt(img.dataset.index || '0', 10);
            if (Number.isNaN(index)) index = 0;
            index = (index + direction + sources.length) % sources.length;

            img.src = sources[index];
            img.dataset.index = String(index);
        };
    })();
    </script>
@endonce
