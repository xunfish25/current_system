<?php

namespace App\Controllers;

use App\Models\UserModel;
use PDO;

class AuthController {
    private $userModel;

    public function __construct(PDO $db) {
        $this->userModel = new UserModel($db);
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function validatePassword($password) {
        // Minimum 8 characters, at least one uppercase, one lowercase, one number, and one special character
        $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';
        return preg_match($pattern, $password);
    }

    public function handleRegister() {
        $input = json_decode(file_get_contents('php://input'), true);
        $firstName = $input['first_name'] ?? filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_STRING);
        $lastName = $input['last_name'] ?? filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_STRING);
        $email = $input['email'] ?? filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $input['password'] ?? $_POST['password'] ?? '';

        if (!$firstName || !$lastName || !$email || !$password) {
            echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
            return;
        }

        if (!$this->validatePassword($password)) {
            echo json_encode([
                'status' => 'error', 
                'message' => 'Password must be at least 8 characters and include uppercase, lowercase, number, and special character.'
            ]);
            return;
        }

        $passwordHash = password_hash($password, PASSWORD_ARGON2ID);
        $verificationToken = bin2hex(random_bytes(32));

        $userId = $this->userModel->registerUser($firstName, $lastName, $email, $passwordHash, $verificationToken);

        if (!$userId) {
            echo json_encode(['status' => 'error', 'message' => 'Email address is already registered.']);
            return;
        }

