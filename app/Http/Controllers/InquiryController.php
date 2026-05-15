<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'property_id' => ['required', 'string', 'max:255'],
            'schedule' => ['nullable', 'date'],
            'message' => ['nullable', 'string', 'max:3000'],
        ]);

        Inquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'property_interest' => $validated['property_id'],
            'preferred_schedule' => $validated['schedule'] ?? null,
            'message' => $validated['message'] ?? null,
        ]);

        return redirect(url('/#inquiry'))
            ->withInput($request->except(['message']))
            ->with('inquiry_success', 'Your inquiry for '.$validated['property_id'].' was sent successfully. Redlion will contact you soon for availability, payment terms, and viewing schedule.');
    }

    public function index(): View
    {
        $inquiries = Inquiry::latest()->get();
        $unreadCount = Inquiry::where('status', 'unread')->count();
        $pendingCount = Inquiry::where('status', 'pending')->count();
        $todayCount = Inquiry::whereDate('created_at', today())->count();

        return view('message', compact('inquiries', 'unreadCount', 'pendingCount', 'todayCount'));
    }

    public function show(Inquiry $inquiry): View
    {
        if ($inquiry->status === 'unread') {
            $inquiry->update([
                'status' => 'read',
                'read_at' => now(),
            ]);
        }

        return view('message-show', compact('inquiry'));
    }

    public function reply(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'admin_reply' => ['required', 'string', 'max:5000'],
        ]);

        $inquiry->update([
            'admin_reply' => $validated['admin_reply'],
            'status' => 'replied',
            'read_at' => $inquiry->read_at ?? now(),
            'replied_at' => now(),
        ]);

        return redirect()
            ->route('inquiries.show', $inquiry)
            ->with('message_success', 'Reply saved for this inquiry.');
    }

    public function markRead(Inquiry $inquiry): RedirectResponse
    {
        $inquiry->update([
            'status' => 'read',
            'read_at' => now(),
        ]);

        return back()->with('message_success', 'Inquiry marked as read.');
    }

    public function markAllRead(): RedirectResponse
    {
        Inquiry::where('status', 'unread')->update([
            'status' => 'read',
            'read_at' => now(),
        ]);

        return back()->with('message_success', 'All inquiries marked as read.');
    }
}
