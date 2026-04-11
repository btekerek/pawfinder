@props(['pet' => null, 'tags', 'selectedTags' => []])

{{-- Validation errors --}}
@if($errors->any())
<div role="alert" class="alert alert-error mb-6">
    <div>
        <p class="font-semibold">Whoops! Something went wrong.</p>
        <ul class="list-disc list-inside text-sm mt-1">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endif

{{-- Basic Info --}}
<div class="card bg-base-100 shadow-sm">
    <div class="card-body">
        <h2 class="card-title text-base">Basic Information</h2>

        <div class="form-control w-full">
            <label class="label"><span class="label-text">Pet Name *</span></label>
            <input type="text" name="name" value="{{ old('name', $pet?->name) }}"
                class="input input-bordered @error('name') input-error @enderror" placeholder="e.g. Buddy" required>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="form-control">
                <label class="label"><span class="label-text">Species *</span></label>
                <select name="species" class="select select-bordered @error('species') select-error @enderror" required>
                    <option value="">Select species</option>
                    @foreach(['dog', 'cat', 'rabbit', 'bird', 'reptile', 'other'] as $species)
                    <option value="{{ $species }}" {{ old('species', $pet?->species) === $species ? 'selected' : '' }}>
                        {{ ucfirst($species) }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-control">
                <label class="label"><span class="label-text">Breed</span></label>
                <input type="text" name="breed" value="{{ old('breed', $pet?->breed) }}"
                    class="input input-bordered" placeholder="e.g. Golden Retriever">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="form-control">
                <label class="label"><span class="label-text">Age (years)</span></label>
                <input type="number" name="age" value="{{ old('age', $pet?->age) }}"
                    class="input input-bordered" min="0" max="30" placeholder="e.g. 2">
            </div>

            <div>
                <label class="label" for="birth_date">
                    <span class="label-text">Birth date</span>
                </label>
                <input
                    type="date"
                    id="birth_date"
                    name="birth_date"
                    value="{{ old('birth_date', isset($pet) ? optional($pet->birth_date)->format('Y-m-d') : '') }}"
                    min="1990-01-01"
                    max="{{ now()->toDateString() }}"
                    class="input input-bordered w-full" />
                @error('birth_date')
                <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-control">
                <label class="label"><span class="label-text">Gender *</span></label>
                <div class="flex gap-4 mt-2">
                    <label class="label cursor-pointer gap-2">
                        <input type="radio" name="gender" value="male" class="radio radio-primary"
                            {{ old('gender', $pet?->gender) === 'male' ? 'checked' : '' }} required>
                        <span class="label-text">Male</span>
                    </label>
                    <label class="label cursor-pointer gap-2">
                        <input type="radio" name="gender" value="female" class="radio radio-primary"
                            {{ old('gender', $pet?->gender) === 'female' ? 'checked' : '' }}>
                        <span class="label-text">Female</span>
                    </label>
                </div>
            </div>

            <div class="form-control">
                <label class="label"><span class="label-text">Size *</span></label>
                <select name="size" class="select select-bordered @error('size') select-error @enderror" required>
                    <option value="">Select size</option>
                    @foreach(['small' => 'Small', 'medium' => 'Medium', 'large' => 'Large', 'extra_large' => 'Extra Large'] as $val => $label)
                    <option value="{{ $val }}" {{ old('size', $pet?->size) === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="form-control">
                <label class="label"><span class="label-text">Color</span></label>
                <input type="text" name="color" value="{{ old('color', $pet?->color) }}"
                    class="input input-bordered" placeholder="e.g. Golden">
            </div>
            <div class="form-control">
                <label class="label"><span class="label-text">Weight (kg)</span></label>
                <input type="number" step="0.1" name="weight" value="{{ old('weight', $pet?->weight) }}"
                    class="input input-bordered" min="0" placeholder="e.g. 12.5">
            </div>
            <div class="form-control">
                <label class="label"><span class="label-text">Location</span></label>
                <input type="text" name="location" value="{{ old('location', $pet?->location) }}"
                    class="input input-bordered" placeholder="e.g. Budapest">
            </div>
        </div>

        <div class="form-control">
            <label class="label"><span class="label-text">Description *</span></label>
            <textarea name="description" rows="4"
                class="textarea textarea-bordered @error('description') textarea-error @enderror"
                placeholder="Tell potential adopters about this pet's personality, habits, and needs..."
                required>{{ old('description', $pet?->description) }}</textarea>
            <label class="label"><span class="label-text-alt">Minimum 10 characters</span></label>
        </div>
    </div>
</div>

{{-- Health --}}
<div class="card bg-base-100 shadow-sm">
    <div class="card-body">
        <h2 class="card-title text-base">Health Information</h2>
        <div class="flex flex-wrap gap-6">
            <label class="label cursor-pointer gap-2">
                <input type="checkbox" name="is_vaccinated" value="1" class="checkbox checkbox-primary"
                    {{ old('is_vaccinated', $pet?->is_vaccinated) ? 'checked' : '' }}>
                <span class="label-text">Vaccinated</span>
            </label>
            <label class="label cursor-pointer gap-2">
                <input type="checkbox" name="is_neutered" value="1" class="checkbox checkbox-primary"
                    {{ old('is_neutered', $pet?->is_neutered) ? 'checked' : '' }}>
                <span class="label-text">Neutered / Spayed</span>
            </label>
        </div>
    </div>
</div>

{{-- Tags (checkbox list) --}}
<div class="card bg-base-100 shadow-sm">
    <div class="card-body">
        <h2 class="card-title text-base">Tags</h2>
        <p class="text-sm text-base-content/60">Select all that apply</p>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 mt-2">
            @foreach($tags as $tag)
            <label class="label cursor-pointer gap-2 justify-start">
                <input type="checkbox" name="tags[]" value="{{ $tag->id }}" class="checkbox checkbox-sm checkbox-primary"
                    {{ in_array($tag->id, old('tags', $selectedTags)) ? 'checked' : '' }}>
                <span class="label-text">{{ $tag->name }}</span>
            </label>
            @endforeach
        </div>
    </div>
</div>

{{-- Image upload --}}
<div class="card bg-base-100 shadow-sm">
    <div class="card-body">
        <h2 class="card-title text-base">Photo</h2>
        <div class="space-y-4" data-pet-image-editor>
            @if($pet?->image_url)
            <div>
                <img src="{{ asset('storage/' . $pet->image_url) }}" alt="{{ $pet->name }}" class="w-32 h-32 object-cover rounded-lg">
                <p class="text-sm text-base-content/60 mt-1">Current photo. Upload a new one to replace it.</p>
            </div>
            @endif

            <div>
                <input
                    type="file"
                    name="image"
                    accept="image/*"
                    class="file-input file-input-bordered w-full max-w-md"
                    data-image-editor-input>
                <label class="label"><span class="label-text-alt">JPG, PNG, or WebP. Max 2MB.</span></label>
            </div>

            <div class="hidden space-y-4" data-image-editor-panel>
                <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_18rem] lg:items-start">
                    <div class="space-y-2">
                        <div
                            class="relative aspect-[4/3] w-full max-w-xl overflow-hidden rounded-2xl bg-base-200 shadow-inner touch-none select-none cursor-grab"
                            data-image-editor-frame>
                            <img
                                alt="Pet photo preview"
                                class="pointer-events-none absolute left-0 top-0 max-w-none select-none"
                                draggable="false"
                                data-image-editor-preview>
                        </div>
                        <p class="text-sm text-base-content/60">Drag the photo to reposition it inside the frame.</p>
                    </div>

                    <div class="space-y-4 rounded-2xl border border-base-300 bg-base-100 p-4">
                        <div class="form-control">
                            <label class="label" for="image_zoom">
                                <span class="label-text">Zoom</span>
                                <span class="label-text-alt" data-image-editor-zoom-value>100%</span>
                            </label>
                            <input
                                id="image_zoom"
                                type="range"
                                min="100"
                                max="220"
                                step="1"
                                value="100"
                                class="range range-primary range-sm"
                                data-image-editor-zoom>
                        </div>

                        <button type="button" class="btn btn-outline btn-sm w-full" data-image-editor-reset>Reset Position</button>

                        <p class="text-sm text-base-content/70" data-image-editor-status>
                            Choose a photo to adjust how it fits the listing frame.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Status (edit only) --}}
@if($pet)
<div class="card bg-base-100 shadow-sm">
    <div class="card-body">
        <h2 class="card-title text-base">Status</h2>
        <select name="status" class="select select-bordered w-full max-w-xs">
            @foreach(['available' => 'Available', 'pending' => 'Pending', 'adopted' => 'Adopted'] as $val => $label)
            <option value="{{ $val }}" {{ old('status', $pet->status) === $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>
</div>
@endif