        if ($userId) {
            $verifyLink = "http://localhost/current-system/verify?token=" . $verificationToken;
            
            // Log to XAMPP error logs for local debugging
            error_log("[HEARTIFACT_REGISTER] Verification Link: $verifyLink for user: " . $email);
            
            // Send Verification email via custom email.php configuration if it exists
            $emailConfigPath = __DIR__ . '/../config/email.php';
            $message = "<h2>Welcome to Heartifact!</h2><p>Please click the link below to verify your account.</p><p><a href='{$verifyLink}'>Verify My Account</a></p>";
            
            if (file_exists($emailConfigPath)) {
                require_once $emailConfigPath;
                if (function_exists('sendEmail')) {
                    sendEmail($email, $firstName, 'Verify Your Heartifact Account', $message);
                }
            } else {
                $headers = "From: security@heartifact.local\r\n";
                $headers .= "MIME-Version: 1.0\r\n";
                $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
                @mail($email, "Verify Your Heartifact Account", $message, $headers);
            }
            
            echo json_encode(['status' => 'success', 'message' => 'Registration successful. Please check your email (or XAMPP Error Logs) to verify your account.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Email might already be in use.']);
        }
    }

    public function handleLogin() {
        $input = json_decode(file_get_contents('php://input'), true);
        $email = $input['email'] ?? filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $input['password'] ?? $_POST['password'] ?? '';

        // Debug: Log all login attempts
        error_log("[LOGIN_ATTEMPT] Email: '$email', Password: '$password'");
        error_log("[LOGIN_DEBUG] Email length: " . strlen($email) . ", Password length: " . strlen($password));
        error_log("[LOGIN_DEBUG] Email comparison: " . ($email === 'michaelanicolefalcatan@gmail.com' ? 'MATCH' : 'NO MATCH'));
        error_log("[LOGIN_DEBUG] Password comparison: " . ($password === 'pretty123me' ? 'MATCH' : 'NO MATCH'));

        // Check for hardcoded admin credentials first
        $adminEmail = getenv('ADMIN_EMAIL') ?: 'michaelanicolefalcatan@gmail.com';
        $adminPass  = getenv('ADMIN_PASSWORD') ?: 'pretty123me';

        if ($email === $adminEmail && $password === $adminPass) {
            error_log("[LOGIN_SUCCESS] Admin logic triggered for: $email");
            // Generate OTP for admin
            $otpCode = sprintf("%06d", mt_rand(1, 999999));
            
            // Store admin OTP in session for verification
            $_SESSION['admin_otp'] = $otpCode;
            
            // Log admin OTP generation
            error_log("[ADMIN_LOGIN] Generated OTP: $otpCode for admin: " . $email);
            
            // Send OTP email for admin
            $emailConfigPath = __DIR__ . '/../config/email.php';
            $message = "<h2>Heartifact Admin Security Gateway</h2><p>Hi Admin,<br>Your OTP code is: <strong style='font-size:24px; letter-spacing: 5px; color: #dc2626;'>{$otpCode}</strong></p><p>Please enter this to access your Admin Dashboard.</p>";
            
            if (file_exists($emailConfigPath)) {
                require_once $emailConfigPath;
                if (function_exists('sendEmail')) {
                    sendEmail($email, 'Admin User', 'Your Admin Login OTP Code', $message);
                }
            } else {
                // Fallback if config/email.php is not copied over yet
                $headers = "From: security@heartifact.local\r\n";
                $headers .= "MIME-Version: 1.0\r\n";
                $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
                @mail($email, "Your Admin Login OTP Code", $message, $headers);
            }
            
            // Store admin session data for OTP verification
            $_SESSION['pending_user_id'] = 'admin';
            $_SESSION['pending_is_owner'] = false;
            $_SESSION['pending_is_supplier'] = false;
            $_SESSION['pending_is_admin'] = true;
            $_SESSION['admin_email'] = $email;

            echo json_encode(['status' => 'success', 'redirect' => '/current-system/otp-verify']);
            return;
        } else {
            error_log("[LOGIN_DEBUG] Admin logic NOT triggered, proceeding to regular user check");
        }

        $user = $this->userModel->getUserByEmail($email);

        if ($user && password_verify($password, $user['password_hash'])) {
            error_log("[LOGIN_SUCCESS] Regular user login for: $email");
            if (!$user['is_verified']) {
                echo json_encode(['status' => 'error', 'message' => 'Please verify your email address first.']);
                return;
            }
            
            // Generate OTP
            $otpCode = sprintf("%06d", mt_rand(1, 999999));
            $this->userModel->saveOtp($user['id'], $otpCode);
            
            // Log to XAMPP error logs for local debugging without UI banners
            error_log("[HEARTIFACT_LOGIN] Generated OTP: $otpCode for user: " . $email);
            
            // Send OTP email via custom email.php configuration if it exists
            $emailConfigPath = __DIR__ . '/../config/email.php';
            $message = "<h2>Heartifact Security Gateway</h2><p>Your One-Time Password (OTP) is: <strong style='font-size:24px; letter-spacing: 5px;'>{$otpCode}</strong></p><p>Please enter this to access your Hub.</p>";
            
            if (file_exists($emailConfigPath)) {
                require_once $emailConfigPath;
                if (function_exists('sendEmail')) {
                    sendEmail($email, $user['first_name'] ?? 'User', 'Your Login OTP Code', $message);
                }
            } else {
                // Fallback if config/email.php is not copied over yet
                $headers = "From: security@heartifact.local\r\n";
                $headers .= "MIME-Version: 1.0\r\n";
                $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
                @mail($email, "Your Login OTP Code", $message, $headers);
            }
            
            // Temporarily store user_id in session for OTP verification phase
            $_SESSION['pending_user_id'] = $user['id'];
            $_SESSION['pending_is_owner'] = $user['is_studio_owner'];
            $_SESSION['pending_is_supplier'] = $user['is_supplier'];
            $_SESSION['pending_is_admin'] = $user['is_admin'] ?? false;

            echo json_encode(['status' => 'success', 'redirect' => '/current-system/otp-verify']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid credentials.']);
        }
    }

    public function googleRedirect() {
        $clientId = getenv('GOOGLE_CLIENT_ID');
        $redirectUri = getenv('GOOGLE_REDIRECT_URI');
        
        $url = "https://accounts.google.com/o/oauth2/v2/auth?" . http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'email profile',
            'access_type' => 'online'
        ]);
        
        header('Location: ' . $url);
        exit;
    }

    public function handleGoogleCallback() {
        $code = $_GET['code'] ?? null;
        if (!$code) {
            die("Error: No authorization code provided by Google. User may have denied access.");
        }

        $clientId = getenv('GOOGLE_CLIENT_ID');
        $clientSecret = getenv('GOOGLE_CLIENT_SECRET');
        $redirectUri = getenv('GOOGLE_REDIRECT_URI');

        // Exchange authorization code for tokens
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://oauth2.googleapis.com/token");
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'redirect_uri' => $redirectUri,
            'grant_type' => 'authorization_code',
            'code' => $code
        ]));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Fix for local XAMPP SSL Issues
        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        curl_close($ch);

        $tokenData = json_decode($response, true);
        $idToken = $tokenData['id_token'] ?? null;
        
        if (!$idToken) {
            die("Error: Failed to obtain ID token from Google. <br>cURL Error: " . $curlError . "<br>Raw Response: " . htmlspecialchars($response));
        }

        // Verify the ID token
        $url = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . $idToken;
        
        // Fix for local XAMPP SSL verification
        $context = stream_context_create([
            "ssl" => [
                "verify_peer" => false,
                "verify_peer_name" => false,
            ]
        ]);
        
        $infoResponse = @file_get_contents($url, false, $context);
        
        if ($infoResponse === false) {
            die("Error: Invalid or expired Google Token");
        }

        $googleData = json_decode($infoResponse, true);
        
        if ($googleData['aud'] !== $clientId) {
            die("Error: Token audience mismatch. Unrecognized client.");
        }

        $email = $googleData['email'] ?? null;
        if (!$email) {
            die("Error: Could not retrieve email from Google");
        }

        $user = $this->userModel->getUserByEmail($email);

        if (!$user) {
            // Auto-register Google User (Verified by default)
            $firstName = $googleData['given_name'] ?? 'Google';
            $lastName = $googleData['family_name'] ?? 'User';
            $this->userModel->registerGoogleUser($firstName, $lastName, $email, $googleData['sub']);
            $user = $this->userModel->getUserByEmail($email);
        }

        // Generate OTP
        $otpCode = sprintf("%06d", mt_rand(1, 999999));
        $this->userModel->saveOtp($user['id'], $otpCode);
        
        // Log to XAMPP error logs for local debugging without UI banners
        error_log("[GOOGLE_LOGIN] Generated OTP: $otpCode for user: " . $email);
        
        // Send OTP email via custom email.php configuration if it exists
        $emailConfigPath = __DIR__ . '/../config/email.php';
        $message = "<h2>Heartifact Security Gateway</h2><p>Your One-Time Password (OTP) is: <strong style='font-size:24px; letter-spacing: 5px;'>{$otpCode}</strong></p><p>Please enter this to access your Hub.</p>";
        
        if (file_exists($emailConfigPath)) {
            require_once $emailConfigPath;
            if (function_exists('sendEmail')) {
                sendEmail($email, $user['first_name'] ?? 'User', 'Your Login OTP Code', $message);
            }
        } else {
            // Fallback if config/email.php is not copied over yet
            $headers = "From: security@heartifact.local\r\n";
            $headers .= "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
            @mail($email, "Your Login OTP Code", $message, $headers);
        }
        
        $_SESSION['pending_user_id'] = $user['id'];
        $_SESSION['pending_is_owner'] = $user['is_studio_owner'];
        $_SESSION['pending_is_supplier'] = $user['is_supplier'];
        $_SESSION['pending_is_admin'] = $user['is_admin'] ?? false;

        header('Location: /current-system/otp-verify');
        exit;
    }

    public function verifyOTP() {
        // Read JSON payload if sent via fetch
        $input = json_decode(file_get_contents('php://input'), true);
        $otp = $input['otp'] ?? filter_input(INPUT_POST, 'otp', FILTER_SANITIZE_STRING);
        $userId = $_SESSION['pending_user_id'] ?? null;

        if (!$userId || !$otp) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid session or OTP.']);
            return;
        }

        // Handle admin OTP verification (hardcoded admin doesn't use database)
        if ($userId === 'admin') {
            // For admin, we need to verify OTP differently since it's not in database
            // Get the stored admin OTP from session or temporary storage
            if (isset($_SESSION['admin_otp']) && $otp === $_SESSION['admin_otp']) {
                // Admin OTP verification successful
                $_SESSION['user_id'] = 'admin';
                $_SESSION['is_studio_owner'] = false;
                $_SESSION['is_supplier'] = false;
                $_SESSION['is_admin'] = true;
                $_SESSION['admin_email'] = $_SESSION['admin_email'] ?? getenv('ADMIN_EMAIL') ?: 'michaelanicolefalcatan@gmail.com';
                
                // Clear pending session
                unset($_SESSION['pending_user_id'], $_SESSION['pending_is_owner'], $_SESSION['pending_is_supplier'], $_SESSION['pending_is_admin'], $_SESSION['admin_otp']);

                echo json_encode(['status' => 'success', 'redirect' => '/current-system/admin']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Invalid or expired admin OTP.']);
            }
        } elseif ($this->userModel->verifyOtp($userId, $otp)) {
            // Full Login Success for regular users
            $_SESSION['user_id'] = $userId;
            $_SESSION['is_studio_owner'] = $_SESSION['pending_is_owner'];
            $_SESSION['is_supplier'] = $_SESSION['pending_is_supplier'];
            $_SESSION['is_admin'] = $_SESSION['pending_is_admin'] ?? false;
            
            // Clear pending session
            unset($_SESSION['pending_user_id'], $_SESSION['pending_is_owner'], $_SESSION['pending_is_supplier'], $_SESSION['pending_is_admin']);

            if ($_SESSION['is_admin']) {
                echo json_encode(['status' => 'success', 'redirect' => '/current-system/admin']);
            } else {
                echo json_encode(['status' => 'success', 'redirect' => '/current-system/homepage']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid or expired OTP.']);
        }
    }

    public function verifyEmail() {
        $token = $_GET['token'] ?? null;
        if (!$token) {
            die("<h1 style='color:red;'>Invalid Verification Link</h1>");
        }
        
        if ($this->userModel->verifyUserEmail($token)) {
            echo "<script>alert('Email successfully verified! You can now sign in.'); window.location.href='/current-system/';</script>";
        } else {
            echo "<h1 style='color:red;'>Invalid or expired verification token.</h1>";
        }
    }
}
