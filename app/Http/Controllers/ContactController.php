<?php

namespace App\Http\Controllers;

use App\Models\ContactInquiry;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function show()
    {
        $prefillUser = null;

        if (request()->filled('email')) {
            $email = strtolower(trim((string) request('email')));
            $prefillUser = User::whereRaw('LOWER(email) = ?', [$email])->first();
        }

        $prefillName = $prefillUser?->name;
        $prefillEmail = $prefillUser?->email;
        $prefillLocked = $prefillUser?->isSuspended() ?? false;

        return view('contact.form', compact('prefillName', 'prefillEmail', 'prefillLocked'));
    }

    public function showInquiry(\App\Models\ContactInquiry $inquiry)
    {
        // Only the submitting user may view their own inquiry
        abort_if($inquiry->user_id !== auth()->id(), 403);

        $inquiry->load('replies.sender');

        return view('contact.inquiry', compact('inquiry'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10|max:2000',
        ]);

        $userId = auth()->id();
        $name = $validated['name'];
        $email = $validated['email'];

        // If the sender is logged out but suspended, auto-link to their account
        // so admin sees the known account name/email directly.
        if (!$userId) {
            $matchedUser = User::whereRaw('LOWER(email) = ?', [strtolower($validated['email'])])->first();
            if ($matchedUser && $matchedUser->isSuspended()) {
                $userId = $matchedUser->id;
                $name = $matchedUser->name;
                $email = $matchedUser->email;
            }
        }

        // Keep inquiry history for admin panel.
        ContactInquiry::create([
            'name'    => $name,
            'email'   => $email,
            'subject' => $validated['subject'],
            'body'    => $validated['message'],
            'user_id' => $userId,
        ]);

        // Also create a regular chat message so admin/user communication uses
        // the same conversation flow as user-to-user chats.
        $admin = User::where('is_admin', true)->orderBy('id')->first();
        if ($admin && $userId && $admin->id !== $userId) {
            [$id1, $id2] = $userId < $admin->id
                ? [$userId, $admin->id]
                : [$admin->id, $userId];

            $conversation = Conversation::firstOrCreate(
                ['user1_id' => $id1, 'user2_id' => $id2],
                ['last_message_at' => now()]
            );

            $conversation->messages()->create([
                'sender_id' => $userId,
                'body' => "Subject: {$validated['subject']}\n{$validated['message']}",
            ]);

            $conversation->update(['last_message_at' => now()]);

            return redirect()->route('chat.show', $conversation)
                ->with('success', 'Message sent to admin chat.');
        }

        return redirect()->route('contact.form')->with('success', 'Your message has been sent to the admin.');
    }
}
