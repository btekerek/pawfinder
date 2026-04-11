<x-layouts.main :title="'Chat with ' . $other->name">
    <div class="max-w-3xl mx-auto px-4 py-8 flex flex-col" style="height: calc(100vh - 140px); min-height: 500px;">

        {{-- Header --}}
        <div class="bg-base-100 rounded-t-3xl shadow-sm px-6 py-4 flex items-center gap-4 border-b border-base-200">
            <a href="{{ route('chat.index') }}" class="btn btn-ghost btn-sm btn-circle">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <a href="{{ route('users.show', $other) }}" class="flex items-center gap-3 rounded-lg p-1 -m-1 hover:bg-base-200/60 transition-colors">
                <div class="w-10 h-10 bg-primary/20 text-primary rounded-full flex items-center justify-center font-bold text-sm">
                    {{ strtoupper(substr($other->name, 0, 2)) }}
                </div>
                <div>
                    <p class="font-semibold">{{ $other->name }}</p>
                    <p class="text-xs text-base-content/50">{{ $other->email }}</p>
                </div>
            </a>
        </div>

        {{-- Messages --}}
        <div id="messages-container"
             class="flex-1 overflow-y-auto bg-base-200/40 px-4 py-6 flex flex-col gap-4">
            @forelse($messages as $message)
                @php $mine = $message->sender_id === auth()->id(); @endphp
                <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-xs lg:max-w-md">
                        @if(!$mine)
                            <p class="text-xs text-base-content/50 mb-1 ml-1">{{ $message->sender->name }}</p>
                        @endif
                        <div class="px-4 py-3 rounded-2xl {{ $mine ? 'bg-primary text-primary-content rounded-br-sm' : 'bg-base-100 text-base-content rounded-bl-sm shadow-sm' }}">
                            <p class="text-sm whitespace-pre-wrap">{{ $message->body }}</p>
                        </div>
                        <p class="text-xs text-base-content/40 mt-1 {{ $mine ? 'text-right mr-1' : 'ml-1' }}">
                            {{ $message->created_at->format('g:i A') }}
                        </p>
                    </div>
                </div>
            @empty
                <div id="empty-state" class="flex-1 flex items-center justify-center text-base-content/40 text-sm italic">
                    No messages yet — say hello!
                </div>
            @endforelse
        </div>

        {{-- Send form --}}
        <div class="bg-base-100 rounded-b-3xl shadow-sm px-4 py-4 border-t border-base-200">
            <form method="POST" action="{{ route('chat.store', $conversation) }}"
                  id="chat-form"
                  class="flex gap-3 items-end">
                @csrf
                <textarea name="body"
                          id="chat-input"
                          rows="1"
                          placeholder="Type a message…"
                          maxlength="2000"
                          class="textarea textarea-bordered flex-1 resize-none leading-relaxed"
                          required></textarea>
                <button type="submit" class="btn btn-primary btn-square">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>

    <script>
        const container = document.getElementById('messages-container');
        const pollUrl   = '{{ route("chat.poll", $conversation) }}';
        let lastId      = {{ $messages->last()?->id ?? 0 }};

        // Scroll to bottom on load
        container.scrollTop = container.scrollHeight;

        // Auto-grow textarea
        const input = document.getElementById('chat-input');
        input.addEventListener('input', () => {
            input.style.height = 'auto';
            input.style.height = Math.min(input.scrollHeight, 120) + 'px';
        });
        // Send on Enter, keep Shift+Enter for newline
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                document.getElementById('chat-form').submit();
            }
        });

        function appendMessage(msg) {
            const empty = document.getElementById('empty-state');
            if (empty) empty.remove();

            const wrapper = document.createElement('div');
            wrapper.className = 'flex ' + (msg.is_mine ? 'justify-end' : 'justify-start');

            const inner = document.createElement('div');
            inner.className = 'max-w-xs lg:max-w-md';

            if (!msg.is_mine) {
                const senderEl = document.createElement('p');
                senderEl.className = 'text-xs text-base-content/50 mb-1 ml-1';
                senderEl.textContent = msg.sender_name;
                inner.appendChild(senderEl);
            }

            const bubble = document.createElement('div');
            bubble.className = 'px-4 py-3 rounded-2xl ' + (
                msg.is_mine
                    ? 'bg-primary text-primary-content rounded-br-sm'
                    : 'bg-base-100 text-base-content rounded-bl-sm shadow-sm'
            );

            const bodyEl = document.createElement('p');
            bodyEl.className = 'text-sm whitespace-pre-wrap';
            bodyEl.textContent = msg.body;
            bubble.appendChild(bodyEl);
            inner.appendChild(bubble);

            const timeEl = document.createElement('p');
            timeEl.className = 'text-xs text-base-content/40 mt-1 ' + (msg.is_mine ? 'text-right mr-1' : 'ml-1');
            timeEl.textContent = msg.time;
            inner.appendChild(timeEl);

            wrapper.appendChild(inner);
            container.appendChild(wrapper);
            container.scrollTop = container.scrollHeight;
        }

        // Poll for new messages every 3 seconds
        setInterval(async () => {
            try {
                const res = await fetch(`${pollUrl}?after=${lastId}`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    credentials: 'same-origin',
                });
                if (!res.ok) return;
                const messages = await res.json();
                messages.forEach(msg => {
                    if (msg.id > lastId) {
                        lastId = msg.id;
                        appendMessage(msg);
                    }
                });
            } catch (_) {}
        }, 3000);
    </script>
</x-layouts.main>
