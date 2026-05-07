<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Stadium Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', system-ui, sans-serif;
            padding: 20px;
        }
        .login-card {
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 24px;
            padding: 45px 35px;
            width: 100%;
            max-width: 430px;
            box-shadow: 0 30px 70px rgba(0,0,0,0.5);
            animation: slideUp 0.5s ease;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .login-card .icon-circle {
            width: 90px;
            height: 90px;
            background: rgba(255,215,0,0.15);
            border: 3px solid rgba(255,215,0,0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 2.5rem;
            color: #ffd700;
        }
        .login-card h2 {
            color: white;
            text-align: center;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .login-card .subtitle {
            color: #aaa;
            text-align: center;
            margin-bottom: 30px;
            font-size: 0.9rem;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            color: #ccc;
            font-weight: 600;
            font-size: 0.85rem;
            margin-bottom: 6px;
            display: block;
        }
        .input-wrapper {
            position: relative;
        }
        .input-wrapper i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
            z-index: 1;
            font-size: 1.1rem;
        }
        .input-wrapper input {
            width: 100%;
            padding: 14px 14px 14px 45px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 12px;
            color: white;
            font-size: 1rem;
            transition: 0.3s;
        }
        .input-wrapper input:focus {
            outline: none;
            border-color: #ffd700;
            background: rgba(255,255,255,0.08);
            box-shadow: 0 0 25px rgba(255,215,0,0.12);
        }
        .input-wrapper input::placeholder {
            color: #666;
        }
        .btn-login {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #ffd700, #ffb300);
            color: #000;
            font-weight: 700;
            font-size: 1.1rem;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.3s;
            letter-spacing: 0.5px;
            margin-top: 10px;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #ffec4d, #ffc107);
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(255,215,0,0.35);
        }
        .btn-login:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        .alert {
            border-radius: 10px;
            padding: 12px 15px;
            margin-bottom: 20px;
            display: none;
            font-size: 0.9rem;
            font-weight: 500;
        }
        .alert-danger {
            background: rgba(220,53,69,0.2);
            border: 1px solid rgba(220,53,69,0.4);
            color: #ff6b6b;
        }
        .alert-success {
            background: rgba(25,135,84,0.2);
            border: 1px solid rgba(25,135,84,0.4);
            color: #4ade80;
        }
        .spinner {
            width: 20px;
            height: 20px;
            border: 2px solid #000;
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
            display: inline-block;
            margin-right: 8px;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .credential-hint {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 0.8rem;
        }
        .credential-hint strong {
            color: #ffd700;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="icon-circle">
        <i class="bi bi-shield-lock-fill"></i>
    </div>
    <h2>Admin Login</h2>
    <p class="subtitle">Stadium Booking Management</p>
    
    <!-- Error Alert -->
    <div class="alert alert-danger" id="errorAlert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <span id="errorMessage"></span>
    </div>
    
    <!-- Success Alert -->
    <div class="alert alert-success" id="successAlert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <span id="successMessage"></span>
    </div>
    
    <form id="loginForm" autocomplete="off">
        <div class="form-group">
            <label>Username</label>
            <div class="input-wrapper">
                <i class="bi bi-person-fill"></i>
                <input type="text" id="username" placeholder="Enter username" required autocomplete="off">
            </div>
        </div>
        
        <div class="form-group">
            <label>Password</label>
            <div class="input-wrapper">
                <i class="bi bi-lock-fill"></i>
                <input type="password" id="password" placeholder="Enter password" required autocomplete="off">
            </div>
        </div>
        
        <button type="submit" class="btn-login" id="loginBtn">
            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
        </button>
    </form>
    
    <p class="credential-hint">
        Demo: <strong onclick="fillDemo()">admin</strong> / <strong onclick="fillDemo()">admin123</strong>
    </p>
</div>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
    // API Base URL - Change this to your PHP server path
    const API_BASE = '/api';
    
    // Fill demo credentials
    function fillDemo() {
        document.getElementById('username').value = 'admin';
        document.getElementById('password').value = 'admin123';
    }
    
    // Show error
    function showError(message) {
        const alert = document.getElementById('errorAlert');
        document.getElementById('errorMessage').textContent = message;
        alert.style.display = 'block';
        document.getElementById('successAlert').style.display = 'none';
        
        setTimeout(() => { alert.style.display = 'none'; }, 5000);
    }
    
    // Show success
    function showSuccess(message) {
        const alert = document.getElementById('successAlert');
        document.getElementById('successMessage').textContent = message;
        alert.style.display = 'block';
        document.getElementById('errorAlert').style.display = 'none';
    }
    
    // Login Form Submit
    document.getElementById('loginForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const username = document.getElementById('username').value.trim();
        const password = document.getElementById('password').value.trim();
        const loginBtn = document.getElementById('loginBtn');
        
        // Validation
        if (!username || !password) {
            showError('Please enter both username and password');
            return;
        }
        
        // Show loading
        loginBtn.disabled = true;
        loginBtn.innerHTML = '<span class="spinner"></span> Authenticating...';
        
        try {
            const response = await axios.post(`${API_BASE}/login.php`, {
                username: username,
                password: password
            }, {
                headers: {
                    'Content-Type': 'application/json'
                }
            });
            
            const data = response.data;
            
            if (data.success) {
                // Store token & user info
                localStorage.setItem('adminToken', data.token);
                localStorage.setItem('adminUser', JSON.stringify(data.user));
                
                showSuccess('Login successful! Redirecting...');
                
                // Redirect to dashboard
                setTimeout(() => {
                    window.location.href = 'dashboard.html';
                }, 1000);
            } else {
                showError(data.message || 'Login failed');
                loginBtn.disabled = false;
                loginBtn.innerHTML = '<i class="bi bi-box-arrow-in-right me-2"></i>Sign In';
            }
            
        } catch (error) {
            console.error('Login error:', error);
            
            if (error.response) {
                // Server responded with error
                showError(error.response.data.message || 'Invalid credentials');
            } else if (error.request) {
                // No response
                showError('Cannot connect to server. Check if PHP server is running.');
            } else {
                showError('An error occurred. Please try again.');
            }
            
            loginBtn.disabled = false;
            loginBtn.innerHTML = '<i class="bi bi-box-arrow-in-right me-2"></i>Sign In';
        }
    });
    
    // Check if already logged in
    document.addEventListener('DOMContentLoaded', function() {
        const token = localStorage.getItem('adminToken');
        if (token) {
            // Optional: Verify token with server
            // For now, just redirect
            // window.location.href = 'dashboard.html';
        }
    });
</script>

</body>
</html>