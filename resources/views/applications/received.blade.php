<x-app-layout title="Received Applications">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-2">Received Applications</h1>
        <p class="text-base-content/60 mb-6">Applications for your pet listings</p>

        @if($applications->count() > 0)
            <div class="space-y-4">
                @foreach($applications as $app)
                    <div class="bg-base-100 rounded-lg shadow-sm p-5">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 bg-base-200 rounded-lg overflow-hidden flex-shrink-0">
                                    <img src="{{ asset($app->pet->image_path) }}" class="w-full h-full object-cover" loading="lazy">
                                </div>
                                <div>
                                    <p class="font-semibold">{{ $app->user->name }} <span class="font-normal text-base-content/60">wants to adopt</span> {{ $app->pet->name }}</p>
                                    <p class="text-sm text-base-content/60">Applied {{ $app->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                @if($app->status === 'pending')
                                    <span class="badge bg-amber-50 text-amber-700 border-amber-200">Pending</span>
                                @elseif($app->status === 'approved')
                                    <span class="badge bg-emerald-50 text-emerald-700 border-emerald-200">Approved</span>
                                @else
                                    <span class="badge bg-red-50 text-red-700 border-red-200">Rejected</span>
                                @endif
                            </div>
                        </div>

                        <p class="mt-3 text-sm text-base-content/80">{{ Str::limit($app->message, 200) }}</p>

                        <div class="flex flex-wrap items-center gap-2 mt-4">
                            <a href="{{ route('applications.show', $app) }}" class="btn btn-ghost btn-sm">View Details</a>

                            @if($app->status === 'pending')
                                <form method="POST" action="{{ route('applications.updateStatus', $app) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                </form>
                                <form method="POST" action="{{ route('applications.updateStatus', $app) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="btn btn-error btn-outline btn-sm">Reject</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">{{ $applications->links() }}</div>
        @else
            <div class="text-center py-16">
                <p class="text-lg text-base-content/40">No applications received yet.</p>
            </div>
        @endif
    </div>
</x-app-layout>