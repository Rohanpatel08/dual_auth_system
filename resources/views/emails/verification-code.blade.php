@extends('layouts.app') {{-- use your layout file name (adjust if different) --}}

@section('title', 'Email Verification')

@section('content')
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card auth-card p-4 text-center">
                    <h2 class="mb-4">Verify Your Email</h2>
                    <p>Hello <strong>{{ $user->name }}</strong>,</p>
                    <p>Thank you for registering. Please use the verification code below to verify your email address:</p>

                    <div class="my-4">
                        <h1 style="letter-spacing: 5px; font-weight: bold; color: #667eea;">
                            {{ $verificationCode }}
                        </h1>
                    </div>

                    <p>This code will expire in <strong>10 minutes</strong>.</p>
                    <p>If you did not create an account, you can safely ignore this email.</p>

                    <hr>
                    <p class="small text-muted">Dual Auth System</p>
                </div>
            </div>
        </div>
    </div>
@endsection