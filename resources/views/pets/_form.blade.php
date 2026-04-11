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
                <label class="label"><span class="label-text">Breed *</span></label>
                <input type="text" name="breed" value="{{ old('breed', $pet?->breed) }}"
                    class="input input-bordered @error('breed') input-error @enderror" placeholder="e.g. Golden Retriever" required>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="label" for="birth_date">
                    <span class="label-text">Birth date *</span>
                </label>
                <input
                    type="date"
                    id="birth_date"
                    name="birth_date"
                    value="{{ old('birth_date', isset($pet) ? optional($pet->birth_date)->format('Y-m-d') : '') }}"
                    min="1990-01-01"
                    max="{{ now()->toDateString() }}"
                    class="input input-bordered w-full @error('birth_date') input-error @enderror"
                    required />
                @error('birth_date')
                <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-control">
                <label class="label"><span class="label-text">Age</span></label>
                @php
                    $oldBirthDate = old('birth_date');
                    $displayAge = 'Calculated from birth date';
                    if ($oldBirthDate && strtotime($oldBirthDate)) {
                        $displayAge = \Carbon\Carbon::parse($oldBirthDate)->age . ' years';
                    } elseif ($pet?->birth_date) {
                        $displayAge = $pet->birth_date->age . ' years';
                    }
                @endphp
                <input
                    type="text"
                    class="input input-bordered"
                    value="{{ $displayAge }}"
                    disabled>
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
        <h2 class="card-title text-base">Photos *</h2>
        <p class="text-sm text-base-content/60">Drag the photo to position it in frame and zoom with mouse wheel or +/- buttons. Use the handle to reorder cards and × to remove.</p>

        {{-- Unified sortable grid: existing + new previews + add-photo tile --}}
        <div id="sortable-images"
             class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3 mt-4 select-none">
            @if($pet && $pet->images->isNotEmpty())
                @foreach($pet->images as $image)
                    @php $imgSrc = str_starts_with($image->path, 'pets/') ? asset('storage/' . $image->path) : asset('images/' . ltrim($image->path, '/')); @endphp
                    <div class="sortable-item relative group rounded-xl border border-base-300 overflow-hidden cursor-grab active:cursor-grabbing"
                         data-id="{{ $image->id }}">
                        <input type="hidden" name="image_orders[{{ $image->id }}]" class="order-input" value="{{ $image->sort_order }}">
                            <img src="{{ $imgSrc }}"
                                data-full-src="{{ $imgSrc }}"
                                alt="{{ $pet->name }} photo"
                                class="w-full h-40 object-cover">
                        <div class="drag-handle absolute top-2 left-2 z-20 text-white drop-shadow opacity-70 cursor-grab active:cursor-grabbing">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="order-badge absolute bottom-2 left-2 badge badge-neutral badge-sm font-semibold">{{ $loop->iteration }}</div>
                        <div class="absolute top-2 right-2 z-20 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity duration-150">
                            <button type="button" class="zoom-out-btn btn btn-circle btn-xs btn-neutral" title="Zoom out">−</button>
                            <button type="button" class="zoom-in-btn btn btn-circle btn-xs btn-neutral" title="Zoom in">+</button>
                            <button type="button" class="delete-image-btn btn btn-circle btn-xs btn-error" data-id="{{ $image->id }}" title="Remove this photo">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                            </button>
                        </div>
                    </div>
                @endforeach
            @endif

            {{-- Add-photo tile — always last, excluded from sort --}}
            <label id="add-photo-tile"
                   for="image-file-input"
                   class="flex flex-col items-center justify-center gap-2 h-40 rounded-xl border-2 border-dashed border-base-300 hover:border-primary hover:bg-base-200 transition-colors cursor-pointer text-base-content/50 hover:text-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                <span class="text-xs font-medium">Add photos</span>
            </label>
        </div>

        <div class="mt-2 flex flex-col gap-1">
            <input id="image-file-input" type="file" name="images[]" accept="image/*" multiple class="hidden">
            <input id="replace-images-input" type="file" name="replace_images[]" multiple class="hidden">
            <p class="text-xs text-base-content/60">JPG, PNG, or WebP. Max 10MB each.</p>
            <div id="images-error" class="hidden"><span class="text-error text-sm">At least one photo is required.</span></div>
            @error('images')<span class="text-error text-sm">{{ $message }}</span>@enderror
            @error('images.*')<span class="text-error text-sm block">{{ $message }}</span>@enderror
        </div>
    </div>
</div>

