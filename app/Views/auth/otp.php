<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Verification | Heartifact</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
            background-color: #0a0a0a;
            color: #f0f0f0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .otp-container {
            background: rgba(22, 22, 26, 0.85);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 40px;
            text-align: center;
            width: 100%;
            max-width: 400px;
        }

        h2 { margin-top: 0; font-size: 22px; }
        p { color: #9ca3af; font-size: 14px; margin-bottom: 30px; line-height: 1.5; }

        .otp-inputs {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-bottom: 30px;
        }

        .otp-inputs input {
            width: 48px;
            height: 56px;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            color: white;
            font-size: 24px;
            text-align: center;
            font-family: 'Inter', sans-serif;
        }

        .otp-inputs input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
        }

        button {
            width: 100%;
            padding: 14px;
            background: #3b82f6;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: background 0.2s;
        }

        button:hover {
            background: #2563eb;
        }
    </style>
</head>
<body>

    <div class="otp-container">
        <h2>Two-Step Verification</h2>
        <p>To secure your account, we've sent a 6-digit One Time Password (OTP) to your registered email address.</p>

        <form id="otpForm" onsubmit="verifyOTP(event)">
            <div style="margin-bottom: 24px;">
                <input type="text" id="otp_code" required maxlength="6" pattern="\d{6}" placeholder="------" 
                       style="width: 100%; height: 50px; text-align: center; font-size: 24px; letter-spacing: 10px; background: rgba(0,0,0,0.3); border: 1px solid #333; color: white; border-radius: 8px;">
            </div>
            
            <button type="submit">Verify & Enter Homepage</button>
        </form>
        
        <p style="margin-top: 20px; font-size: 13px;">
            Didn't receive the code? <a href="#" style="color: #3b82f6; text-decoration: none;">Resend OTP</a>
        </p>
    </div>

    <script>
        async function verifyOTP(e) {
            e.preventDefault();
            const code = document.getElementById('otp_code').value;
            
            try {
                const response = await fetch('/current-system/api/auth/verify-otp', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ otp: code })
                });
                
                const data = await response.json();
                if(data.status === 'success') {
                    alert("OTP Verified Successfully! Initializing your Heartifact Hub...");
                    window.location.href = data.redirect;
                } else {
                    alert("Error: " + data.message);
                }
            } catch(err) {
                alert("Server connection failed.");
            }
        }
    </script>
</body>
</html>
