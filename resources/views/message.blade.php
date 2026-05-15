@extends('layouts.admin-shell')

@section('title', 'Message')
@section('page_title', 'Message')
@section('page_action', 'Inbox')

@section('content')
    <div class="grid">
        <div class="card"><div class="card-icon">&#9993;</div><div class="metric">{{ $unreadCount }}</div><h2>Unread</h2><p>New property inquiries submitted from the public website.</p></div>
        <div class="card"><div class="card-icon">&#9888;</div><div class="metric">{{ $pendingCount }}</div><h2>Pending</h2><p>Inquiries marked for follow-up by the admin or sales team.</p></div>
        <div class="card"><div class="card-icon">&#128197;</div><div class="metric">{{ $todayCount }}</div><h2>Today</h2><p>Website inquiries received today.</p></div>
    </div>

    @if (session('message_success'))
        <div class="status" style="margin-top:18px;">{{ session('message_success') }}</div>
    @endif

    <form method="POST" action="{{ route('inquiries.read-all') }}" style="margin-top:18px;">
        @csrf
        @method('PATCH')
        <button type="submit" style="min-height:40px; border:0; border-radius:10px; background:#dc2626; color:white; padding:0 16px; font-weight:900; cursor:pointer;">Mark all messages as read</button>
    </form>

    <table class="table" style="margin-top:18px;">
        <thead><tr><th>Sender</th><th>Contact</th><th>Property</th><th>Schedule</th><th>Message</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
            @forelse ($inquiries as $inquiry)
                <tr>
                    <td>
                        <strong>{{ $inquiry->name }}</strong><br>
                        <small>{{ $inquiry->created_at->format('M d, Y g:i A') }}</small>
                    </td>
                    <td>{{ $inquiry->email }}<br>{{ $inquiry->phone ?: 'No phone' }}</td>
                    <td>{{ $inquiry->property_interest }}</td>
                    <td>{{ $inquiry->preferred_schedule?->format('M d, Y') ?: 'Not set' }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($inquiry->message ?: 'No message provided.', 90) }}</td>
                    <td>
                        <span class="status {{ $inquiry->status === 'unread' ? 'danger' : ($inquiry->status === 'pending' ? 'warning' : '') }}">
                            {{ ucfirst($inquiry->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('inquiries.show', $inquiry) }}" style="display:inline-flex; min-height:34px; align-items:center; border-radius:999px; background:#dc2626; color:white; padding:0 12px; font-size:12px; font-weight:900; text-decoration:none;">Open / Reply</a>
                        @if (!in_array($inquiry->status, ['read', 'replied'], true))
                            <form method="POST" action="{{ route('inquiries.read', $inquiry) }}" style="margin-top:8px;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" style="min-height:34px; border:0; border-radius:999px; background:#111827; color:white; padding:0 12px; font-size:12px; font-weight:900; cursor:pointer;">Mark read</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">No website inquiries yet.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
