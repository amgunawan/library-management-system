@extends('base.auth-base')

@section('content')
    <h4 class="fw-bold text-center">Set Password</h4>
    <p class="text-center">
        Create password to continue.
    </p>

    <form action="{{ route('account-register') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="mb-2">Password</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>

            @error('password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="mb-2">Confirm Password</label>
            <input type="password" name="confirm-password"
                class="form-control @error('confirm-password') is-invalid @enderror" required>

            @error('confirm-password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="mt-4 btn button-primary w-100">
            Register
        </button>
    </form>

    <style>
        .form-control:focus {
            box-shadow: none;
            border-color: #03346E;
        }
    </style>
@endsection
