@extends('layouts.admin-shell')

@section('title', 'Cashflow')
@section('page_title', 'Cashflow')
@section('page_action', 'Financial Overview')

@section('content')
    <div class="grid">
        <div class="card"><div class="card-icon">&#8595;</div><div class="metric">&#8369;24.8M</div><h2>Incoming</h2><p>Expected inflow from reservations and installment payments.</p></div>
        <div class="card"><div class="card-icon">&#8593;</div><div class="metric">&#8369;8.2M</div><h2>Outgoing</h2><p>Project operations, commissions, and development expenses.</p></div>
        <div class="card"><div class="card-icon">&#8644;</div><div class="metric">&#8369;16.6M</div><h2>Net Cashflow</h2><p>Projected net position for the active reporting cycle.</p></div>
    </div>

    <table class="table" style="margin-top:18px;">
        <thead><tr><th>Category</th><th>Projected</th><th>Actual</th><th>Status</th></tr></thead>
        <tbody>
            <tr><td>Reservations</td><td>&#8369;9.5M</td><td>&#8369;10.1M</td><td><span class="status">Ahead</span></td></tr>
            <tr><td>Construction costs</td><td>&#8369;5.2M</td><td>&#8369;5.4M</td><td><span class="status warning">Monitor</span></td></tr>
            <tr><td>Marketing</td><td>&#8369;1.1M</td><td>&#8369;980K</td><td><span class="status">Controlled</span></td></tr>
        </tbody>
    </table>
@endsection
