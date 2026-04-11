<x-layouts.main title="Your Message to Admin">
    <div class="max-w-2xl mx-auto px-4 py-10">

        <div class="mb-6">
            <a href="{{ route('chat.index') }}" class="btn btn-ghost btn-sm gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back to Messages
            </a>
        </div>

        <div class="bg-base-100 rounded-3xl shadow-md p-8">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-12 h-12 bg-warning/20 text-warning rounded-full flex items-center justify-center font-bold text-sm shrink-0">
                    AD
                </div>
                <div>
                    <p class="font-semibold text-lg">Admin Support</p>
                    <p class="text-sm text-base-content/50">Sent {{ $inquiry->created_at->format('M d, Y \a\t g:i A') }}</p>
                </div>
            </div>

            <div class="mb-4">
                <p class="text-xs uppercase tracking-widest text-base-content/40 mb-1">Subject</p>
                <p class="text-base font-medium">{{ $inquiry->subject }}</p>
            </div>

            <div class="divider"></div>

            <div>
                <p class="text-xs uppercase tracking-widest text-base-content/40 mb-2">Conversation</p>
                <div class="space-y-4">
                    <div class="rounded-2xl bg-base-200 p-4">
                        <p class="text-xs text-base-content/50 mb-1">You • {{ $inquiry->created_at->format('M d, Y g:i A') }}</p>
                        <p class="text-base whitespace-pre-wrap">{{ $inquiry->body }}</p>
                    </div>

                    @forelse($inquiry->replies as $reply)
                        <div class="rounded-2xl p-4 {{ $reply->sender?->is_admin ? 'bg-primary/10 border border-primary/20' : 'bg-base-200' }}">
                            <p class="text-xs text-base-content/50 mb-1">
                                {{ $reply->sender?->is_admin ? 'Admin' : ($reply->sender?->name ?? 'Support') }}
                                • {{ $reply->created_at->format('M d, Y g:i A') }}
                            </p>
                            <p class="text-base whitespace-pre-wrap">{{ $reply->body }}</p>
                        </div>
                    @empty
                        <div class="rounded-2xl bg-base-200 p-4 text-sm text-base-content/60">
                            No reply from admin yet.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-layouts.main>
