@extends('layouts.dashboard')

@section('title', 'User Dashboard')
@section('brand', '👤 User Portal')
@section('guard', 'web')
@section('page-title', 'My Dashboard')
@section('logout-route', route('user.logout'))

@section('nav-items')
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('user.dashboard') }}">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="#">
            <i class="bi bi-person me-2"></i>My Profile
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="#">
            <i class="bi bi-file-earmark-person me-2"></i>My Biodata
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="#">
            <i class="bi bi-gear me-2"></i>Settings
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="#">
            <i class="bi bi-bell me-2"></i>Notifications
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="#">
            <i class="bi bi-question-circle me-2"></i>Help & Support
        </a>
    </li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Welcome Message -->
    <div class="alert alert-success shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <strong>Welcome, {{ Auth::user()->name }}!</strong> You have successfully logged into your dashboard.
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card stat-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Activities</h6>
                            <h2 class="mb-0 fw-bold">24</h2>
                        </div>
                        <div class="bg-success bg-opacity-10 text-success rounded p-3">
                            <i class="bi bi-activity fs-1"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-success">
                            <i class="bi bi-arrow-up"></i> 5% from last week
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">My Biodata</h6>
                            <h2 class="mb-0 fw-bold">1</h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 text-primary rounded p-3">
                            <i class="bi bi-file-earmark-person fs-1"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-success">
                            <i class="bi bi-check-circle"></i> Complete
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Notifications</h6>
                            <h2 class="mb-0 fw-bold">8</h2>
                        </div>
                        <div class="bg-warning bg-opacity-10 text-warning rounded p-3">
                            <i class="bi bi-bell fs-1"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-warning">
                            <i class="bi bi-exclamation-circle"></i> 2 unread messages
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="row g-4">
        <!-- Recent Activities -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-clock-history me-2"></i>Recent Activities
                    </h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item border-0 px-0">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">
                                    <i class="bi bi-file-check text-success me-2"></i>
                                    Biodata submitted successfully
                                </h6>
                                <small class="text-muted">3 days ago</small>
                            </div>
                            <p class="mb-1 text-muted small">Your biodata has been successfully submitted and is under review.</p>
                        </div>
                        <div class="list-group-item border-0 px-0">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">
                                    <i class="bi bi-person-check text-primary me-2"></i>
                                    Profile updated successfully
                                </h6>
                                <small class="text-muted">1 week ago</small>
                            </div>
                            <p class="mb-1 text-muted small">You have updated your profile information.</p>
                        </div>
                        <div class="list-group-item border-0 px-0">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">
                                    <i class="bi bi-shield-check text-info me-2"></i>
                                    Password changed
                                </h6>
                                <small class="text-muted">2 weeks ago</small>
                            </div>
                            <p class="mb-1 text-muted small">Your account password was changed successfully.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Account Overview -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-person-badge me-2"></i>Account Overview
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Full Name</label>
                            <p class="mb-0 fw-semibold">{{ Auth::user()->name }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Email Address</label>
                            <p class="mb-0 fw-semibold">{{ Auth::user()->email }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Account Status</label>
                            <p class="mb-0"><span class="badge bg-success">Active</span></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Member Since</label>
                            <p class="mb-0 fw-semibold">{{ Auth::user()->created_at->format('F Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-lightning-charge me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary">
                            <i class="bi bi-person-gear me-2"></i>Edit Profile
                        </button>
                        <button class="btn btn-success">
                            <i class="bi bi-file-earmark-plus me-2"></i>Edit Biodata
                        </button>
                        <button class="btn btn-info">
                            <i class="bi bi-lock me-2"></i>Change Password
                        </button>
                    </div>
                </div>
            </div>

            <!-- Notifications -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-bell me-2"></i>Notifications
                    </h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item border-0 px-0 py-2">
                            <div class="d-flex align-items-start">
                                <div class="bg-primary bg-opacity-10 text-primary rounded p-2 me-2">
                                    <i class="bi bi-info-circle"></i>
                                </div>
                                <div>
                                    <p class="mb-0 small">System maintenance scheduled</p>
                                    <small class="text-muted">1 hour ago</small>
                                </div>
                            </div>
                        </div>
                        <div class="list-group-item border-0 px-0 py-2">
                            <div class="d-flex align-items-start">
                                <div class="bg-success bg-opacity-10 text-success rounded p-2 me-2">
                                    <i class="bi bi-check-circle"></i>
                                </div>
                                <div>
                                    <p class="mb-0 small">Document approved</p>
                                    <small class="text-muted">2 hours ago</small>
                                </div>
                            </div>
                        </div>
                        <div class="list-group-item border-0 px-0 py-2">
                            <div class="d-flex align-items-start">
                                <div class="bg-warning bg-opacity-10 text-warning rounded p-2 me-2">
                                    <i class="bi bi-exclamation-triangle"></i>
                                </div>
                                <div>
                                    <p class="mb-0 small">Profile update required</p>
                                    <small class="text-muted">1 day ago</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

