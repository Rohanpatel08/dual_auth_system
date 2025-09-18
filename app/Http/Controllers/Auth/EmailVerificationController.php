<?php
// app/Http/Controllers/Auth/EmailVerificationController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Mail\VerificationCodeMail;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class EmailVerificationController extends Controller
{
    /**
     * Show the email verification form.
     */
    public function show(): View
    {
        $email = session('registration_email');

        if (!$email) {
            return redirect()->route('customer.register')->with('error', 'Session expired. Please register again.');
        }

        return view('auth.verify-email', compact('email'));
    }

    /**
     * Handle email verification.
     */
    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'verification_code' => 'required|string|size:6',
            'email' => 'required|email'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'User not found.']);
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('verification.success')->with('success', 'Email already verified!');
        }

        if (!$user->isVerificationCodeValid($request->verification_code)) {
            return back()->withErrors(['verification_code' => 'Invalid or expired verification code.']);
        }

        $user->markEmailAsVerified();

        // Clear session data
        session()->forget(['registration_email', 'registration_success']);

        return redirect()->route('verification.success')->with('success', 'Email verified successfully!');
    }

    /**
     * Resend verification code.
     */
    public function resend(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'User not found.']);
        }

        if ($user->hasVerifiedEmail()) {
            return back()->with('info', 'Email is already verified.');
        }

        $verificationCode = $user->generateVerificationCode();
        Mail::to($user->email)->send(new VerificationCodeMail($user, $verificationCode));

        return back()->with('success', 'Verification code sent successfully!');
    }

    /**
     * Show verification success page.
     */
    public function success(): View
    {
        return view('auth.verification-success');
    }
}
