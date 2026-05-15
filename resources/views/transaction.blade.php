@extends('layouts.admin-shell')

@section('title', 'Transaction')
@section('page_title', 'Transaction')
@section('page_action', 'Payment Activity')

@section('content')
    <div class="grid">
        <div class="card"><div class="card-icon">&#8369;</div><div class="metric">&#8369;{{ number_format($totalAmount, 0) }}</div><h2>Total Bills</h2><p>Total transaction bill notifications recorded in the system.</p></div>
        <div class="card"><div class="card-icon">&#9203;</div><div class="metric">{{ $pendingCount }}</div><h2>Pending Bills</h2><p>Transactions awaiting payment confirmation or finance review.</p></div>
        <div class="card"><div class="card-icon">&#128276;</div><div class="metric">{{ $reviewCount }}</div><h2>Bill Alerts</h2><p>Transaction notifications requiring admin attention.</p></div>
    </div>

    <div class="card" style="margin-top:18px;">
        <h2 style="margin-top:0;">Create Transaction Bill Notification</h2>
        <p style="margin-bottom:18px;">Record a transaction or bill so it appears in the admin notification bell.</p>

        @if (session('transaction_success'))
            <div class="status" style="margin-bottom:14px;">{{ session('transaction_success') }}</div>
        @endif
        @if ($errors->any())
            <div class="status danger" style="margin-bottom:14px;">Please check the transaction form.</div>
        @endif

        <form method="POST" action="{{ route('transaction-notifications.store') }}" style="display:grid; gap:14px; grid-template-columns: repeat(3, minmax(0, 1fr));">
            @csrf
            <input name="reference" value="{{ old('reference') }}" placeholder="Reference e.g. TRX-1027" required style="height:44px; border:1px solid #e2e8f0; border-radius:10px; padding:0 12px;">
            <input name="client_name" value="{{ old('client_name') }}" placeholder="Client name" required style="height:44px; border:1px solid #e2e8f0; border-radius:10px; padding:0 12px;">
            <input name="amount" value="{{ old('amount') }}" type="number" min="0" step="0.01" placeholder="Amount" required style="height:44px; border:1px solid #e2e8f0; border-radius:10px; padding:0 12px;">
            <select name="bill_type" required style="height:44px; border:1px solid #e2e8f0; border-radius:10px; padding:0 12px;">
                <option value="Payment Bill" @selected(old('bill_type') === 'Payment Bill')>Payment Bill</option>
                <option value="Reservation Bill" @selected(old('bill_type') === 'Reservation Bill')>Reservation Bill</option>
                <option value="Monthly Amortization" @selected(old('bill_type') === 'Monthly Amortization')>Monthly Amortization</option>
                <option value="Review Notice" @selected(old('bill_type') === 'Review Notice')>Review Notice</option>
            </select>
            <select name="status" required style="height:44px; border:1px solid #e2e8f0; border-radius:10px; padding:0 12px;">
                <option value="pending" @selected(old('status') === 'pending')>Pending</option>
                <option value="paid" @selected(old('status') === 'paid')>Paid</option>
                <option value="review" @selected(old('status') === 'review')>Review</option>
            </select>
            <input name="note" value="{{ old('note') }}" placeholder="Notification note" style="height:44px; border:1px solid #e2e8f0; border-radius:10px; padding:0 12px;">
            <button type="submit" style="grid-column:1 / -1; min-height:46px; border:0; border-radius:10px; background:#dc2626; color:white; font-weight:900; cursor:pointer;">Save Bill Notification</button>
        </form>
    </div>

    <form method="POST" action="{{ route('transaction-notifications.read-all') }}" style="margin-top:18px;">
        @csrf
        @method('PATCH')
        <button type="submit" style="min-height:40px; border:0; border-radius:10px; background:#111827; color:white; padding:0 16px; font-weight:900; cursor:pointer;">Mark all bill notifications as read</button>
    </form>

    <table class="table" style="margin-top:18px;">
        <thead><tr><th>Reference</th><th>Client</th><th>Bill Type</th><th>Amount</th><th>Notification</th><th>Status</th><th>Read</th><th>Action</th></tr></thead>
        <tbody>
            @forelse ($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->reference }}</td>
                    <td>{{ $transaction->client_name }}</td>
                    <td>{{ $transaction->bill_type }}</td>
                    <td>&#8369;{{ number_format((float) $transaction->amount, 2) }}</td>
                    <td>{{ $transaction->note ?: 'Bill notification recorded.' }}</td>
                    <td>
                        <span class="status {{ $transaction->status === 'pending' ? 'warning' : ($transaction->status === 'review' ? 'danger' : '') }}">
                            {{ ucfirst($transaction->status) }}
                        </span>
                    </td>
                    <td>{{ $transaction->read_at ? $transaction->read_at->format('M d, g:i A') : 'Unread' }}</td>
                    <td>
                        @if (!$transaction->read_at)
                            <form method="POST" action="{{ route('transaction-notifications.read', $transaction) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" style="min-height:34px; border:0; border-radius:999px; background:#dc2626; color:white; padding:0 12px; font-size:12px; font-weight:900; cursor:pointer;">Mark read</button>
                            </form>
                        @else
                            <span class="status">Read</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">No transaction bill notifications yet.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
