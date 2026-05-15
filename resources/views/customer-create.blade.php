@extends('layouts.admin-shell')

@section('title', 'Create Customer')
@section('page_title', 'Create Customer')
@section('page_action')
    <a href="{{ route('customer') }}" style="color:#dc2626; text-decoration:none; font-weight:900;">Back to Customers</a>
@endsection

@section('content')
    @if ($errors->any())
        <div class="status danger" style="margin-bottom:18px;">Please check the customer form.</div>
    @endif

    <div class="card">
        <h2 style="margin-top:0;">Customer Information</h2>
        <p style="margin-bottom:18px;">
            @if ($inquiry)
                Inquiry data is already filled in. Add or update the remaining personal/customer details.
            @else
                Create a customer manually or go back and select an inquiry to pre-fill the form.
            @endif
        </p>

        @if ($inquiry)
            <div class="status" style="margin-bottom:18px;">Using inquiry from {{ $inquiry->name }} about {{ $inquiry->property_interest }}</div>
        @endif

        <form method="POST" action="{{ route('customers.store') }}" style="display:grid; gap:14px; grid-template-columns: repeat(2, minmax(0, 1fr));">
            @csrf
            <input type="hidden" name="inquiry_id" value="{{ old('inquiry_id', $inquiry?->id) }}">

            <label style="display:grid; gap:6px; font-weight:800;">
                Full Name
                <input name="name" value="{{ old('name', $inquiry?->name) }}" required style="height:44px; border:1px solid #e2e8f0; border-radius:10px; padding:0 12px;">
            </label>

            <label style="display:grid; gap:6px; font-weight:800;">
                Email
                <input name="email" type="email" value="{{ old('email', $inquiry?->email) }}" required style="height:44px; border:1px solid #e2e8f0; border-radius:10px; padding:0 12px;">
            </label>

            <label style="display:grid; gap:6px; font-weight:800;">
                Phone
                <input name="phone" value="{{ old('phone', $inquiry?->phone) }}" style="height:44px; border:1px solid #e2e8f0; border-radius:10px; padding:0 12px;">
            </label>

            <label style="display:grid; gap:6px; font-weight:800;">
                Property Interest
                <input name="property_interest" value="{{ old('property_interest', $inquiry?->property_interest) }}" style="height:44px; border:1px solid #e2e8f0; border-radius:10px; padding:0 12px;">
            </label>

            <label style="display:grid; gap:6px; font-weight:800;">
                Address
                <input name="address" value="{{ old('address') }}" placeholder="Add customer address" style="height:44px; border:1px solid #e2e8f0; border-radius:10px; padding:0 12px;">
            </label>

            <label style="display:grid; gap:6px; font-weight:800;">
                Assigned Agent
                <input name="assigned_agent" value="{{ old('assigned_agent') }}" placeholder="Assigned staff or agent" style="height:44px; border:1px solid #e2e8f0; border-radius:10px; padding:0 12px;">
            </label>

            <label style="display:grid; gap:6px; font-weight:800;">
                Customer Status
                <select name="status" required style="height:44px; border:1px solid #e2e8f0; border-radius:10px; padding:0 12px;">
                    <option value="new" @selected(old('status', 'new') === 'new')>New</option>
                    <option value="qualified" @selected(old('status') === 'qualified')>Qualified</option>
                    <option value="viewing" @selected(old('status') === 'viewing')>Viewing</option>
                    <option value="active" @selected(old('status') === 'active')>Active</option>
                    <option value="follow-up" @selected(old('status') === 'follow-up')>Follow-up</option>
                    <option value="closed" @selected(old('status') === 'closed')>Closed</option>
                </select>
            </label>

            <label style="display:grid; gap:6px; grid-column:1 / -1; font-weight:800;">
                Notes
                <textarea name="notes" rows="5" placeholder="Add customer notes, requirements, or next action..." style="border:1px solid #e2e8f0; border-radius:10px; padding:12px; font:inherit;">{{ old('notes', $inquiry?->message) }}</textarea>
            </label>

            <button type="submit" style="grid-column:1 / -1; min-height:46px; border:0; border-radius:10px; background:#dc2626; color:white; font-weight:900; cursor:pointer;">Save Customer</button>
        </form>
    </div>
@endsection
