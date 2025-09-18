<?php
// app/Http/Controllers/Auth/AdminRegisterController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminRegisterRequest;
use App\Models\User;
use App\Mail\VerificationCodeMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AdminRegisterController extends Controller
{
    /**
     * Show the admin registration form.
     */
    public function showRegistrationForm(): View
    {
        return view('auth.admin-register');
    }

    /**
     * Handle admin registration request.
     */
    public function register(AdminRegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'admin',
        ]);

        // Generate verification code
        $verificationCode = $user->generateVerificationCode();

        // Send verification email
        Mail::to($user->email)->send(new VerificationCodeMail($user, $verificationCode));

        session([
            'registration_email' => $user->email,
            'registration_success' => 'Admin registration successful! Please check your email for verification code.'
        ]);

        return redirect()->route('verification.show');
    }
}
