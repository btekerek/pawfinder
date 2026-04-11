<x-layouts.main :title="$pet->name">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-6">

        {{-- Breadcrumb --}}
        <div class="breadcrumbs text-sm mb-4">
            <ul>
                <li><a href="{{ route('pets.index') }}" class="text-primary hover:underline">Pets</a></li>
                <li class="text-base-content/60">{{ $pet->name }}</li>
            </ul>
        </div>

        {{-- Hero Section --}}
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 items-start">

            {{-- Image (3/5 width on lg) --}}
            <div class="lg:col-span-3">
                <div id="main-image-stage" class="relative rounded-3xl overflow-hidden bg-gradient-to-br from-base-200 to-base-300 shadow-xl aspect-[4/3] flex items-center justify-center">
                    @if($pet->image_src)
                        <img src="{{ $pet->image_src }}"
                             alt="{{ $pet->name }}"
                             id="main-pet-image"
                             class="absolute inset-0 w-full h-full object-contain"
                             loading="eager"
                             fetchpriority="high"
                             decoding="async">
                    @else
                        <div class="text-8xl">🐾</div>
                    @endif

                    @if($pet->images->count() > 1)
                        <button type="button"
                                id="main-image-prev"
                                class="absolute left-3 top-1/2 -translate-y-1/2 z-20 btn btn-circle btn-sm btn-neutral/80"
                                aria-label="Previous photo">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                        </button>
                        <button type="button"
                                id="main-image-next"
                                class="absolute right-3 top-1/2 -translate-y-1/2 z-20 btn btn-circle btn-sm btn-neutral/80"
                                aria-label="Next photo">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                        </button>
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

                @if($pet->images->count() > 1)
                    <div class="mt-3 flex items-center gap-2 flex-shrink-0">
                        <div id="thumb-strip" class="flex-1 overflow-x-auto whitespace-nowrap rounded-xl">
                            <div class="inline-flex gap-3 min-w-max pr-1">
                                @foreach($pet->images as $index => $image)
                                    @php
                                        $imageSrc = str_starts_with($image->path, 'pets/')
                                            ? asset('storage/' . $image->path)
                                            : asset('images/' . ltrim($image->path, '/'));
                                    @endphp
                                    <button type="button"
                                            class="thumb-btn size-20 sm:size-24 rounded-xl overflow-hidden border transition-colors {{ $index === 0 ? 'border-primary' : 'border-base-300 hover:border-primary' }}"
                                            data-src="{{ $imageSrc }}"
                                            aria-label="Show photo {{ $index + 1 }}">
                                        <img src="{{ $imageSrc }}"
                                             alt="{{ $pet->name }} thumbnail {{ $index + 1 }}"
                                             class="w-full h-full object-cover"
                                             loading="lazy"
                                             decoding="async">
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Description under image --}}
                @if($pet->description)
                    <div class="mt-4 bg-base-100 rounded-2xl shadow-sm p-5">
                        <h2 class="text-xl font-bold mb-3">About {{ $pet->name }}</h2>
                        <p class="text-base leading-relaxed text-base-content/80 whitespace-pre-line">{{ $pet->description }}</p>
                    </div>
                @endif
            </div>

            {{-- Details (2/5 width on lg) --}}
            <div class="lg:col-span-2">
                <div class="bg-base-100 rounded-3xl shadow-md p-6">
                    <div class="flex items-center gap-2 text-sm text-base-content/60 mb-2">
                        <span class="badge badge-primary badge-sm">{{ ucfirst($pet->species) }}</span>
                        @if($pet->location)
                            <span>· 📍 {{ $pet->location }}</span>
                        @endif
                    </div>

                    <div class="flex items-start justify-between gap-3">
                        <h1 class="text-3xl lg:text-4xl font-bold tracking-tight">{{ $pet->name }}</h1>
                        @auth
                            @if($pet->user_id === auth()->id())
                                <a href="{{ route('pets.edit', $pet) }}" class="btn btn-sm btn-outline shrink-0">
                                    Edit Listing
                                </a>
                            @endif
                        @endauth
                    </div>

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
                    <div class="grid grid-cols-2 gap-2 mt-5">
                        <div class="bg-base-200/60 rounded-xl p-3">
                            <p class="text-xs uppercase tracking-wide text-base-content/50">Size</p>
                            <p class="text-lg font-semibold mt-1">{{ ucfirst(str_replace('_', ' ', $pet->size)) }}</p>
                        </div>
                        <div class="bg-base-200/60 rounded-xl p-3">
                            <p class="text-xs uppercase tracking-wide text-base-content/50">Weight</p>
                            <p class="text-lg font-semibold mt-1">{{ $pet->weight ? $pet->weight . ' kg' : '—' }}</p>
                        </div>
                        <div class="bg-base-200/60 rounded-xl p-3">
                            <p class="text-xs uppercase tracking-wide text-base-content/50">Color</p>
                            <p class="text-lg font-semibold mt-1">{{ $pet->color ?? '—' }}</p>
                        </div>
                        <div class="bg-base-200/60 rounded-xl p-3">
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
                    <a href="{{ route('users.show', $pet->user) }}" class="flex items-center gap-3 rounded-lg p-1 -m-1 hover:bg-base-200/60 transition-colors">
                        <div class="avatar placeholder">
                            <div class="bg-primary/20 text-primary w-10 rounded-full">
                                <span class="text-sm font-semibold">{{ strtoupper(substr($pet->user->name, 0, 2)) }}</span>
                            </div>
                        </div>
                        <div class="text-sm">
                            <p class="font-medium">{{ $pet->user->name }}</p>
                            <p class="text-base-content/60">Listed {{ $pet->created_at->diffForHumans() }}</p>
                        </div>
                    </a>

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

                            {{-- Owner edit action is shown near the title for quick access. --}}
                        @else
                            <a href="{{ route('login') }}" class="btn btn-lg btn-primary">Log in to Apply</a>
                            <p class="text-xs text-center text-base-content/60">You'll need an account to adopt or save favorites</p>
                        @endauth
                    </div>
                </div>
            </div>
        </div>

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

    <script>
    (function () {
        var mainImage = document.getElementById('main-pet-image');
        var mainStage = document.getElementById('main-image-stage');
        var strip = document.getElementById('thumb-strip');
        var mainPrev = document.getElementById('main-image-prev');
        var mainNext = document.getElementById('main-image-next');
        if (!mainImage || !strip || !mainStage) return;

        var thumbs = Array.from(document.querySelectorAll('.thumb-btn'));
        if (!thumbs.length) return;

        var currentIndex = 0;

        function setActive(index) {
            currentIndex = (index + thumbs.length) % thumbs.length;
            var activeBtn = thumbs[currentIndex];
            if (!activeBtn) return;

            mainImage.src = activeBtn.dataset.src;
            thumbs.forEach(function (x) {
                x.classList.remove('border-primary');
                if (!x.classList.contains('hover:border-primary')) {
                    x.classList.add('hover:border-primary');
                }
            });
            activeBtn.classList.add('border-primary');
            activeBtn.classList.remove('hover:border-primary');
            activeBtn.scrollIntoView({ inline: 'center', block: 'nearest', behavior: 'smooth' });
        }

        thumbs.forEach(function (btn, index) {
            btn.addEventListener('click', function () {
                setActive(index);
            });
        });

        if (mainPrev) {
            mainPrev.addEventListener('click', function () {
                setActive(currentIndex - 1);
            });
        }

        if (mainNext) {
            mainNext.addEventListener('click', function () {
                setActive(currentIndex + 1);
            });
        }

        // Touchpad two-finger gestures (wheel) and swipe/drag on main image.
        var wheelLock = false;
        mainStage.addEventListener('wheel', function (e) {
            if (e.target && e.target.closest('button')) return;
            var dx = e.deltaX;
            var dy = e.deltaY;
            var horizontal = Math.abs(dx) > Math.abs(dy) ? dx : (Math.abs(dy) > 18 ? dy : 0);
            if (Math.abs(horizontal) < 24 || wheelLock) return;

            e.preventDefault();
            wheelLock = true;
            setActive(currentIndex + (horizontal > 0 ? 1 : -1));
            setTimeout(function () { wheelLock = false; }, 220);
        }, { passive: false });

        var startX = null;
        var startY = null;
        var pointerActive = false;
        var pointerFromControl = false;

        mainStage.addEventListener('pointerdown', function (e) {
            pointerFromControl = !!(e.target && e.target.closest('button'));
            if (pointerFromControl) {
                pointerActive = false;
                startX = null;
                startY = null;
                return;
            }
            pointerActive = true;
            startX = e.clientX;
            startY = e.clientY;
        });

        mainStage.addEventListener('pointerup', function (e) {
            if (pointerFromControl) {
                pointerFromControl = false;
                return;
            }
            if (!pointerActive || startX === null || startY === null) return;
            var dx = e.clientX - startX;
            var dy = e.clientY - startY;
            pointerActive = false;
            startX = null;
            startY = null;

            if (Math.abs(dx) > 48 && Math.abs(dx) > Math.abs(dy) * 1.2) {
                setActive(currentIndex + (dx < 0 ? 1 : -1));
            }
        });

        mainStage.addEventListener('pointercancel', function () {
            pointerActive = false;
            pointerFromControl = false;
            startX = null;
            startY = null;
        });
    })();
    </script>
</x-layouts.main>
