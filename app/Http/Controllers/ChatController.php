<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $conversations = Conversation::query()
            ->where('user1_id', $user->id)
            ->orWhere('user2_id', $user->id)
            ->with(['user1', 'user2', 'lastMessage.sender'])
            ->orderByDesc('last_message_at')
            ->get();

        return view('chat.index', compact('conversations'));
    }

    public function show(Conversation $conversation)
    {
        $user = auth()->user();
        $this->authorizeConversation($conversation, $user);

        // Mark all incoming messages as read
        $conversation->messages()
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = $conversation->messages()->with('sender')->orderBy('created_at')->get();
        $other = $conversation->otherUser($user);

        return view('chat.show', compact('conversation', 'messages', 'other'));
    }

    public function store(Request $request, Conversation $conversation)
    {
        $user = auth()->user();
        $this->authorizeConversation($conversation, $user);

        $validated = $request->validate(['body' => 'required|string|max:2000']);

        $conversation->messages()->create([
            'sender_id' => $user->id,
            'body' => $validated['body'],
        ]);

        $conversation->update(['last_message_at' => now()]);

        return redirect()->route('chat.show', $conversation);
    }

    public function start(User $user)
    {
        $authUser = auth()->user();

        if ($authUser->id === $user->id) {
            return redirect()->route('chat.index');
        }

        // Always store the lower ID as user1 to enforce the unique constraint
        [$id1, $id2] = $authUser->id < $user->id
            ? [$authUser->id, $user->id]
            : [$user->id, $authUser->id];

        $conversation = Conversation::firstOrCreate(
            ['user1_id' => $id1, 'user2_id' => $id2],
            ['last_message_at' => now()]
        );

        return redirect()->route('chat.show', $conversation);
    }

    public function poll(Request $request, Conversation $conversation)
    {
        $user = auth()->user();
        $this->authorizeConversation($conversation, $user);

        $afterId = $request->integer('after', 0);

        $messages = $conversation->messages()
            ->with('sender')
            ->where('id', '>', $afterId)
            ->orderBy('created_at')
            ->get()
            ->map(fn($m) => [
                'id'          => $m->id,
                'body'        => $m->body,
                'is_mine'     => $m->sender_id === $user->id,
                'sender_name' => $m->sender->name,
                'time'        => $m->created_at->format('g:i A'),
            ]);

        // Mark newly-fetched incoming messages as read
        $conversation->messages()
            ->where('id', '>', $afterId)
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json($messages);
    }

    private function authorizeConversation(Conversation $conversation, $user): void
    {
        if ($conversation->user1_id !== $user->id && $conversation->user2_id !== $user->id) {
            abort(403);
        }
    }
}
