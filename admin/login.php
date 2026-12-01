<?php
/**
 * Ruchi Unique Fashion - Admin Login Page
 */
session_start();
if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal Login | RedValley Fashion</title>
    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary: #c9184a;
            --primary-hover: #a01a3d;
            --dark: #0f1118;
            --dark-card: #171a26;
            --border: #282d3f;
            --text-main: #f1f3f9;
            --text-muted: #9ba3b8;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at 10% 20%, #1a0812 0%, #0c0e14 90%);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            background: var(--dark-card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 40px 32px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.45);
            position: relative;
            overflow: hidden;
        }
        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #c9184a, #ff758f, #ffb703);
        }
        .brand-header {
            text-align: center;
            margin-bottom: 28px;
        }
        .brand-logo-badge {
            width: 52px;
            height: 52px;
            background: linear-gradient(135deg, #c9184a, #ff4d6d);
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.4rem;
            color: #fff;
            box-shadow: 0 8px 24px rgba(201, 24, 74, 0.35);
            margin-bottom: 12px;
        }
        .brand-header h1 {
            font-family: 'Outfit', sans-serif;
            font-size: 1.45rem;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 4px;
        }
        .brand-header p {
            font-size: 0.82rem;
            color: var(--text-muted);
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            font-size: 0.8rem;
            font-weight: 700;
            color: #d1d5db;
            margin-bottom: 6px;
        }
        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-wrap i {
            position: absolute;
            left: 14px;
            color: var(--text-muted);
            font-size: 0.95rem;
        }
        .input-wrap input {
            width: 100%;
            background: #0f1118;
            border: 1.5px solid var(--border);
            color: #fff;
            padding: 12px 14px 12px 42px;
            border-radius: 10px;
            font-size: 0.9rem;
            outline: none;
            transition: all 0.2s ease;
        }
        .input-wrap input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(201, 24, 74, 0.2);
            background: #141722;
        }
        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, #c9184a 0%, #ff4d6d 100%);
            color: #ffffff;
            border: none;
            padding: 13px;
            border-radius: 10px;
            font-weight: 800;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.25s ease;
            box-shadow: 0 6px 20px rgba(201, 24, 74, 0.35);
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(201, 24, 74, 0.5);
        }
        .demo-credentials-box {
            background: rgba(255, 183, 3, 0.08);
            border: 1px dashed rgba(255, 183, 3, 0.35);
            border-radius: 10px;
            padding: 12px;
            margin-top: 22px;
            font-size: 0.78rem;
            color: #ffd166;
        }
        .demo-credentials-box strong {
            display: block;
            margin-bottom: 4px;
            color: #ffb703;
        }
        .btn-1click {
            background: #ffb703;
            color: #111;
            border: none;
            padding: 4px 10px;
            border-radius: 6px;
            font-weight: 800;
            font-size: 0.72rem;
            cursor: pointer;
            margin-top: 6px;
        }
        .footer-back-link {
            text-align: center;
            margin-top: 20px;
        }
        .footer-back-link a {
            color: var(--text-muted);
            font-size: 0.8rem;
            text-decoration: none;
            transition: color 0.2s;
        }
        .footer-back-link a:hover {
            color: var(--primary);
        }
        .alert-error {
            background: rgba(225, 29, 72, 0.15);
            border: 1px solid rgba(225, 29, 72, 0.4);
            color: #fda4af;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 0.82rem;
            margin-bottom: 18px;
            display: none;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="brand-header">
            <div class="brand-logo-badge" style="background:transparent; box-shadow:none; padding:0; overflow:hidden;">
                <img src="../redvalley_logo.png" alt="RedValley Logo" style="width:56px; height:56px; object-fit:contain; border-radius:14px; box-shadow: 0 8px 24px rgba(201, 24, 74, 0.35);">
            </div>
            <h1>RedValley Fashion</h1>
            <p>Admin ERP & Store HQ Control Center</p>
        </div>

        <div id="loginError" class="alert-error"></div>

        <form id="adminLoginForm">
            <div class="form-group">
                <label for="username">Admin Username</label>
                <div class="input-wrap">
                    <i class="fa-solid fa-user-shield"></i>
                    <input type="text" id="username" placeholder="e.g. admin" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Security Password</label>
                <div class="input-wrap">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="password" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn-submit" id="loginBtn">
                <span>Access Admin Panel</span>
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </form>

        <div class="demo-credentials-box">
            <strong><i class="fa-solid fa-key"></i> Default XAMPP Admin Access:</strong>
            Username: <code>admin</code> | Password: <code>admin123</code>
            <br>
            <button type="button" class="btn-1click" onclick="fillDemoCredentials()">⚡ 1-Click Auto Fill</button>
        </div>

        <div class="footer-back-link">
            <a href="../"><i class="fa-solid fa-arrow-left"></i> Return to Customer Storefront</a>
        </div>
    </div>

    <script>
        function fillDemoCredentials() {
            document.getElementById('username').value = 'admin';
            document.getElementById('password').value = 'admin123';
        }

        document.getElementById('adminLoginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const btn = document.getElementById('loginBtn');
            const errBox = document.getElementById('loginError');
            errBox.style.display = 'none';

            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Authenticating...';

            try {
                const res = await fetch('../api/auth.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'login',
                        username: document.getElementById('username').value.trim(),
                        password: document.getElementById('password').value.trim()
                    })
                });

                const data = await res.json();
                if (data.success) {
                    window.location.href = 'index.php';
                } else {
                    errBox.textContent = data.message || 'Login failed. Please check credentials.';
                    errBox.style.display = 'block';
                    btn.disabled = false;
                    btn.innerHTML = '<span>Access Admin Panel</span> <i class="fa-solid fa-arrow-right"></i>';
                }
            } catch (err) {
                errBox.textContent = 'Server error. Ensure XAMPP Apache & MySQL are running.';
                errBox.style.display = 'block';
                btn.disabled = false;
                btn.innerHTML = '<span>Access Admin Panel</span> <i class="fa-solid fa-arrow-right"></i>';
            }
        });
    </script>
</body>
</html>
