<!DOCTYPE html>
<html lang="en">

<head>
    {{-- Font Awesome (Icon) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        .header-bg {
            background-color: #03346E;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        button:focus,
        a:focus,
        .dropdown-toggle:focus,
        .btn:focus {
            outline: none !important;
            box-shadow: none !important;
        }
    </style>
</head>

<body>
    <header class="sticky-top shadow-sm">
        <div class="header-bg">
            <div class="container">
                <div class="justify-content-between d-flex align-items-center py-3">
                    <span>
                        <a href="{{ route('home') }}" class="text-white d-flex align-items-center gap-3"
                            style="text-decoration: none;">
                            <i class="fa-solid fa-book fs-3"></i>
                            <div class="d-flex flex-column">
                                <span class="fw-bold fs-5">LibraryHub</span>
                                <small class="opacity-50">Your Gateway to Knowledge</small>
                            </div>
                        </a>
                    </span>

                    <span>
                        <div class="d-flex align-items-center gap-4">
                            <a href="{{ route('wishlist') }}" class="text-white">
                                <i class="fas fa-heart fs-5"></i>
                            </a>

                            @auth
                                <div class="dropdown">
                                    <a class="text-white dropdown-toggle" href="#" data-bs-toggle="dropdown"
                                        style="text-decoration: none;">
                                        <i class="fas fa-user fs-5"></i>
                                    </a>

                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <button class="dropdown-item">Logout</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            @else
                                <a href="{{ route('login') }}" class="text-white">
                                    <i class="fas fa-user fs-5"></i>
                                </a>
                            @endauth
                        </div>
                    </span>
                </div>
            </div>
        </div>
    </header>
</body>

</html>
