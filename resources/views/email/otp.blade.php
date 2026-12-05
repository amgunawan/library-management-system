<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>OTP Verification</title>
</head>

<body style="margin:0; padding:0; background:#f5f7fb; font-family:Arial, sans-serif;">
    <div style="max-width:600px; background:#ffffff; overflow:hidden; box-shadow:0 10px 30px rgba(0,0,0,0.08);">
        <div style="background:#03346E; padding:24px; text-align:center; color:white;">
            <h2 style="margin:0;">LibraryHub</h2>
        </div>

        <div style="padding:20px; text-align:center;">
            <p style="font-size:15px; color:#333; text-align: left;">
                Dear user,<br><br>
                To complete your request, please verify your email address using the One-Time Password (OTP) below.
            </p>

            <div
                style="margin:25px 0; padding:20px; font-size:28px; letter-spacing:8px; font-weight:bold; color:#111; background:#f3f4f6; border-radius:10px;">
                {{ $otp }}
            </div>

            <p style="font-size:13px; color:#666; text-align:left;">
                This code is valid for 10 minutes. If you didn't request this verification, no further action is
                required.
            </p>
        </div>

        <div style="padding:20px; text-align:center; font-size:12px; color:#999; background:#fafafa;">
            © 2027 LibraryHub. All rights reserved.
        </div>
    </div>
</body>

</html>
