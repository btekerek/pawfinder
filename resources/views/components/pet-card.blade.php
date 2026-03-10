@props(['pet'])

<a href="{{ route('pets.show', $pet) }}" class="card bg-base-100 shadow-sm hover:shadow-md transition-shadow">
    <figure class="h-64 bg-base-200 overflow-hidden">
        <img
            src="{{ asset($pet->image_path) }}"
            alt="{{ $pet->name }}"
            class="w-full h-full object-cover"
            loading="lazy"
        >
    </figure>
    <div class="card-body p-4">
        <div class="flex items-center justify-between">
            <h3 class="card-title text-base">{{ $pet->name }}</h3>
            @if($pet->status === 'available')
                <span class="badge badge-sm bg-emerald-50 text-emerald-700 border-emerald-200">Available</span>
            @elseif($pet->status === 'pending')
                <span class="badge badge-sm bg-amber-50 text-amber-700 border-amber-200">Pending</span>
            @else
                <span class="badge badge-sm bg-slate-100 text-slate-600 border-slate-200">Adopted</span>
            @endif
        </div>
        <p class="text-sm text-base-content/60">
            {{ $pet->breed ?? ucfirst($pet->species) }} · {{ $pet->age ? $pet->age . ' yr' . ($pet->age > 1 ? 's' : '') : 'Unknown age' }} · {{ ucfirst($pet->gender) }}
        </p>
        <div class="flex flex-wrap gap-1 mt-1">
            <span class="badge badge-outline badge-sm">{{ ucfirst($pet->species) }}</span>
            <span class="badge badge-outline badge-sm">{{ ucfirst(str_replace('_', ' ', $pet->size)) }}</span>
            @if($pet->is_vaccinated)
                <span class="badge badge-outline badge-sm badge-success">Vaccinated</span>
            @endif
        </div>
    </div>
</a>