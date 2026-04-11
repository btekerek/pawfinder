<x-app-layout title="Contact Messages">
    <div class="container mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold">Contact Messages</h1>
                @if($unreadCount > 0)
                    <span class="badge badge-error">{{ $unreadCount }} unread</span>
                @endif
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost btn-sm">← Dashboard</a>
        </div>

        @if($inquiries->isEmpty())
            <div class="bg-base-100 rounded-2xl shadow p-12 text-center">
                <div class="text-5xl mb-4">📭</div>
                <p class="text-base-content/60 text-lg">No messages yet.</p>
            </div>
        @else
            <div class="bg-base-100 rounded-2xl shadow overflow-hidden">
                <table class="table">
                    <thead>
                        <tr>
                            <th></th>
                            <th>From</th>
                            <th>Subject</th>
                            <th>Account</th>
                            <th>Received</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($inquiries as $inquiry)
                            <tr class="cursor-pointer hover:bg-base-200 transition-colors {{ !$inquiry->isRead() ? 'font-semibold' : '' }}"
                                onclick="window.location.href='{{ route('admin.contact.show', $inquiry) }}'">
                                <td class="w-2">
                                    @if(!$inquiry->isRead())
                                        <span class="w-2 h-2 rounded-full bg-primary inline-block"></span>
                                    @endif
                                </td>
                                <td>
                                    <div>{{ $inquiry->name }}</div>
                                    <div class="text-xs text-base-content/50 font-normal">{{ $inquiry->email }}</div>
                                </td>
                                <td>{{ $inquiry->subject }}</td>
                                <td>
                                    @if($inquiry->user)
                                        <a href="{{ route('admin.users.show', $inquiry->user) }}"
                                           class="link link-primary text-sm"
                                           onclick="event.stopPropagation()">
                                            {{ $inquiry->user->name }}
                                        </a>
                                    @else
                                        <span class="text-base-content/40 text-sm">Guest</span>
                                    @endif
                                </td>
                                <td class="text-sm text-base-content/50 font-normal">{{ $inquiry->created_at->diffForHumans() }}</td>
                                <td onclick="event.stopPropagation()">
                                    <form method="POST" action="{{ route('admin.contact.destroy', $inquiry) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-ghost btn-xs text-error"
                                                onclick="return confirm('Delete this message?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $inquiries->links() }}</div>
        @endif
    </div>
</x-app-layout>
