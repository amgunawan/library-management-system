<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordController extends Controller
{
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::firstWhere('email', $request->input('email'));

        if (!$user) {
            return back()->withErrors([
                'email' => 'Email is not registered.'
            ])->withInput();
        }

        $otp = rand(100000, 999999);

        session([
            'reset_email' => $request->input('email'),
            'reset_otp' => $otp,
            'otp_expires_at' => now()->addMinutes(10)
        ]);

        Mail::to($request->input('email'))->send(new OtpMail($otp));

        return redirect()->route('verify-email', ['mode' => 'reset']);
    }

    public function verifyOtp(Request $request)
    {
        $inputOtp = implode('', $request->input('otp', []));

        $sessionOtp = session('reset_otp');
        $expiresAt = session('otp_expires_at');

        if (!$sessionOtp) {
            return back()->withErrors([
                'otp' => 'OTP session expired. Please request again.'
            ]);
        }

        if (now()->greaterThan($expiresAt)) {
            session()->forget(['reset_otp', 'otp_expires_at', 'reset_email']);

            return back()->withErrors([
                'otp' => 'OTP has expired. Please request a new one.'
            ]);
        }

        if ($inputOtp != $sessionOtp) {
            return back()->withErrors([
                'otp' => 'Invalid OTP code.'
            ]);
        }

        session()->forget(['reset_otp', 'otp_expires_at']);

        return redirect()->route('reset-password');
    }

    public function resendOtp(Request $request)
    {
        $email = session('reset_email');

        if (!$email) {
            return response()->json([
                'status' => false,
                'message' => 'Session expired. Please restart process.'
            ], 400);
        }

        $otp = rand(100000, 999999);

        session([
            'reset_otp' => $otp,
            'otp_expires_at' => now()->addMinutes(10)
        ]);

        Mail::to($email)->send(new OtpMail($otp));

        return response()->json([
            'status' => true,
            'message' => 'OTP resent successfully'
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => [
                'required',
                'min:8',
                'regex:/[0-9]/'
            ],
            'confirm-password' => 'required|same:password'
        ], [
            'password.min' => 'Password must be at least 8 characters.',
            'password.regex' => 'Password must contain at least one number.',
            'confirm-password.same' => 'Password does not match.'
        ]);

        $email = session('reset_email');

        if (!$email) {
            return redirect()->route('auth.forgot-password')
                ->withErrors(['email' => 'Session expired. Please try again.']);
        }

        User::firstWhere('email', $email)->update([
            'password' => Hash::make($request->password)
        ]);

        session()->forget(['reset_email', 'reset_otp', 'otp_expires_at']);

        return redirect()->route('login')
            ->with('success', 'Password successfully updated.');
    }
}
