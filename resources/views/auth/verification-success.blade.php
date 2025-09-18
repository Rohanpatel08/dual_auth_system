{{-- resources/views/auth/verification-success.blade.php --}}
@extends('layouts.app2')

@section('title', 'Email Verified Successfully')

@section('content')
    <div class="auth-container d-flex align-items-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="card auth-card">
                        <div class="card-body p-5 text-center">
                            <div class="mb-4">
                                <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                                <h2 class="card-title text-success">Email Verified!</h2>
                                <p class="text-muted">Your account has been successfully verified.</p>
                            </div>

                            @if (session('success'))
                                <div class="alert alert-success" role="alert">
                                    <i class="fas fa-check-circle me-2"></i>
                                    {{ session('success') }}
                                </div>
                            @endif

                            <div class="mb-4">
                                <div class="row text-center">
                                    <div class="col-12">
                                        <div class="border rounded p-3 bg-light">
                                            <i class="fas fa-info-circle text-info me-2"></i>
                                            <strong>What's next?</strong>
                                            <p class="mb-0 mt-2">
                                                If you registered as an admin, you can now login to access the admin
                                                dashboard.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <a href="{{ route('admin.login') }}" class="btn btn-primary btn-lg">
                                    <i class="fas fa-sign-in-alt me-2"></i>Go to Admin Login
                                </a>
                                <a href="/" class="btn btn-outline-secondary">
                                    <i class="fas fa-home me-2"></i>Back to Home
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection