@extends('admin.dashboard')


@section('header', 'Admin Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <i class="bi bi-people"></i>
            <div class="number">1,254</div>
            <div class="label">Total Users</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <i class="bi bi-person-check"></i>
            <div class="number">856</div>
            <div class="label">Active Profiles</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <i class="bi bi-shield-check"></i>
            <div class="number">432</div>
            <div class="label">Pending Verifications</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <i class="bi bi-graph-up"></i>
            <div class="number">89%</div>
            <div class="label">Success Rate</div>
        </div>
    </div>
</div>

<div class="table-card">
    <div class="p-3 border-bottom">
        <h5 class="mb-0">Recent Users</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Join Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>John Doe</td>
                    <td>john@example.com</td>
                    <td><span class="badge bg-success">Active</span></td>
                    <td>2023-10-15</td>
                    <td><button class="btn btn-sm btn-primary">View</button></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection