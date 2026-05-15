@extends('layouts.admin-shell')

@section('title', 'Management')
@section('page_title', 'Management')
@section('page_action', 'Operations Center')

@section('content')
    <div class="grid">
        <div class="card"><div class="card-icon">&#128101;</div><div class="metric">12</div><h2>Team Members</h2><p>Agents, property managers, and coordinators assigned to active projects.</p></div>
        <div class="card"><div class="card-icon">&#10003;</div><div class="metric">7</div><h2>Open Tasks</h2><p>Pending approvals, documentation checks, and client follow-ups.</p></div>
        <div class="card"><div class="card-icon">&#9733;</div><div class="metric">94%</div><h2>Completion Rate</h2><p>Operational tasks completed within the target schedule.</p></div>
    </div>

    <table class="table" style="margin-top:18px;">
        <thead><tr><th>Task</th><th>Owner</th><th>Due</th><th>Status</th></tr></thead>
        <tbody>
            <tr><td>Review property uploads</td><td>Admin Team</td><td>Today</td><td><span class="status warning">In Progress</span></td></tr>
            <tr><td>Approve client reservation</td><td>Sales Manager</td><td>Tomorrow</td><td><span class="status">Ready</span></td></tr>
            <tr><td>Update project documents</td><td>Operations</td><td>This week</td><td><span class="status danger">Urgent</span></td></tr>
        </tbody>
    </table>
@endsection
