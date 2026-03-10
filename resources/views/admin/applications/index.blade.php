<x-app-layout title="Manage Applications">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-6">Application Management</h1>

        <div class="flex gap-2 mb-6">
            <a href="{{ route('admin.applications.index') }}"
               class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-ghost' }}">All</a>
            @foreach(['pending', 'approved', 'rejected'] as $s)
                <a href="{{ route('admin.applications.index', ['status' => $s]) }}"
                   class="btn btn-sm {{ request('status') === $s ? 'btn-primary' : 'btn-ghost' }}">{{ ucfirst($s) }}</a>
            @endforeach
        </div>

        <div class="overflow-x-auto bg-base-100 rounded-lg shadow-sm">
            <table class="table">
                <thead>
                    <tr>
                        <th>Applicant</th>
                        <th>Pet</th>
                        <th>Owner</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($applications as $app)
                        <tr>
                            <td class="font-medium">{{ $app->user->name }}</td>
                            <td>
                                <a href="{{ route('pets.show', $app->pet) }}" class="hover:text-primary">{{ $app->pet->name }}</a>
                            </td>
                            <td class="text-base-content/60">{{ $app->pet->user->name ?? 'N/A' }}</td>
                            <td>
                                @if($app->status === 'pending')
                                    <span class="badge badge-sm bg-amber-50 text-amber-700 border-amber-200">Pending</span>
                                @elseif($app->status === 'approved')
                                    <span class="badge badge-sm bg-emerald-50 text-emerald-700 border-emerald-200">Approved</span>
                                @else
                                    <span class="badge badge-sm bg-red-50 text-red-700 border-red-200">Rejected</span>
                                @endif
                            </td>
                            <td class="text-base-content/60">{{ $app->created_at->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('applications.show', $app) }}" class="btn btn-ghost btn-xs">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $applications->links() }}</div>
    </div>
</x-app-layout>