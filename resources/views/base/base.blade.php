<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

    {{-- Sweet Alert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- Google Fonts (Inter) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet">

    {{-- Google Fonts (Inconsolata) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inconsolata:wght@200..900&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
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

        .button-secondary {
            background-color: white;
            color: #03346E;
            border: 1px solid #03346E;
        }

        .button-secondary:hover,
        .button-secondary:active {
            background-color: #f6f6f6 !important;
            color: #03346E !important;
            box-shadow: none !important;
            transform: none !important;
            text-decoration: none !important;
            border: 1px solid #03346E;
        }

        .button-light {
            background-color: white;
            color: #6c757d;
            border: 1px solid #e5e7eb;
        }

        .button-light:hover,
        .button-light:active {
            background-color: #f6f6f6 !important;
            color: #6c757d !important;
            box-shadow: none !important;
            transform: none !important;
            text-decoration: none !important;
            border: 1px solid #e5e7eb !important;
        }

        .category-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pill-btn {
            border: none;
            background: #e9ecef;
            color: #374151;
            font-weight: 600;
            border-radius: 999px;
            font-size: 0.95rem;
            text-decoration: none !important;
            transition: background .15s ease, color .15s ease;
        }

        .pill-btn:hover {
            background: #dde1e6;
        }

        .pill-btn.active {
            background: #03346E;
            color: #fff;
        }

        .pill-btn:hover,
        .pill-btn:focus,
        .pill-btn:active,
        .pill-btn:visited {
            text-decoration: none !important;
        }

        .catalog-tabs {
            border-bottom: 1px solid #e5e7eb;
            gap: 28px;
        }

        .catalog-tabs .nav-link {
            color: #6b7280;
            font-weight: 600;
            font-size: 1.05rem;
            padding: 0 0 14px 0;
            border: none;
            border-bottom: 3px solid transparent;
            border-radius: 0;
        }

        .catalog-tabs .nav-link.active {
            color: #03346E;
            border-bottom-color: #03346E;
        }

        .fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }
    </style>

    <title>Library Management System</title>
</head>

<body style="min-height: 100vh; display: flex; flex-direction: column;">
    @include('include.header')

    <main class="bg-light" style="flex: 1;">
        <div style="min-width:100%; margin:0 auto;">
            <div class="fade-in">
                <div class="container-fluid px-4 px-md-5 py-4 mb-4">
                    @yield('content')
                </div>
            </div>
        </div>
    </main>

    @include('include.footer')

    @stack('scripts')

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
</body>

</html>
