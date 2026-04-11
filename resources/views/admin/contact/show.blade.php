<x-app-layout :title="'Message: ' . $inquiry->subject">
    <div class="container mx-auto px-4 py-8 max-w-3xl">
        <div class="flex items-center gap-3 mb-8">
            <a href="{{ route('admin.contact.index') }}" class="btn btn-ghost btn-sm">← Messages</a>
        </div>

        <div class="bg-base-100 rounded-2xl shadow p-8">
            {{-- Header --}}
            <div class="flex items-start justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-2xl font-bold">{{ $inquiry->subject }}</h1>
                    <p class="text-base-content/50 text-sm mt-1">
                        {{ $inquiry->created_at->format('M j, Y \a\t g:i A') }}
                    </p>
                </div>
                <form method="POST" action="{{ route('admin.contact.destroy', $inquiry) }}">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="btn btn-error btn-sm btn-outline"
                            onclick="return confirm('Delete this message?')">Delete</button>
                </form>
            </div>

            <div class="divider"></div>

            {{-- Sender info --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-xs uppercase tracking-wide text-base-content/40 mb-1">From</p>
                    <p class="font-medium">{{ $inquiry->name }}</p>
                    <p class="text-sm text-base-content/60">{{ $inquiry->email }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wide text-base-content/40 mb-1">Account</p>
                    @if($inquiry->user)
                        <a href="{{ route('admin.users.show', $inquiry->user) }}" class="link link-primary font-medium">
                            {{ $inquiry->user->name }}
                        </a>
                        @if($inquiry->user->isSuspended())
                            <span class="badge badge-error badge-sm ml-2">Suspended</span>
                        @endif
                    @else
                        <span class="text-base-content/40">Guest (not logged in)</span>
                    @endif
                </div>
            </div>

            <div class="divider"></div>

            {{-- Conversation --}}
            <div>
                <p class="text-xs uppercase tracking-wide text-base-content/40 mb-3">Original Message</p>
                <div class="bg-base-200 rounded-xl p-4">
                    <p class="text-xs text-base-content/50 mb-1">{{ $inquiry->name }} • {{ $inquiry->created_at->format('M j, Y g:i A') }}</p>
                    <p class="whitespace-pre-wrap leading-relaxed text-base-content/80">{{ $inquiry->body }}</p>
                </div>
            </div>

            <div class="divider"></div>

            <div class="flex justify-end">
                @if($inquiry->user)
                    <a href="{{ route('chat.start', $inquiry->user) }}" class="btn btn-primary">
                        Open Chat With {{ $inquiry->user->name }}
                    </a>
                @else
                    <button class="btn btn-primary" disabled>Open Chat Unavailable</button>
                @endif
            </div>
            @if(!$inquiry->user)
                <p class="text-xs text-base-content/60 mt-3">This inquiry was sent without a linked account, so two-way chat is not available.</p>
            @endif
        </div>
    </div>
</x-app-layout>
