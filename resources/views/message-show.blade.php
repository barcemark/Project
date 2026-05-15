@extends('layouts.admin-shell')

@section('title', 'Message Details')
@section('page_title', 'Message Details')
@section('page_action')
    <a href="{{ route('message') }}" style="color:#dc2626; text-decoration:none; font-weight:900;">Back to Inbox</a>
@endsection

@section('content')
    @if (session('message_success'))
        <div class="status" style="margin-bottom:18px;">{{ session('message_success') }}</div>
    @endif

    @if ($errors->any())
        <div class="status danger" style="margin-bottom:18px;">Please write a reply before saving.</div>
    @endif

    <div style="display:grid; gap:18px; grid-template-columns: minmax(0, .9fr) minmax(0, 1.1fr);">
        <div class="card">
            <div class="card-icon">&#9993;</div>
            <h2 style="margin-top:0;">Customer Inquiry</h2>
            <div style="display:grid; gap:12px; margin-top:18px;">
                <p><strong>Name:</strong> {{ $inquiry->name }}</p>
                <p><strong>Email:</strong> {{ $inquiry->email }}</p>
                <p><strong>Phone:</strong> {{ $inquiry->phone ?: 'No phone' }}</p>
                <p><strong>Property:</strong> {{ $inquiry->property_interest }}</p>
                <p><strong>Preferred Schedule:</strong> {{ $inquiry->preferred_schedule?->format('M d, Y') ?: 'Not set' }}</p>
                <p><strong>Received:</strong> {{ $inquiry->created_at->format('M d, Y g:i A') }}</p>
                <p>
                    <strong>Status:</strong>
                    <span class="status {{ $inquiry->status === 'unread' ? 'danger' : ($inquiry->status === 'pending' ? 'warning' : '') }}">
                        {{ ucfirst($inquiry->status) }}
                    </span>
                </p>
            </div>
        </div>

        <div class="card">
            <h2 style="margin-top:0;">Full Message</h2>
            <div style="min-height:160px; margin-top:14px; padding:16px; border-radius:14px; background:#f8fafc; color:#334155; line-height:1.7;">
                {{ $inquiry->message ?: 'No message provided.' }}
            </div>
        </div>
    </div>

    <div class="card" style="margin-top:18px;">
        <h2 style="margin-top:0;">Reply to {{ $inquiry->name }}</h2>
        <p style="margin-bottom:16px;">Save the admin response for this specific inquiry. This marks the message as replied.</p>

        @if ($inquiry->admin_reply)
            <div style="margin-bottom:18px; padding:16px; border-radius:14px; background:#ecfdf5; color:#166534; line-height:1.7;">
                <strong>Previous reply saved {{ $inquiry->replied_at?->format('M d, Y g:i A') }}:</strong><br>
                {{ $inquiry->admin_reply }}
            </div>
        @endif

        <form method="POST" action="{{ route('inquiries.reply', $inquiry) }}">
            @csrf
            <textarea name="admin_reply" rows="7" placeholder="Write your reply to this customer inquiry..." style="width:100%; border:1px solid #e2e8f0; border-radius:14px; padding:14px; font:inherit; line-height:1.6;">{{ old('admin_reply', $inquiry->admin_reply) }}</textarea>
            <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:14px;">
                <button type="submit" style="min-height:44px; border:0; border-radius:10px; background:#dc2626; color:white; padding:0 18px; font-weight:900; cursor:pointer;">Save Reply</button>
                <a href="mailto:{{ $inquiry->email }}?subject=Redlion Inquiry - {{ rawurlencode($inquiry->property_interest) }}" style="display:inline-flex; min-height:44px; align-items:center; border-radius:10px; background:#111827; color:white; padding:0 18px; font-weight:900; text-decoration:none;">Open Email App</a>
                <a href="{{ route('customers.create', ['inquiry' => $inquiry->id]) }}" style="display:inline-flex; min-height:44px; align-items:center; border-radius:10px; background:#b45309; color:white; padding:0 18px; font-weight:900; text-decoration:none;">Create Customer</a>
            </div>
        </form>
    </div>
@endsection
