<x-app-layout title="Contact Admin">
    <div class="container mx-auto px-4 py-8 max-w-2xl">
        <h1 class="text-3xl font-bold mb-2">Contact the Admin</h1>
        <p class="text-base-content/60 mb-8">Have a question or issue? Send us a message and we'll get back to you as soon as possible.</p>

        @if($errors->any())
            <div role="alert" class="alert alert-error mb-6">
                <div>
                    <p class="font-semibold">Please fix the following errors:</p>
                    <ul class="list-disc list-inside text-sm mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('contact.store') }}" class="space-y-4">
                    @csrf

                    <div class="form-control">
                        <label class="label"><span class="label-text">Your Name *</span></label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $prefillName ?? auth()->user()?->name) }}"
                            class="input input-bordered @error('name') input-error @enderror"
                            placeholder="e.g. John Doe"
                            {{ !empty($prefillLocked) ? 'readonly' : '' }}
                            required>
                        @error('name')
                            <label class="label"><span class="label-text-alt text-error">{{ $message }}</span></label>
                        @enderror
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text">Your Email *</span></label>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email', $prefillEmail ?? auth()->user()?->email) }}"
                            class="input input-bordered @error('email') input-error @enderror"
                            placeholder="e.g. you@example.com"
                            {{ !empty($prefillLocked) ? 'readonly' : '' }}
                            required>
                        @error('email')
                            <label class="label"><span class="label-text-alt text-error">{{ $message }}</span></label>
                        @enderror
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text">Subject *</span></label>
                        <input
                            type="text"
                            name="subject"
                            value="{{ old('subject') }}"
                            class="input input-bordered @error('subject') input-error @enderror"
                            placeholder="e.g. Account issue"
                            required>
                        @error('subject')
                            <label class="label"><span class="label-text-alt text-error">{{ $message }}</span></label>
                        @enderror
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text">Message *</span></label>
                        <textarea
                            name="message"
                            rows="6"
                            class="textarea textarea-bordered @error('message') textarea-error @enderror"
                            placeholder="Please describe your issue or question..."
                            required>{{ old('message') }}</textarea>
                        <label class="label"><span class="label-text-alt">Minimum 10 characters</span></label>
                        @error('message')
                            <label class="label"><span class="label-text-alt text-error">{{ $message }}</span></label>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3 mt-6">
                        <a href="{{ route('home') }}" class="btn btn-ghost">Cancel</a>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
