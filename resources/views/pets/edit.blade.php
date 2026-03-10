<x-app-layout title="Edit {{ $pet->name }}">
    <div class="container mx-auto px-4 py-8 max-w-3xl">
        <h1 class="text-2xl font-bold mb-2">Edit {{ $pet->name }}</h1>
        <p class="text-base-content/60 mb-6">Update your pet's listing information</p>

        <form method="POST" action="{{ route('pets.update', $pet) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            @include('pets._form', ['pet' => $pet, 'tags' => $tags, 'selectedTags' => $selectedTags])

            <div class="flex justify-end gap-3">
                <a href="{{ route('pets.my') }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</x-app-layout>