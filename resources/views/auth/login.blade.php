@extends('base.auth-base')

@section('content')
    <h4 class="fw-bold text-center">Account Sign In</h4>
    <p class="text-center">Welcome back! Please sign in to access your account, manage your borrowed books, and
        explore our collections.</p>

    <form action="{{ route('login.post') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="mb-2">Email</label>
            <input type="text" name="email" class="form-control @error('email') is-invalid @enderror"
                placeholder="name@example.com" required autofocus>

            @error('email')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="mb-2">Password</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>

            @error('password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="mt-4 btn button-primary w-100 mb-2">
            Sign In
        </button>
    </form>

    <p class="text-center mb-4"><a href="{{ route('auth.forgot-password') }}">Forgot your password?</a></p>
    <p class="text-center">New to LibraryHub? <a href="{{ route('auth.register') }}"><b>Create your
                account</b></a></p>
@endsection

@push('scripts')
    @if (session('success'))
        <script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: "{{ session('success') }}",
                showConfirmButton: false,
                showCloseButton: true,
                timer: 3000,
                timerProgressBar: true
            });
        </script>
    @endif
@endpush
