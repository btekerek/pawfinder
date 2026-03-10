<x-layouts.main title="Home">

    {{-- Hero --}}
    <div class="bg-primary text-primary-content">
        <div class="container mx-auto px-4 py-16 lg:py-24">
            <div class="max-w-2xl">
                <h1 class="text-4xl lg:text-5xl font-bold leading-tight">Find Your Perfect Companion</h1>
                <p class="mt-4 text-lg text-primary-content/80">
                    Browse adoptable pets from shelters and rescues. Give a loving animal a second chance at a happy life.
                </p>
                <div class="flex gap-3 mt-8">
                    <a href="{{ route('pets.index') }}" class="btn btn-secondary">Browse Pets</a>
                    @auth
                        <a href="{{ route('pets.create') }}" class="btn btn-ghost border-primary-content/30">List a Pet</a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-ghost border-primary-content/30">Get Started</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    {{-- Featured Pets --}}
    <div class="container mx-auto px-4 py-12">
        <div class="flex items-center justify-between mb-8">
            <div>
                <span class="badge badge-primary badge-sm">Featured</span>
                <h2 class="text-2xl font-bold mt-1">Recently Listed Pets</h2>
            </div>
            <a href="{{ route('pets.index') }}" class="btn btn-ghost btn-sm">View all →</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredPets as $pet)
                <x-pet-card :pet="$pet" />
            @endforeach
        </div>
    </div>

    {{-- CTA Section --}}
    <div class="bg-base-100 py-16">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-2xl font-bold">How It Works</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-10 max-w-4xl mx-auto">
                <div class="flex flex-col items-center gap-3">
                    <div class="bg-primary/10 rounded-full p-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold">Browse Pets</h3>
                    <p class="text-sm text-base-content/60">Search and filter pets by species, breed, size, and more.</p>
                </div>
                <div class="flex flex-col items-center gap-3">
                    <div class="bg-primary/10 rounded-full p-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold">Apply to Adopt</h3>
                    <p class="text-sm text-base-content/60">Submit an application and connect directly with the owner.</p>
                </div>
                <div class="flex flex-col items-center gap-3">
                    <div class="bg-primary/10 rounded-full p-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </div>
                    <h3 class="font-semibold">Welcome Home</h3>
                    <p class="text-sm text-base-content/60">Pick up your new family member and start your life together.</p>
                </div>
            </div>

            @guest
                <a href="{{ route('register') }}" class="btn btn-primary mt-10">Get Started for Free</a>
            @endguest
        </div>
    </div>

</x-layouts.main>