@push('scripts')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css">
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>
<script>
(function () {
    'use strict';

    const form = document.querySelector('form');
    const sortGrid = document.getElementById('sortable-images');
    const fileInput = document.getElementById('image-file-input');
    const replaceInput = document.getElementById('replace-images-input');
    const imagesError = document.getElementById('images-error');

    let selectedFiles = []; // [{file, blobUrl}]
    let replacements = new Map(); // existingImageId -> {file, blobUrl}
    let adjusters = new Map(); // cardEl -> {cropper, meta, touched}
    let isSubmitting = false;

    if (sortGrid) {
        Sortable.create(sortGrid, {
            animation: 150,
            ghostClass: 'opacity-30',
            chosenClass: 'ring-2',
            filter: '#add-photo-tile',
            handle: '.drag-handle',
            onEnd: updateBadges,
        });

        sortGrid.querySelectorAll('.sortable-item[data-id]').forEach(function (card) {
            initAdjuster(card, { type: 'existing', id: card.dataset.id });
        });

        updateBadges();
    }

    function updateBadges() {
        if (!sortGrid) return;
        sortGrid.querySelectorAll('.sortable-item').forEach(function (item, i) {
            var badge = item.querySelector('.order-badge');
            var hidden = item.querySelector('.order-input');
            if (badge) badge.textContent = i + 1;
            if (hidden) hidden.value = i + 1;
        });
    }

    if (sortGrid) {
        sortGrid.addEventListener('click', function (e) {
            var deleteBtn = e.target.closest('.delete-image-btn');
            var zoomInBtn = e.target.closest('.zoom-in-btn');
            var zoomOutBtn = e.target.closest('.zoom-out-btn');

            if (deleteBtn) {
                handleDelete(deleteBtn);
                return;
            }

            var card = (zoomInBtn || zoomOutBtn) ? (zoomInBtn || zoomOutBtn).closest('.sortable-item') : null;
            if (!card) return;
            var adj = adjusters.get(card);
            if (!adj) return;

            adj.touched = true;
            if (zoomInBtn) adj.cropper.zoom(0.1);
            if (zoomOutBtn) adj.cropper.zoom(-0.1);
        });
    }

    function handleDelete(btn) {
        var card = btn.closest('.sortable-item');
        var existingId = card.dataset.id;
        var newIdx = card.dataset.newIndex;

        destroyAdjuster(card);

        if (existingId) {
            appendHidden('delete_image_ids[]', existingId);
            var old = replacements.get(existingId);
            if (old) URL.revokeObjectURL(old.blobUrl);
            replacements.delete(existingId);
        } else if (newIdx !== undefined) {
            var idx = parseInt(newIdx, 10);
            if (selectedFiles[idx]) URL.revokeObjectURL(selectedFiles[idx].blobUrl);
            selectedFiles.splice(idx, 1);
            rebuildNewIndices();
        }

        animateRemove(card, updateBadges);
    }

    if (fileInput) {
        fileInput.addEventListener('change', function () {
            Array.from(this.files).forEach(function (file) {
                var blobUrl = URL.createObjectURL(file);
                var idx = selectedFiles.length;
                selectedFiles.push({ file: file, blobUrl: blobUrl });

                var addTile = document.getElementById('add-photo-tile');
                var card = buildNewCard(blobUrl, idx);
                sortGrid.insertBefore(card, addTile);
                initAdjuster(card, { type: 'new', index: idx });
            });

            syncNewFileInput();
            updateBadges();
            if (imagesError) imagesError.classList.add('hidden');
        });
    }

    function buildNewCard(blobUrl, index) {
        var card = document.createElement('div');
        card.className = 'sortable-item relative group rounded-xl border-2 border-dashed border-primary/40 overflow-hidden';
        card.dataset.newIndex = index;

        var xIcon = '<svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>';
        var dragIcon = '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/></svg>';

        card.innerHTML =
            '<input type="hidden" class="order-input" value="' + (index + 1) + '">' +
            '<img src="' + blobUrl + '" alt="new photo" class="w-full h-40 object-cover">' +
            '<div class="drag-handle absolute top-2 left-2 z-20 text-white drop-shadow opacity-70 cursor-grab active:cursor-grabbing">' + dragIcon + '</div>' +
            '<div class="order-badge absolute bottom-2 left-2 badge badge-primary badge-sm font-semibold">?</div>' +
            '<div class="absolute top-2 right-2 z-20 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity duration-150">' +
                '<button type="button" class="zoom-out-btn btn btn-circle btn-xs btn-neutral" title="Zoom out">−</button>' +
                '<button type="button" class="zoom-in-btn btn btn-circle btn-xs btn-neutral" title="Zoom in">+</button>' +
                '<button type="button" class="delete-image-btn btn btn-circle btn-xs btn-error" title="Remove">' + xIcon + '</button>' +
            '</div>';

        return card;
    }

    function initAdjuster(card, meta) {
        var img = card.querySelector('img');
        if (!img) return;

        var cropper = new Cropper(img, {
            viewMode: 2,
            dragMode: 'move',
            autoCropArea: 1,
            guides: false,
            highlight: false,
            background: false,
            cropBoxMovable: false,
            cropBoxResizable: false,
            toggleDragModeOnDblclick: false,
            wheelZoomRatio: 0.12,
            ready: function () {
                var c = cropper;
                var container = c.getContainerData();
                c.setCropBoxData({ left: 0, top: 0, width: container.width, height: container.height });
            }
        });

        var state = { cropper: cropper, meta: meta, touched: false };
        img.addEventListener('cropmove', function () { state.touched = true; });
        img.addEventListener('zoom', function () { state.touched = true; });
        img.addEventListener('wheel', function () { state.touched = true; }, { passive: true });

        adjusters.set(card, state);
    }

    function destroyAdjuster(card) {
        var state = adjusters.get(card);
        if (!state) return;
        state.cropper.destroy();
        adjusters.delete(card);
    }

    function syncNewFileInput() {
        var dt = new DataTransfer();
        selectedFiles.forEach(function (sf) { dt.items.add(sf.file); });
        fileInput.files = dt.files;
    }

    function rebuildNewIndices() {
        var i = 0;
        sortGrid.querySelectorAll('.sortable-item[data-new-index]').forEach(function (card) {
            card.dataset.newIndex = i;
            var st = adjusters.get(card);
            if (st && st.meta.type === 'new') st.meta.index = i;
            i++;
        });
    }

    if (form) {
        form.addEventListener('submit', function (e) {
            if (isSubmitting) return;
            e.preventDefault();
            isSubmitting = true;

            var totalCards = sortGrid ? sortGrid.querySelectorAll('.sortable-item').length : 0;
            if (totalCards === 0) {
                if (imagesError) imagesError.classList.remove('hidden');
                if (sortGrid) sortGrid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                isSubmitting = false;
                return;
            }

            updateBadges();

            applyAdjustments().then(function () {
                var dt = new DataTransfer();
                sortGrid.querySelectorAll('.sortable-item[data-new-index]').forEach(function (card) {
                    var idx = parseInt(card.dataset.newIndex, 10);
                    if (selectedFiles[idx]) dt.items.add(selectedFiles[idx].file);
                });
                fileInput.files = dt.files;

                form.querySelectorAll('input[name="replace_image_ids[]"]').forEach(function (el) { el.remove(); });
                var rdt = new DataTransfer();
                replacements.forEach(function (rep, id) {
                    appendHidden('replace_image_ids[]', id);
                    rdt.items.add(rep.file);
                });
                if (replaceInput) replaceInput.files = rdt.files;

                form.submit();
            }).catch(function () {
                isSubmitting = false;
            });
        });
    }

    async function applyAdjustments() {
        var tasks = [];

        adjusters.forEach(function (state, card) {
            if (!state.touched) return;

            tasks.push(new Promise(function (resolve) {
                var rect = card.getBoundingClientRect();
                var outW = 1200;
                var outH = Math.max(400, Math.round(outW * (rect.height / Math.max(rect.width, 1))));

                state.cropper.getCroppedCanvas({
                    width: outW,
                    height: outH,
                    imageSmoothingEnabled: true,
                    imageSmoothingQuality: 'high'
                }).toBlob(function (blob) {
                    if (!blob) {
                        resolve();
                        return;
                    }

                    var file = new File([blob], 'adjusted.jpg', { type: 'image/jpeg' });
                    var url = URL.createObjectURL(blob);
                    var img = card.querySelector('img');

                    if (state.meta.type === 'new') {
                        var idx = state.meta.index;
                        if (selectedFiles[idx]) {
                            URL.revokeObjectURL(selectedFiles[idx].blobUrl);
                            selectedFiles[idx] = { file: file, blobUrl: url };
                        }
                    } else {
                        var id = state.meta.id;
                        var old = replacements.get(id);
                        if (old) URL.revokeObjectURL(old.blobUrl);
                        replacements.set(id, { file: file, blobUrl: url });
                    }

                    if (img) {
                        img.src = url;
                        img.setAttribute('data-full-src', url);
                    }

                    state.touched = false;
                    resolve();
                }, 'image/jpeg', 0.92);
            }));
        });

        await Promise.all(tasks);
    }

    function appendHidden(name, value) {
        var el = document.createElement('input');
        el.type = 'hidden';
        el.name = name;
        el.value = value;
        form.appendChild(el);
    }

    function animateRemove(el, done) {
        el.style.transition = 'opacity 0.15s, transform 0.15s';
        el.style.opacity = '0';
        el.style.transform = 'scale(0.9)';
        setTimeout(function () {
            el.remove();
            if (done) done();
        }, 160);
    }
})();
</script>
@endpush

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