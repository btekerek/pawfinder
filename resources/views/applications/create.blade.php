<x-app-layout title="Apply to Adopt {{ $pet->name }}">
    <div class="container mx-auto px-4 py-8 max-w-2xl">

        {{-- Pet summary --}}
        <div class="flex items-center gap-4 bg-base-100 rounded-lg p-4 shadow-sm mb-6">
            <div class="w-20 h-20 bg-base-200 rounded-lg flex-shrink-0 overflow-hidden">
                @if($pet->image_url)
                    <img src="{{ asset($pet->image_path) }}" alt="{{ $pet->name }}" class="w-full h-full object-cover" loading="lazy">
                @else
                    <div class="flex items-center justify-center w-full h-full"><span class="text-3xl">🐾</span></div>
                @endif
            </div>
            <div>
                <h2 class="font-bold text-lg">{{ $pet->name }}</h2>
                <p class="text-sm text-base-content/60">
                    {{ $pet->breed ?? ucfirst($pet->species) }} · {{ ucfirst($pet->gender) }} · {{ $pet->age ? $pet->age . ' yr' . ($pet->age > 1 ? 's' : '') : 'Age unknown' }}
                </p>
                <p class="text-sm text-base-content/60">Listed by {{ $pet->user->name }}</p>
            </div>
        </div>

        <h1 class="text-2xl font-bold mb-2">Adoption Application</h1>
        <p class="text-base-content/60 mb-6">Tell the owner why you'd be a great match for {{ $pet->name }}</p>

        @if($errors->any())
            <div role="alert" class="alert alert-error mb-6">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('applications.store', $pet) }}" class="space-y-6">
            @csrf

            <div class="card bg-base-100 shadow-sm">
                <div class="card-body">
                    <h2 class="card-title text-base">Your Information</h2>

                    <div class="form-control">
                        <label class="label"><span class="label-text">Phone Number *</span></label>
                        <input type="tel" name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                               class="input input-bordered @error('phone') input-error @enderror"
                               placeholder="+36 20 123 4567" required>
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text">Address *</span></label>
                        <textarea name="address" rows="2"
                                  class="textarea textarea-bordered @error('address') textarea-error @enderror"
                                  placeholder="Your full address" required>{{ old('address') }}</textarea>
                    </div>

                    <div class="flex flex-wrap gap-6 mt-2">
                        <label class="label cursor-pointer gap-2">
                            <input type="checkbox" name="has_yard" value="1" class="checkbox checkbox-primary"
                                   {{ old('has_yard') ? 'checked' : '' }}>
                            <span class="label-text">I have a yard / garden</span>
                        </label>
                        <label class="label cursor-pointer gap-2">
                            <input type="checkbox" name="has_other_pets" value="1" class="checkbox checkbox-primary"
                                   {{ old('has_other_pets') ? 'checked' : '' }}>
                            <span class="label-text">I have other pets at home</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="card bg-base-100 shadow-sm">
                <div class="card-body">
                    <h2 class="card-title text-base">Message to Owner</h2>
                    <div class="form-control">
                        <textarea name="message" rows="5"
                                  class="textarea textarea-bordered @error('message') textarea-error @enderror"
                                  placeholder="Why do you want to adopt {{ $pet->name }}? Tell the owner about your experience with pets, your living situation, and why you'd be a good match..."
                                  required>{{ old('message') }}</textarea>
                        <label class="label"><span class="label-text-alt">Minimum 10 characters</span></label>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('pets.show', $pet) }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary">Submit Application</button>
            </div>
        </form>
    </div>
</x-app-layout>