{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.app2')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="min-vh-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="#">
                    <i class="fas fa-tachometer-alt me-2"></i>
                    Admin Dashboard
                </a>
                <div class="navbar-nav ms-auto">
                    <div class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-2"></i>
                            {{ auth()->user()->full_name }}
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-user me-2"></i>Profile
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-cog me-2"></i>Settings
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form method="POST" action="{{ route('admin.logout') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <div class="container py-5">
            <div class="row">
                <div class="col-12">
                    <div class="card auth-card">
                        <div class="card-body p-5">
                            <div class="text-center mb-5">
                                <i class="fas fa-crown fa-3x text-warning mb-3"></i>
                                <h1 class="display-4 mb-3">Welcome to Admin Dashboard</h1>
                                <p class="lead text-muted">Hello, <strong>{{ auth()->user()->full_name }}</strong>!</p>
                                <div class="badge bg-success fs-6 mb-3">
                                    <i class="fas fa-check-circle me-2"></i>Email Verified
                                </div>
                            </div>

                            <div class="row g-4 mb-5">
                                <div class="col-md-4">
                                    <div class="card border-0 shadow-sm h-100">
                                        <div class="card-body text-center">
                                            <i class="fas fa-users fa-2x text-primary mb-3"></i>
                                            <h5 class="card-title">User Management</h5>
                                            <p class="card-text text-muted">Manage system users and their roles</p>
                                            <a href="#" class="btn btn-primary">
                                                <i class="fas fa-arrow-right me-2"></i>View Users
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card border-0 shadow-sm h-100">
                                        <div class="card-body text-center">
                                            <i class="fas fa-chart-bar fa-2x text-success mb-3"></i>
                                            <h5 class="card-title">Analytics</h5>
                                            <p class="card-text text-muted">View system analytics and reports</p>
                                            <a href="#" class="btn btn-success">
                                                <i class="fas fa-arrow-right me-2"></i>View Reports
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card border-0 shadow-sm h-100">
                                        <div class="card-body text-center">
                                            <i class="fas fa-cogs fa-2x text-warning mb-3"></i>
                                            <h5 class="card-title">Settings</h5>
                                            <p class="card-text text-muted">Configure system settings and preferences</p>
                                            <a href="#" class="btn btn-warning text-dark">
                                                <i class="fas fa-arrow-right me-2"></i>Settings
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-header bg-transparent">
                                            <h5 class="card-title mb-0">
                                                <i class="fas fa-info-circle me-2"></i>Account Information
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p><strong>Name:</strong> {{ auth()->user()->full_name }}</p>
                                                    <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p><strong>Role:</strong>
                                                        <span
                                                            class="badge bg-danger">{{ ucfirst(auth()->user()->role) }}</span>
                                                    </p>
                                                    <p><strong>Account Created:</strong>
                                                        {{ auth()->user()->created_at->format('M d, Y') }}</p>
                                                </div>
                                            </div>
                                        </div>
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