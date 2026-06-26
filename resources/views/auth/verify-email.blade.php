@extends('base.auth-base')

@section('content')
    <style>
        .otp-input {
            aspect-ratio: 1 / 1;
            font-size: 1.5rem;
            font-weight: bold;
        }

        a.disabled {
            pointer-events: none;
            cursor: default;
            color: gray !important;
            text-decoration: none !important;
        }
    </style>

    <h4 class="fw-bold text-center">Email Verification</h4>
    <p class="text-center">
        @if ($mode === 'register')
            Please enter the 6-digit code to activate your account.
        @else
            Please enter the 6-digit code to reset your password.
        @endif
    </p>

    <form action="{{ $mode === 'register' ? route('verify-register-otp') : route('verify-otp') }}" method="POST">
        @csrf

        <div class="d-flex justify-content-between py-2 gap-3">
            <input type="text" maxlength="1" name="otp[]" class="form-control text-center otp-input" autofocus />
            <input type="text" maxlength="1" name="otp[]" class="form-control text-center otp-input" />
            <input type="text" maxlength="1" name="otp[]" class="form-control text-center otp-input" />
            <input type="text" maxlength="1" name="otp[]" class="form-control text-center otp-input" />
            <input type="text" maxlength="1" name="otp[]" class="form-control text-center otp-input" />
            <input type="text" maxlength="1" name="otp[]" class="form-control text-center otp-input" />
        </div>

        @error('otp')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror

        <button type="submit" class="mt-4 btn button-primary w-100 mb-4">Verify Account</button>
    </form>

    <p class="text-center m-0">
        Didn't receive the code?
        <a href="javascript:void(0)" id="resend-otp" class="disabled">
            <b id="resend-text">Resend</b>
            <span id="countdown">60s</span>
        </a>
    </p>

    <style>
        .form-control:focus {
            box-shadow: none;
            border-color: #03346E;
        }
    </style>

    <script>
        // Input validation: only allow numbers
        document.querySelectorAll('.otp-input').forEach(input => {
            input.addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        });

        // Auto move to next input
        const otpInputs = document.querySelectorAll('.otp-input');
        otpInputs.forEach((input, index) => {
            input.addEventListener('input', () => {
                if (input.value.length === 1 && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                }
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === "Backspace" && !input.value && index > 0) {
                    otpInputs[index - 1].focus();
                }
            });
        });

        // Countdown timer for resend OTP
        let countdown = 60;
        const countdownSpan = document.getElementById('countdown');
        const resendOtp = document.getElementById('resend-otp');

        let timer;

        function startCountdown() {
            clearInterval(timer);

            countdown = 60;
            resendOtp.classList.add('disabled');

            document.getElementById('resend-text').innerText = "Resend";
            countdownSpan.style.display = "inline";

            countdownSpan.textContent = countdown + 's';

            timer = setInterval(() => {
                countdown--;
                countdownSpan.textContent = countdown + 's';

                if (countdown <= 0) {
                    clearInterval(timer);
                    resendOtp.classList.remove('disabled');

                    countdownSpan.style.display = "none";
                }
            }, 1000);
        }

        function clearOtpInputs() {
            otpInputs.forEach(input => {
                input.value = '';
            });

            otpInputs[0].focus();
        }

        startCountdown();

        resendOtp.addEventListener('click', function() {
            if (resendOtp.classList.contains('disabled')) return;

            fetch("{{ $mode === 'register' ? route('resend-register-otp') : route('resend-otp') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({})
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status) {
                        clearOtpInputs();
                        startCountdown();
                    } else {
                        alert(data.message);
                    }
                })
                .catch(err => {
                    console.error(err);
                });
        });
    </script>
@endsection
