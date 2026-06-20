<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;

class RegisterController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
        ], [
            'email.unique' => 'Email already registered.',
        ]);

        $otp = rand(100000, 999999);

        session([
            'register_name' => $request->name,
            'register_email' => $request->email,
            'register_otp' => $otp,
            'register_otp_expires_at' => now()->addMinutes(10),
        ]);

        Mail::to($request->email)->send(new OtpMail($otp));

        return redirect()->route('verify-email', [
            'mode' => 'register'
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|array|min:6',
        ]);

        $inputOtp = implode('', $request->input('otp', []));

        $sessionOtp = session('register_otp');
        $expiresAt = session('register_otp_expires_at');
        $name = session('register_name');
        $email = session('register_email');

        if (!$sessionOtp || !$email || !$name) {
            return back()->withErrors([
                'otp' => 'Session expired. Please register again.'
            ]);
        }

        if (now()->greaterThan($expiresAt)) {
            session()->forget([
                'register_name',
                'register_email',
                'register_otp',
                'register_otp_expires_at'
            ]);

            return back()->withErrors([
                'otp' => 'OTP expired. Please register again.'
            ]);
        }

        if ($inputOtp != $sessionOtp) {
            return back()->withErrors([
                'otp' => 'Invalid OTP code.'
            ]);
        }

        // lanjut ke halaman buat password
        return redirect()->route('set-password');
    }

    public function resendOtp(Request $request)
    {
        $email = session('register_email');

        if (!$email) {
            return response()->json([
                'status' => false,
                'message' => 'Session expired. Please register again.'
            ], 400);
        }

        $otp = rand(100000, 999999);

        session([
            'register_otp' => $otp,
            'register_otp_expires_at' => now()->addMinutes(10),
        ]);

        Mail::to($email)->send(new OtpMail($otp));

        return response()->json([
            'status' => true,
            'message' => 'OTP resent successfully'
        ]);
    }

    public function accountRegister(Request $request)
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

        $name = session('register_name');
        $email = session('register_email');

        if (!$name || !$email) {
            return redirect()->route('register')
                ->withErrors(['email' => 'Session expired. Please register again.']);
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($request->password),
        ]);

        session()->forget([
            'register_name',
            'register_email',
            'register_otp',
            'register_otp_expires_at'
        ]);

        return redirect()->route('login')
            ->with('success', 'Account created successfully.');
    }
}
