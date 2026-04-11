<x-layouts.main :title="$pet->name">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- Breadcrumb --}}
        <div class="breadcrumbs text-sm mb-8">
            <ul>
                <li><a href="{{ route('pets.index') }}" class="text-primary hover:underline">Pets</a></li>
                <li class="text-base-content/60">{{ $pet->name }}</li>
            </ul>
        </div>

        {{-- Hero Section --}}
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-10">

            {{-- Image (3/5 width on lg) --}}
            <div class="lg:col-span-3">
                <div class="relative rounded-3xl overflow-hidden bg-gradient-to-br from-base-200 to-base-300 shadow-xl aspect-[4/3] flex items-center justify-center">
                    @if($pet->image_url)
                        <img src="{{ $pet->image_src }}"
                             alt="{{ $pet->name }}"
                             class="absolute inset-0 w-full h-full object-contain"
                             loading="lazy">
                    @else
                        <div class="text-8xl">🐾</div>
                    @endif
                    {{-- Status pill overlay --}}
                    <div class="absolute top-4 left-4">
                        @if($pet->status === 'available')
                            <span class="badge badge-lg bg-emerald-500 text-white border-0 font-semibold shadow-lg">● Available</span>
                        @elseif($pet->status === 'pending')
                            <span class="badge badge-lg bg-amber-500 text-white border-0 font-semibold shadow-lg">● Pending</span>
                        @else
                            <span class="badge badge-lg bg-slate-700 text-white border-0 font-semibold shadow-lg">● Adopted</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Details (2/5 width on lg) --}}
            <div class="lg:col-span-2 lg:sticky lg:top-6 lg:self-start">
                <div class="bg-base-100 rounded-3xl shadow-md p-8">
                    <div class="flex items-center gap-2 text-sm text-base-content/60 mb-2">
                        <span class="badge badge-primary badge-sm">{{ ucfirst($pet->species) }}</span>
                        @if($pet->location)
                            <span>· 📍 {{ $pet->location }}</span>
                        @endif
                    </div>

                    <h1 class="text-4xl lg:text-5xl font-bold tracking-tight">{{ $pet->name }}</h1>

                    @php
                        $displayAge = $pet->birth_date ? $pet->birth_date->age : $pet->age;
                    @endphp
                    <p class="text-lg text-base-content/70 mt-2">
                        {{ $pet->breed ?? ucfirst($pet->species) }} · {{ ucfirst($pet->gender) }}
                        @if($displayAge)
                            · {{ $displayAge }} year{{ $displayAge > 1 ? 's' : '' }} old
                        @endif
                    </p>

                    {{-- Quick stats --}}
                    <div class="grid grid-cols-2 gap-3 mt-6">
                        <div class="bg-base-200/60 rounded-xl p-4">
                            <p class="text-xs uppercase tracking-wide text-base-content/50">Size</p>
                            <p class="text-lg font-semibold mt-1">{{ ucfirst(str_replace('_', ' ', $pet->size)) }}</p>
                        </div>
                        <div class="bg-base-200/60 rounded-xl p-4">
                            <p class="text-xs uppercase tracking-wide text-base-content/50">Weight</p>
                            <p class="text-lg font-semibold mt-1">{{ $pet->weight ? $pet->weight . ' kg' : '—' }}</p>
                        </div>
                        <div class="bg-base-200/60 rounded-xl p-4">
                            <p class="text-xs uppercase tracking-wide text-base-content/50">Color</p>
                            <p class="text-lg font-semibold mt-1">{{ $pet->color ?? '—' }}</p>
                        </div>
                        <div class="bg-base-200/60 rounded-xl p-4">
                            <p class="text-xs uppercase tracking-wide text-base-content/50">Born</p>
                            <p class="text-lg font-semibold mt-1">
                                {{ $pet->birth_date ? $pet->birth_date->format('M Y') : '—' }}
                            </p>
                        </div>
                    </div>

                    {{-- Health badges --}}
                    @if($pet->is_vaccinated || $pet->is_neutered)
                        <div class="flex flex-wrap gap-2 mt-5">
                            @if($pet->is_vaccinated)
                                <span class="badge badge-success badge-outline gap-1 py-3">✓ Vaccinated</span>
                            @endif
                            @if($pet->is_neutered)
                                <span class="badge badge-success badge-outline gap-1 py-3">✓ Neutered</span>
                            @endif
                        </div>
                    @endif

                    {{-- Tags --}}
                    @if($pet->tags->count() > 0)
                        <div class="flex flex-wrap gap-2 mt-4">
                            @foreach($pet->tags as $tag)
                                <span class="badge badge-outline">{{ $tag->name }}</span>
                            @endforeach
                        </div>
                    @endif

                    <div class="divider my-6"></div>

                    {{-- Listed by --}}
                    <div class="flex items-center gap-3">
                        <div class="avatar placeholder">
                            <div class="bg-primary/20 text-primary w-10 rounded-full">
                                <span class="text-sm font-semibold">{{ strtoupper(substr($pet->user->name, 0, 2)) }}</span>
                            </div>
                        </div>
                        <div class="text-sm">
                            <p class="font-medium">{{ $pet->user->name }}</p>
                            <p class="text-base-content/60">Listed {{ $pet->created_at->diffForHumans() }}</p>
                        </div>
                    </div>

                    {{-- Action buttons --}}
                    <div class="flex flex-col gap-3 mt-6">
                        @auth
                            @if($pet->user_id !== auth()->id() && $pet->status === 'available')
                                @if($hasApplied)
                                    <button class="btn btn-lg btn-disabled" disabled>✓ Already Applied</button>
                                @else
                                    <a href="{{ route('applications.create', $pet) }}" class="btn btn-lg btn-primary">
                                        Apply to Adopt
                                    </a>
                                @endif
                            @endif

                            @if($pet->user_id !== auth()->id())
                                <a href="{{ route('chat.start', $pet->user) }}"
                                   class="btn btn-lg btn-outline">
                                    💬 Message {{ $pet->user->name }}
                                </a>
                            @endif

                            @if($pet->user_id !== auth()->id())
                                <form method="POST" action="{{ route('favorites.toggle', $pet) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-lg btn-outline w-full {{ $isFavorited ? 'btn-secondary' : '' }}">
                                        {{ $isFavorited ? '♥ Favorited' : '♡ Add to Favorites' }}
                                    </button>
                                </form>
                            @endif

                            @if($pet->user_id === auth()->id())
                                <a href="{{ route('pets.edit', $pet) }}" class="btn btn-lg btn-outline">
                                    Edit Listing
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-lg btn-primary">Log in to Apply</a>
                            <p class="text-xs text-center text-base-content/60">You'll need an account to adopt or save favorites</p>
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        {{-- Description --}}
        @if($pet->description)
            <div class="mt-12">
                <div class="bg-base-100 rounded-3xl shadow-md p-8 lg:p-10">
                    <h2 class="text-2xl font-bold mb-4">About {{ $pet->name }}</h2>
                    <p class="text-lg leading-relaxed text-base-content/80 whitespace-pre-line">{{ $pet->description }}</p>
                </div>
            </div>
        @endif

        {{-- Related Pets --}}
        @if($relatedPets->count() > 0)
            <div class="mt-14">
                <div class="flex items-end justify-between mb-6">
                    <h2 class="text-2xl font-bold">You Might Also Like</h2>
                    <a href="{{ route('pets.index', ['species' => $pet->species]) }}" class="link link-primary text-sm">
                        Browse more {{ $pet->species }}s →
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($relatedPets as $related)
                        <x-pet-card :pet="$related" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-layouts.main>
