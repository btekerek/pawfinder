<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;

class AdminContactController extends Controller
{
    public function index()
    {
        $inquiries = ContactInquiry::with('user')
            ->latest()
            ->paginate(20);

        $unreadCount = ContactInquiry::whereNull('read_at')->count();

        return view('admin.contact.index', compact('inquiries', 'unreadCount'));
    }

    public function show(ContactInquiry $inquiry)
    {
        if (!$inquiry->isRead()) {
            $inquiry->update(['read_at' => now()]);
        }

        $inquiry->load('user');

        return view('admin.contact.show', compact('inquiry'));
    }

    public function destroy(ContactInquiry $inquiry)
    {
        $inquiry->delete();

        return redirect()->route('admin.contact.index')->with('success', 'Message deleted.');
    }
}
