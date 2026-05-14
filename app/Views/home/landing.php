<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Heartifact</title>
    <!-- Use Google Fonts (Inter) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #0a0a0a;
            --surface: rgba(22, 22, 26, 0.85);
            --border: rgba(255, 255, 255, 0.1);
            --text: #f0f0f0;
            --text-muted: #9ca3af;
            --accent: #3b82f6;
            --accent-hover: #2563eb;
            --google-btn: #ffffff;
            --google-text: #3c4043;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-dark);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* Abstract glowing background */
        .ambient-glow {
            position: fixed;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 80vw; height: 80vw;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.08) 0%, rgba(0,0,0,0) 60%);
            z-index: -1;
            pointer-events: none;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 24px 48px;
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(10px);
            z-index: 10;
        }

        .brand h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(90deg, #fff, #9ca3af);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header-actions button {
            background: transparent;
            color: var(--text);
            border: 1px solid var(--border);
            padding: 10px 20px;
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            margin-left: 12px;
        }

        .header-actions button:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        .header-actions .btn-signup {
            background: var(--text);
            color: var(--bg-dark);
            border-color: var(--text);
        }

        .header-actions .btn-signup:hover {
            background: #e5e5e5;
        }

        .main-content {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 10%;
        }

        .intro {
            flex: 1;
            max-width: 500px;
        }

        .intro h2 {
            font-size: 48px;
            line-height: 1.2;
            margin-bottom: 24px;
            font-weight: 700;
        }

        .intro p {
            font-size: 18px;
            line-height: 1.6;
            color: var(--text-muted);
            margin-bottom: 40px;
        }

        .auth-panel {
            width: 400px;
            box-sizing: border-box;
            background: var(--surface);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .auth-panel h3 {
            margin-top: 0;
            font-size: 20px;
            margin-bottom: 24px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-row {
            display: flex;
            gap: 12px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            color: var(--text-muted);
        }

        .form-group input {
            width: 100%;
            box-sizing: border-box;
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid var(--border);
            padding: 12px;
            border-radius: 8px;
            color: var(--text);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            transition: border-color 0.2s;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--accent);
        }

        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-wrapper input {
            padding-right: 40px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 0;
            font-size: 16px;
        }

        .toggle-password:hover {
            color: var(--text);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.2s;
        }

        .btn-submit:hover {
            background: var(--accent-hover);
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 24px 0;
            color: var(--text-muted);
            font-size: 13px;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid var(--border);
        }
        .divider:not(:empty)::before { margin-right: .25em; }
        .divider:not(:empty)::after { margin-left: .25em; }

        .btn-google {
            width: 100%;
            padding: 14px;
            background: var(--google-btn);
            color: var(--google-text);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: opacity 0.2s;
            text-decoration: none;
        }

        .btn-google:hover {
            opacity: 0.9;
        }

        .auth-view {
            display: none;
            animation: fadeIn 0.3s ease;
        }

        .auth-view.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <div class="ambient-glow"></div>

    <header>
        <div class="brand">
            <h1>Heartifact</h1>
        </div>
        <div class="header-actions">
            <button onclick="switchView('login')">Sign In</button>
            <button class="btn-signup" onclick="switchView('register')">Sign Up</button>
        </div>
    </header>

    <div class="main-content">
        <div class="intro">
            <h2>The Ecosystem for Creative Professionals.</h2>
            <p>Join Heartifact to seamlessly book studios, manage wholesale supply chains, or ascend to full command center management for your own enterprise.</p>
        </div>

        <div class="auth-panel">
            
            <!-- Login View -->
            <div id="view-login" class="auth-view active">
                <h3>Welcome back</h3>
                <form onsubmit="handleLogin(event)">
                    <div class="form-group">
                        <label for="login_email">Email Address</label>
                        <input type="email" id="login_email" required>
                    </div>
                    <div class="form-group">
                        <label for="login_password">Password</label>
                        <div class="password-wrapper">
                            <input type="password" id="login_password" required>
                            <button type="button" class="toggle-password" onclick="togglePasswordVisibility('login_password')">👁️</button>
                        </div>
                    </div>
                    <button type="submit" class="btn-submit">Sign In to Dashboard</button>
                </form>
                
                <div class="divider">or</div>
                <a href="/current-system/api/auth/google/redirect" class="btn-google">
                    <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                    Continue with Google
                </a>
            </div>

            <!-- Register View -->
            <div id="view-register" class="auth-view">
                <h3>Create an account</h3>
                <form onsubmit="handleRegister(event)">
                    <div class="form-row">
                        <div class="form-group" style="flex: 1;">
                            <label for="reg_first_name">First Name</label>
                            <input type="text" id="reg_first_name" required>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label for="reg_last_name">Last Name</label>
                            <input type="text" id="reg_last_name" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="reg_email">Email Address</label>
                        <input type="email" id="reg_email" required>
                    </div>
                    <div class="form-group">
                        <label for="reg_password">Password</label>
                        <div class="password-wrapper">
                            <input type="password" id="reg_password" required>
                            <button type="button" class="toggle-password" onclick="togglePasswordVisibility('reg_password')">👁️</button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="reg_confirm_password">Confirm Password</label>
                        <div class="password-wrapper">
                            <input type="password" id="reg_confirm_password" required>
                            <button type="button" class="toggle-password" onclick="togglePasswordVisibility('reg_confirm_password')">👁️</button>
                        </div>
                    </div>
                    <button type="submit" class="btn-submit">Create Account</button>
                </form>
                
                <div class="divider">or</div>
                
                <a href="/current-system/api/auth/google/redirect" class="btn-google">
                    <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                    Sign up with Google
                </a>
            </div>

        </div>
    </div>

    <script>
        function switchView(view) {
            document.querySelectorAll('.auth-view').forEach(v => v.classList.remove('active'));
            document.getElementById('view-' + view).classList.add('active');
        }

        function togglePasswordVisibility(inputId) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
            } else {
                input.type = 'password';
            }
        }

        function handleLogin(e) {
            e.preventDefault();
            const payload = {
                email: document.getElementById('login_email').value,
                password: document.getElementById('login_password').value
            };
            
            fetch('/current-system/api/auth/login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            }).then(res => res.json()).then(data => {
                if(data.status === 'success') {
                    window.location.href = data.redirect;
                } else {
                    alert(data.message);
                }
            }).catch(err => {
                console.error(err);
                alert("An error occurred during login.");
            });
        }

        function handleRegister(e) {
            e.preventDefault();
            const password = document.getElementById('reg_password').value;
            const confirmPassword = document.getElementById('reg_confirm_password').value;
            
            const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;
            if (!regex.test(password)) {
                alert("Strict Security Requirement: Password must be at least 8 characters long, contain at least one uppercase letter, one lowercase letter, one number, and one special character.");
                return;
            }
            if (password !== confirmPassword) {
                alert("Passwords do not match. Please re-enter.");
                return;
            }
            
            const payload = {
                first_name: document.getElementById('reg_first_name').value,
                last_name: document.getElementById('reg_last_name').value,
                email: document.getElementById('reg_email').value,
                password: password
            };

            fetch('/current-system/api/auth/register', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            }).then(res => res.json()).then(data => {
                if(data.status === 'success') {
                    alert(data.message);
                    switchView('login');
                } else {
                    alert(data.message);
                }
            }).catch(err => {
                console.error(err);
                alert("An error occurred during registration.");
            });
        }
        window.onerror = function(msg, url, lineNo, columnNo, error) {
            alert('JS Error: ' + msg + '\nLine: ' + lineNo);
            return false;
        };
    </script>
</body>
</html>
