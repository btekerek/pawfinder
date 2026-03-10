<x-app-layout title="List a Pet">
    <div class="container mx-auto px-4 py-8 max-w-3xl">
        <h1 class="text-2xl font-bold mb-2">List a Pet for Adoption</h1>
        <p class="text-base-content/60 mb-6">Share your pet's details with potential adopters</p>

        <form method="POST" action="{{ route('pets.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            @include('pets._form', ['tags' => $tags])

            <div class="flex justify-end gap-3">
                <a href="{{ route('pets.my') }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary">Publish Pet</button>
            </div>
        </form>
    </div>
</x-app-layout>