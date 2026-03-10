<x-app-layout title="Application Details">
    <div class="container mx-auto px-4 py-8 max-w-2xl">

        <div class="breadcrumbs text-sm mb-6">
            <ul>
                @if($application->pet->user_id === auth()->id())
                    <li><a href="{{ route('applications.received') }}">Received Applications</a></li>
                @else
                    <li><a href="{{ route('applications.my') }}">My Applications</a></li>
                @endif
                <li>Application #{{ $application->id }}</li>
            </ul>
        </div>

        {{-- Status banner --}}
        @if($application->status === 'pending')
            <div role="alert" class="alert alert-warning mb-6">
                <span>This application is pending review.</span>
            </div>
        @elseif($application->status === 'approved')
            <div role="alert" class="alert alert-success mb-6">
                <span>This application has been approved!</span>
            </div>
        @else
            <div role="alert" class="alert alert-error mb-6">
                <span>This application has been rejected.</span>
            </div>
        @endif

        {{-- Pet info --}}
        <div class="card bg-base-100 shadow-sm mb-6">
            <div class="card-body">
                <h2 class="card-title text-base">Pet</h2>
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-base-200 rounded-lg overflow-hidden flex-shrink-0">
                        <img src="{{ asset($application->pet->image_path) }}" class="w-full h-full object-cover" loading="lazy">
                    </div>
                    <div>
                        <a href="{{ route('pets.show', $application->pet) }}" class="font-semibold hover:text-primary">{{ $application->pet->name }}</a>
                        <p class="text-sm text-base-content/60">{{ $application->pet->breed ?? ucfirst($application->pet->species) }} · Listed by {{ $application->pet->user->name }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Applicant info --}}
        <div class="card bg-base-100 shadow-sm mb-6">
            <div class="card-body">
                <h2 class="card-title text-base">Applicant</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-base-content/60">Name</p>
                        <p class="font-medium">{{ $application->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-base-content/60">Email</p>
                        <p class="font-medium">{{ $application->user->email }}</p>
                    </div>
                    <div>
                        <p class="text-base-content/60">Phone</p>
                        <p class="font-medium">{{ $application->phone }}</p>
                    </div>
                    <div>
                        <p class="text-base-content/60">Applied</p>
                        <p class="font-medium">{{ $application->created_at->format('M d, Y \\a\\t H:i') }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-base-content/60">Address</p>
                        <p class="font-medium">{{ $application->address }}</p>
                    </div>
                </div>
                <div class="flex gap-4 mt-3">
                    @if($application->has_yard)
                        <span class="badge badge-success badge-outline">Has yard</span>
                    @else
                        <span class="badge badge-outline">No yard</span>
                    @endif
                    @if($application->has_other_pets)
                        <span class="badge badge-info badge-outline">Has other pets</span>
                    @else
                        <span class="badge badge-outline">No other pets</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Message --}}
        <div class="card bg-base-100 shadow-sm mb-6">
            <div class="card-body">
                <h2 class="card-title text-base">Message</h2>
                <p class="whitespace-pre-line text-sm">{{ $application->message }}</p>
            </div>
        </div>

        {{-- Actions for pet owner --}}
        @if($application->pet->user_id === auth()->id() && $application->status === 'pending')
            <div class="flex gap-3 justify-end">
                <form method="POST" action="{{ route('applications.updateStatus', $application) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="rejected">
                    <button type="submit" class="btn btn-error btn-outline">Reject</button>
                </form>
                <form method="POST" action="{{ route('applications.updateStatus', $application) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="approved">
                    <button type="submit" class="btn btn-success">Approve</button>
                </form>
            </div>
        @endif
    </div>
</x-app-layout>