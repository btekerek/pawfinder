<x-layouts.main title="Home">

    {{-- Hero --}}
    <div class="relative bg-gradient-to-br from-primary via-primary to-secondary text-primary-content overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 25% 25%, white 1px, transparent 1px); background-size: 32px 32px;"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
            <div class="max-w-4xl">
                <span class="inline-block px-4 py-2 rounded-full bg-white/20 backdrop-blur text-base font-semibold mb-8">
                    🐾 {{ \App\Models\Pet::where('status', 'available')->count() }} pets waiting for a home
                </span>
                <h1 class="text-6xl sm:text-7xl lg:text-8xl font-bold leading-[1.05] tracking-tight">
                    Find Your Perfect <br>
                    <span class="text-secondary-content/90">Companion</span>
                </h1>
                <p class="mt-8 text-2xl sm:text-3xl text-primary-content/85 max-w-2xl leading-relaxed font-medium">
                    Browse adoptable pets from shelters, rescues, and loving owners.
                    Give an animal a second chance at a happy life.
                </p>
                <div class="flex flex-wrap gap-4 mt-12">
                    <a href="{{ route('pets.index') }}" class="btn btn-xl btn-secondary shadow-lg text-lg">
                        Browse Pets →
                    </a>
                    @auth
                        <a href="{{ route('pets.create') }}" class="btn btn-xl btn-ghost border-2 border-primary-content/30 hover:bg-white/10 text-lg">
                            List a Pet
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-xl btn-ghost border-2 border-primary-content/30 hover:bg-white/10 text-lg">
                            Get Started
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    {{-- Featured Pets --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex items-end justify-between mb-10">
            <div>
                <span class="badge badge-primary badge-xl font-semibold text-base px-4 py-2">Featured</span>
                <h2 class="text-4xl lg:text-5xl font-bold mt-4 tracking-tight">Recently Listed Pets</h2>
                <p class="text-lg text-base-content/60 mt-3">Meet some of our newest arrivals looking for a home</p>
            </div>
            <a href="{{ route('pets.index') }}" class="btn btn-outline btn-primary btn-lg text-base hidden sm:inline-flex">
                View all pets →
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($featuredPets as $pet)
                <x-pet-card :pet="$pet" />
            @endforeach
        </div>

        <div class="text-center mt-10 sm:hidden">
            <a href="{{ route('pets.index') }}" class="btn btn-outline btn-primary btn-lg text-base">View all pets →</a>
        </div>
    </div>

    {{-- How It Works --}}
    <div class="bg-base-100 py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="badge badge-secondary badge-xl font-semibold text-base px-4 py-2">How it works</span>
            <h2 class="text-4xl lg:text-5xl font-bold mt-4 tracking-tight">Three steps to your new best friend</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mt-16 max-w-5xl mx-auto">
                <div class="flex flex-col items-center gap-6">
                    <div class="bg-primary/10 rounded-3xl p-8">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold">1. Browse Pets</h3>
                    <p class="text-lg text-base-content/60 max-w-xs leading-relaxed">Search and filter pets by species, breed, size, and personality.</p>
                </div>
                <div class="flex flex-col items-center gap-6">
                    <div class="bg-primary/10 rounded-3xl p-8">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold">2. Apply to Adopt</h3>
                    <p class="text-lg text-base-content/60 max-w-xs leading-relaxed">Submit an application and connect directly with the current owner.</p>
                </div>
                <div class="flex flex-col items-center gap-6">
                    <div class="bg-primary/10 rounded-3xl p-8">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold">3. Welcome Home</h3>
                    <p class="text-lg text-base-content/60 max-w-xs leading-relaxed">Pick up your new family member and start your life together.</p>
                </div>
            </div>

            @guest
                <a href="{{ route('register') }}" class="btn btn-xl btn-primary mt-16 shadow-lg text-lg">
                    Get Started for Free →
                </a>
            @endguest
        </div>
    </div>

</x-layouts.main>
