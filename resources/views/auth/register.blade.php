@extends('base.auth-base')

@section('content')
    <h4 class="fw-bold text-center">Account Register</h4>
    <p class="text-center">Please enter your information to create an account.</p>

    <form action="" method="POST">
        @csrf

        <div class="mb-3">
            <label class="mb-2">Name</label>
            <input type="text" name="name" class="form-control" required autofocus>
        </div>

        <div>
            <label class="mb-2">Email</label>
            <input type="text" name="email" class="form-control" placeholder="name@example.com" required>

            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="mt-4 btn button-primary w-100 mb-2">
            Next
        </button>
    </form>

    <style>
        .form-control:focus {
            box-shadow: none;
            border-color: #03346E;
        }
    </style>
@endsection
