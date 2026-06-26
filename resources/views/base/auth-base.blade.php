<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    {{-- Font Awesome (Icon) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    {{-- Google Fonts (Inter) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet">

    {{-- Sweet Alert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .title {
            color: #03346E;
        }

        .button-primary {
            background-color: #03346E;
            color: white;
        }

        .button-primary:hover,
        .button-primary:active {
            background-color: #02244d !important;
            color: white !important;
            box-shadow: none !important;
            transform: none !important;
            text-decoration: none !important;
        }

        body {
            font-family: 'Inter', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;

            background:
                linear-gradient(rgba(3, 52, 110, 0.5),
                    rgba(3, 52, 110, 0.5)),
                url('{{ asset('images/auth.jpg') }}');

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .auth-modal {
            background-color: rgba(255, 255, 255, 0.9);
            width: 500px;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            animation: fadeInUp 0.5s ease-in-out;
        }

        .auth-modal p a {
            color: #03346E;
            text-decoration: none;
        }

        .auth-modal p a:hover {
            text-decoration: underline;
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <title>Library Management System</title>
</head>


<body>
    <div class="auth-modal">
        <div class="title d-flex align-items-center justify-content-center gap-2 mb-4">
            <i class="fa-solid fa-book fs-5 me-1"></i>
            <span class="fw-bold fs-5">LibraryHub</span>
        </div>

        @yield('content')

        @if (session('success') || session('error') || $errors->any())
            <script>
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: "{{ $errors->any() || session('error') ? 'error' : 'success' }}",
                    title: "{{ $errors->any() ? $errors->first() : session('success') ?? session('error') }}",
                    showConfirmButton: false,
                    showCloseButton: true,
                    timer: 3000,
                    timerProgressBar: true
                });
            </script>
        @endif
    </div>

    @stack('scripts')
</body>

</html>
