@extends('base.auth-base')

@section('content')
    <h4 class="fw-bold text-center">Reset Password</h4>
    <p class="text-center">
        Please enter your email to receive an OTP verification code before resetting your password.
    </p>

    <form action="{{ route('forgot-password.send-otp') }}" method="POST">
        @csrf

        <div>
            <label for="email" class="mb-2">Email</label>
            <input type="email" name="email" class="form-control" placeholder="name@example.com" required autofocus />
        </div>

        @error('email')
            <small class="text-danger">{{ $message }}</small>
        @enderror

        <button type="submit" class="mt-4 btn button-primary w-100">Send OTP</button>
    </form>

    <style>
        .form-control:focus {
            box-shadow: none;
            border-color: #03346E;
        }
    </style>
@endsection
