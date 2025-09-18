{{-- resources/views/auth/verify-email.blade.php --}}
@extends('layouts.app2')

@section('title', 'Email Verification')

@section('content')
    <div class="auth-container d-flex align-items-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="card auth-card">
                        <div class="card-body p-5">
                            <div class="text-center mb-4">
                                <i class="fas fa-envelope-open-text fa-3x text-success mb-3"></i>
                                <h2 class="card-title">Verify Your Email</h2>
                                <p class="text-muted">We've sent a 6-digit verification code to:</p>
                                <p class="fw-bold text-primary">{{ $email }}</p>
                            </div>

                            @if (session('registration_success'))
                                <div class="alert alert-success" role="alert">
                                    <i class="fas fa-check-circle me-2"></i>
                                    {{ session('registration_success') }}
                                </div>
                            @endif

                            @if (session('success'))
                                <div class="alert alert-success" role="alert">
                                    <i class="fas fa-check-circle me-2"></i>
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if (session('info'))
                                <div class="alert alert-info" role="alert">
                                    <i class="fas fa-info-circle me-2"></i>
                                    {{ session('info') }}
                                </div>
                            @endif

                            <form method="POST" action="{{ route('verification.verify') }}">
                                @csrf
                                <input type="hidden" name="email" value="{{ $email }}">

                                <div class="mb-4">
                                    <label for="verification_code" class="form-label">
                                        <i class="fas fa-key me-2"></i>Verification Code
                                    </label>
                                    <input id="verification_code" type="text"
                                        class="form-control text-center fs-4 @error('verification_code') is-invalid @enderror"
                                        name="verification_code" required maxlength="6" pattern="[0-9]{6}" autofocus
                                        placeholder="000000" style="letter-spacing: 0.5em;">
                                    @error('verification_code')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Enter the 6-digit code sent to your email
                                    </div>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="fas fa-check-circle me-2"></i>Verify Email
                                    </button>
                                </div>
                            </form>

                            <div class="text-center mt-4">
                                <p class="mb-2">Didn't receive the code?</p>
                                <form method="POST" action="{{ route('verification.resend') }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="email" value="{{ $email }}">
                                    <button type="submit" class="btn btn-link text-decoration-none p-0">
                                        <i class="fas fa-redo-alt me-1"></i>Resend Code
                                    </button>
                                </form>
                            </div>

                            <div class="text-center mt-3">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    Code expires in 15 minutes
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const codeInput = document.getElementById('verification_code');

                // Auto-format input
                codeInput.addEventListener('input', function (e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length > 6) {
                        value = value.slice(0, 6);
                    }
                    e.target.value = value;
                });

                // Auto-submit when 6 digits are entered
                codeInput.addEventListener('input', function (e) {
                    if (e.target.value.length === 6) {
                        // Optional: Auto-submit after a short delay
                        setTimeout(() => {
                            e.target.form.submit();
                        }, 500);
                    }
                });
            });
        </script>
    @endpush
@endsection