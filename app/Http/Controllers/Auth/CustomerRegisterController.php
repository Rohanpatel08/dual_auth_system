<?php
// app/Http/Controllers/Auth/CustomerRegisterController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerRegisterRequest;
use App\Models\User;
use App\Mail\VerificationCodeMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CustomerRegisterController extends Controller
{
    /**
     * Show the customer registration form.
     */
    public function showRegistrationForm(): View
    {
        return view('auth.customer-register');
    }

    /**
     * Handle customer registration request.
     */
    public function register(CustomerRegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'customer',
        ]);

        // Generate verification code
        $verificationCode = $user->generateVerificationCode();

        // Send verification email
        Mail::to($user->email)->send(new VerificationCodeMail($user, $verificationCode));

        session([
            'registration_email' => $user->email,
            'registration_success' => 'Registration successful! Please check your email for verification code.'
        ]);

        return redirect()->route('verification.show');
    }
}
