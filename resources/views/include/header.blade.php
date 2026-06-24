<!DOCTYPE html>
<html lang="en">

<head>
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

        .swal-cancel-btn {
            color: #03346E;
        }
    </style>
</head>

<body>
    <header class="sticky-top shadow-sm">
        <div class="header-bg">
            <div class="container-fluid px-4 px-md-5">
                <div class="justify-content-between d-flex align-items-center py-3">
                    <span>
                        <a href="{{ auth()->check() && auth()->user()->role === 'admin' ? route('admin.dashboard') : route('home') }}"
                            class="text-white d-flex align-items-center gap-3" style="text-decoration: none;">
                            <i class="fa-solid fa-book fs-3"></i>
                            <div class="d-flex flex-column">
                                <span class="fw-bold fs-5">LibraryHub</span>
                                <small class="opacity-50">Your Gateway to Knowledge</small>
                            </div>
                        </a>
                    </span>

                    <span>
                        <div class="d-flex align-items-center gap-4">
                            @auth
                                @if (Auth::user()->role === 'user')
                                    <a href="{{ route('wishlist') }}" class="text-white">
                                        <i class="fas fa-heart fs-5"></i>
                                    </a>
                                @endif
                            @endauth

                            @auth
                                <div class="d-flex align-items-center text-white">
                                    <i class="fas fa-user fs-5 me-2"></i>
                                    <span>
                                        Welcome, <span class="fw-bold">{{ explode(' ', Auth::user()->name)[0] }}</span>!
                                    </span>
                                </div>

                                <form id="logoutForm" method="POST" action="{{ route('logout') }}" class="d-inline">
                                    @csrf

                                    <button type="button" id="logoutBtn"
                                        class="btn p-0 border-0 bg-transparent text-white">
                                        <i class="fas fa-right-from-bracket fs-5"></i>
                                    </button>
                                </form>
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const logoutBtn = document.getElementById('logoutBtn');
        const logoutForm = document.getElementById('logoutForm');

        logoutBtn.addEventListener('click', function() {
            Swal.fire({
                title: 'Are you sure?',
                text: "You will be logged out from this account.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#03346E',
                cancelButtonColor: '#03336e14',
                confirmButtonText: 'Yes',
                cancelButtonText: 'Cancel',
                customClass: {
                    cancelButton: 'swal-cancel-btn'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    logoutForm.submit();
                }
            });
        });
    });
</script>

</html>
