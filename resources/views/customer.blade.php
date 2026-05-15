@extends('layouts.admin-shell')

@section('title', 'Customer')
@section('page_title', 'Customer')
@section('page_action', 'Client Records')

@section('content')
    <div class="grid">
        <div class="card"><div class="card-icon">&#128100;</div><div class="metric">{{ $newCount }}</div><h2>New Customers</h2><p>Customer records recently created from inquiries or manual encoding.</p></div>
        <div class="card"><div class="card-icon">&#128188;</div><div class="metric">{{ $activeCount }}</div><h2>Active Buyers</h2><p>Customers currently qualified, viewing, or active in the buying process.</p></div>
        <div class="card"><div class="card-icon">&#9993;</div><div class="metric">{{ $inquiryCount }}</div><h2>Inquiry Source</h2><p>Website inquiries available for quick customer creation.</p></div>
    </div>

    @if (session('customer_success'))
        <div class="status" style="margin-top:18px;">{{ session('customer_success') }}</div>
    @endif

    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:18px;">
        <a href="{{ route('customers.create') }}" style="display:inline-flex; min-height:42px; align-items:center; border-radius:10px; background:#dc2626; color:white; padding:0 16px; font-weight:900; text-decoration:none;">Create New Customer</a>
    </div>

    <div class="card" style="margin-top:18px;">
        <h2 style="margin-top:0;">Create Customer From Inquiry</h2>
        <p style="margin-bottom:16px;">Use inquiry customer data to pre-fill personal information. Admin only adds remaining customer details.</p>

        <table class="table">
            <thead><tr><th>Inquiry Customer</th><th>Contact</th><th>Interest</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
                @forelse ($inquiries as $inquiry)
                    <tr>
                        <td>
                            <strong>{{ $inquiry->name }}</strong><br>
                            <small>{{ $inquiry->created_at->format('M d, Y') }}</small>
                        </td>
                        <td>{{ $inquiry->email }}<br>{{ $inquiry->phone ?: 'No phone' }}</td>
                        <td>{{ $inquiry->property_interest }}</td>
                        <td>
                            @if (in_array($inquiry->id, $customerInquiryIds, true))
                                <span class="status">Customer Created</span>
                            @else
                                <span class="status warning">Ready</span>
                            @endif
                        </td>
                        <td>
                            @if (in_array($inquiry->id, $customerInquiryIds, true))
                                <span class="status">Done</span>
                            @else
                                <a href="{{ route('customers.create', ['inquiry' => $inquiry->id]) }}" style="display:inline-flex; min-height:34px; align-items:center; border-radius:999px; background:#111827; color:white; padding:0 12px; font-size:12px; font-weight:900; text-decoration:none;">Use Inquiry Data</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">No inquiries available yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <table class="table" style="margin-top:18px;">
        <thead><tr><th>Name</th><th>Contact</th><th>Interest</th><th>Assigned Agent</th><th>Status</th><th>Notes</th></tr></thead>
        <tbody>
            @forelse ($customers as $customer)
                <tr>
                    <td>
                        <strong>{{ $customer->name }}</strong><br>
                        <small>{{ $customer->address ?: 'No address added' }}</small>
                    </td>
                    <td>{{ $customer->email }}<br>{{ $customer->phone ?: 'No phone' }}</td>
                    <td>{{ $customer->property_interest ?: 'Not set' }}</td>
                    <td>{{ $customer->assigned_agent ?: 'Unassigned' }}</td>
                    <td>
                        <span class="status {{ $customer->status === 'follow-up' ? 'warning' : '' }}">
                            {{ ucfirst($customer->status) }}
                        </span>
                    </td>
                    <td>{{ \Illuminate\Support\Str::limit($customer->notes ?: 'No notes.', 80) }}</td>
                </tr>
            @empty
                <tr><td colspan="6">No customer records yet.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
