@extends('layouts.admin-shell')

@section('title', 'Analytics')
@section('page_title', 'Analytics')
@section('page_action', 'Performance Insights')

@section('content')
    <div class="grid">
        <div class="card"><div class="card-icon">&#8599;</div><div class="metric">72%</div><h2>Lead Conversion</h2><p>Qualified inquiries converted into property viewings.</p></div>
        <div class="card"><div class="card-icon">&#9670;</div><div class="metric">&#8369;850M</div><h2>Asset Value</h2><p>Total tracked portfolio value across listed developments.</p></div>
        <div class="card"><div class="card-icon">&#8962;</div><div class="metric">320</div><h2>Properties Sold</h2><p>Recorded sold properties across active project locations.</p></div>
    </div>

    <table class="table" style="margin-top:18px;">
        <thead><tr><th>Metric</th><th>This Month</th><th>Last Month</th><th>Trend</th></tr></thead>
        <tbody>
            <tr><td>Website inquiries</td><td>1,248</td><td>1,060</td><td><span class="status">Up</span></td></tr>
            <tr><td>Booked tours</td><td>184</td><td>156</td><td><span class="status">Up</span></td></tr>
            <tr><td>Cancelled reservations</td><td>9</td><td>13</td><td><span class="status">Improved</span></td></tr>
        </tbody>
    </table>
@endsection
