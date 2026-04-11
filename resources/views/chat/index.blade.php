<x-layouts.main title="Messages">
    <div class="max-w-2xl mx-auto px-4 py-10">

        <div class="flex items-center gap-3 mb-8">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-3 3v-3z"/>
            </svg>
            <h1 class="text-3xl font-bold">Messages</h1>
        </div>

        @if($conversations->isEmpty())
            <div class="bg-base-100 rounded-3xl shadow-md p-12 text-center">
                <div class="text-6xl mb-4">💬</div>
                <h2 class="text-xl font-semibold text-base-content/70">No conversations yet</h2>
                <p class="text-base-content/50 mt-2">Browse pets and message their owners to get started.</p>
                <a href="{{ route('pets.index') }}" class="btn btn-primary mt-6">Browse Pets</a>
            </div>
        @else
            {{-- Conversations --}}
            @if($conversations->isNotEmpty())
                <h2 class="text-lg font-semibold text-base-content/60 mb-3 px-1">Chats</h2>
                <div class="bg-base-100 rounded-3xl shadow-md divide-y divide-base-200 overflow-hidden mb-8">
                    @foreach($conversations as $conv)
                        @php
                            $other   = $conv->otherUser(auth()->user());
                            $unread  = $conv->unreadCountFor(auth()->user());
                            $last    = $conv->lastMessage;
                        @endphp
                          <a href="{{ route('chat.show', $conv) }}"
                              class="flex items-center gap-4 px-6 py-5 hover:bg-base-200/60 transition-colors {{ $unread ? 'bg-primary/5 border-l-4 border-primary' : '' }}">
                            <div class="w-12 h-12 bg-primary/20 text-primary rounded-full flex items-center justify-center font-bold text-sm shrink-0">
                                {{ strtoupper(substr($other->name, 0, 2)) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <span class="font-semibold {{ $unread ? 'text-base-content' : 'text-base-content/80' }}">
                                        {{ $other->name }}
                                    </span>
                                    @if($last)
                                        <span class="text-xs text-base-content/40 shrink-0 ml-2">
                                            {{ $last->created_at->diffForHumans(short: true) }}
                                        </span>
                                    @endif
                                </div>
                                @if($last)
                                    <p class="text-sm truncate mt-0.5 {{ $unread ? 'text-base-content font-medium' : 'text-base-content/50' }}">
                                        @if($last->sender_id === auth()->id())
                                            <span class="text-base-content/40">You: </span>
                                        @endif
                                        {{ $last->body }}
                                    </p>
                                @else
                                    <p class="text-sm text-base-content/40 mt-0.5 italic">No messages yet</p>
                                @endif
                            </div>
                            @if($unread)
                                <span class="badge badge-primary badge-sm shrink-0">{{ $unread }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            @endif

        @endif
    </div>
</x-layouts.main>
