<x-app-layout title="My Applications">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-2">My Adoption Applications</h1>
        <p class="text-base-content/60 mb-6">Track the status of your applications</p>

        @if($applications->count() > 0)
            <div class="overflow-x-auto bg-base-100 rounded-lg shadow-sm">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Pet</th>
                            <th>Owner</th>
                            <th>Date Applied</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($applications as $app)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-base-200 rounded-lg overflow-hidden flex-shrink-0">
                                            <img src="{{ asset($app->pet->image_path) }}" class="w-full h-full object-cover" loading="lazy">
                                        </div>
                                        <div>
                                            <a href="{{ route('pets.show', $app->pet) }}" class="font-semibold hover:text-primary">{{ $app->pet->name }}</a>
                                            <p class="text-xs text-base-content/60">{{ ucfirst($app->pet->species) }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $app->pet->user->name }}</td>
                                <td>{{ $app->created_at->format('M d, Y') }}</td>
                                <td>
                                    @if($app->status === 'pending')
                                        <span class="badge bg-amber-50 text-amber-700 border-amber-200">Pending</span>
                                    @elseif($app->status === 'approved')
                                        <span class="badge bg-emerald-50 text-emerald-700 border-emerald-200">Approved</span>
                                    @else
                                        <span class="badge bg-red-50 text-red-700 border-red-200">Rejected</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('applications.show', $app) }}" class="btn btn-ghost btn-xs">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-6">{{ $applications->links() }}</div>
        @else
            <div class="text-center py-16">
                <p class="text-lg text-base-content/40">You haven't applied for any pets yet.</p>
                <a href="{{ route('pets.index') }}" class="btn btn-primary mt-4">Browse Pets</a>
            </div>
        @endif
    </div>
</x-app-layout>