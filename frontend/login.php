<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BlogNest</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700;900&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Source Sans 3', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        nav {
            background: white;
            padding: 15px 30px;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .nav-logo {
            font-family: 'Merriweather', serif;
            font-size: 1.5rem;
            font-weight: 900;
            color: #1a202c;
            text-decoration: none;
        }
        
        .nav-logo span {
            color: #e05a2b;
        }
        
        .nav-links a {
            margin-left: 25px;
            text-decoration: none;
            color: #4a5568;
            font-weight: 600;
        }
        
        .nav-links a:hover {
            color: #e05a2b;
        }
        
        .auth-container {
            max-width: 450px;
            margin: 80px auto;
            padding: 40px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }
        
        .auth-container h1 {
            font-family: 'Merriweather', serif;
            font-size: 1.8rem;
            text-align: center;
            margin-bottom: 10px;
        }
        
        .auth-container h1 span {
            color: #e05a2b;
        }
        
        .auth-container > p {
            text-align: center;
            color: #718096;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2d3748;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.2s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #e05a2b;
            box-shadow: 0 0 0 3px rgba(224, 90, 43, 0.1);
        }
        
        .btn-auth {
            width: 100%;
            padding: 12px;
            background: #e05a2b;
            color: white;
            border: none;
            border-radius: 40px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .btn-auth:hover {
            background: #c44a1f;
            transform: translateY(-2px);
        }
        
        .btn-auth:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        
        .auth-footer {
            text-align: center;
            margin-top: 20px;
            color: #718096;
        }
        
        .auth-footer a {
            color: #e05a2b;
            text-decoration: none;
        }
        
        .auth-footer a:hover {
            text-decoration: underline;
        }
        
        .error-msg {
            background: #fed7d7;
            color: #742a2a;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: none;
            font-size: 0.9rem;
        }
        
        .success-msg {
            background: #c6f6d5;
            color: #22543d;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: none;
            font-size: 0.9rem;
        }
        
        .loading-spinner {
            display: inline-block;
            width: 18px;
            height: 18px;
            border: 2px solid white;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 0.6s linear infinite;
            margin-right: 8px;
            vertical-align: middle;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        @media (max-width: 768px) {
            .auth-container {
                margin: 40px 20px;
                padding: 30px 25px;
            }
        }
    </style>
</head>
<body>
    <nav>
        <div class="nav-container">
            <a href="index.php" class="nav-logo"><i class="fa fa-feather-alt"></i> Blog<span>Nest</span></a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            </ul>
        </div>
    </nav>

    <div class="auth-container">
        <h1>Welcome <span>Back</span></h1>
        <p>Login to your BlogNest account</p>
        
        <div id="errorMsg" class="error-msg"></div>
        <div id="successMsg" class="success-msg"></div>
        
        <form id="loginForm">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" id="email" name="email" required placeholder="your@email.com" autocomplete="email">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" id="password" name="password" required placeholder="••••••••" autocomplete="current-password">
            </div>
            <button type="submit" class="btn-auth" id="loginBtn">Login</button>
        </form>
        <div class="auth-footer">
            Don't have an account? <a href="register.php">Register here</a>
        </div>
    </div>

    <script>
        const loginForm = document.getElementById('loginForm');
        const loginBtn = document.getElementById('loginBtn');
        const errorMsg = document.getElementById('errorMsg');
        const successMsg = document.getElementById('successMsg');
        
        // Check if user is already logged in
        async function checkExistingSession() {
            try {
                const response = await fetch('../backend/api/check-session.php', {
                    credentials: 'include'
                });
                const data = await response.json();
                if (data.logged_in) {
                    window.location.href = 'dashboard.php';
                }
            } catch(e) {
                console.log('Session check failed:', e);
            }
        }
        
        checkExistingSession();
        
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            
            // Hide previous messages
            errorMsg.style.display = 'none';
            successMsg.style.display = 'none';
            
            // Validation
            if (!email || !password) {
                errorMsg.textContent = 'Please enter both email and password';
                errorMsg.style.display = 'block';
                return;
            }
            
            // Show loading state
            const originalText = loginBtn.innerHTML;
            loginBtn.innerHTML = '<span class="loading-spinner"></span> Logging in...';
            loginBtn.disabled = true;
            
            try {
                console.log('Attempting login for:', email);
                
                const response = await fetch('../backend/api/login.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    credentials: 'include',
                    body: JSON.stringify({ email, password })
                });
                
                console.log('Response status:', response.status);
                
                // Get response text first
                const responseText = await response.text();
                console.log('Raw response:', responseText);
                
                // Try to parse JSON
                let data;
                try {
                    data = JSON.parse(responseText);
                } catch (jsonError) {
                    console.error('JSON parse error:', jsonError);
                    throw new Error('Server returned invalid response. Please check PHP error logs.');
                }
                
                if (data.success) {
                    // Store user data in localStorage
                    localStorage.setItem('user', JSON.stringify(data.user));
                    
                    // Show success message
                    successMsg.textContent = 'Login successful! Redirecting...';
                    successMsg.style.display = 'block';
                    
                    // Redirect to dashboard
                    setTimeout(() => {
                        window.location.href = 'dashboard.php';
                    }, 1000);
                } else {
                    errorMsg.textContent = data.message || 'Login failed. Please check your credentials.';
                    errorMsg.style.display = 'block';
                    loginBtn.innerHTML = originalText;
                    loginBtn.disabled = false;
                }
            } catch (error) {
                console.error('Login error details:', error);
                errorMsg.innerHTML = `Connection error: ${error.message}<br><br>
                    <strong>Troubleshooting:</strong><br>
                    1. Make sure PHP server is running: <code>php -S localhost:8000</code><br>
                    2. Check if MongoDB is running: <code>mongod</code><br>
                    3. Verify API endpoint: <a href="../backend/api/login.php" target="_blank">Test API</a>`;
                errorMsg.style.display = 'block';
                loginBtn.innerHTML = originalText;
                loginBtn.disabled = false;
            }
        });
        
        // Pre-fill email for testing (remove in production)
        const urlParams = new URLSearchParams(window.location.search);
        const testEmail = urlParams.get('email');
        if (testEmail) {
            document.getElementById('email').value = testEmail;
        }
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    
    errorMsg.style.display = 'none';
    
    if (!email || !password) {
        errorMsg.textContent = 'Please enter both email and password';
        errorMsg.style.display = 'block';
        return;
    }
    
    // Clear any existing user data before login
    localStorage.removeItem('user');
    
    const originalText = loginBtn.innerHTML;
    loginBtn.innerHTML = '<span class="loading-spinner"></span> Logging in...';
    loginBtn.disabled = true;
    
    try {
        const response = await fetch('../backend/api/login.php', {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json'
            },
            credentials: 'include',
            body: JSON.stringify({ email, password })
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Store NEW user data
            localStorage.setItem('user', JSON.stringify(data.user));
            localStorage.setItem('user_role', data.user.role);
            
            // Redirect based on role
            if (data.user.role === 'admin') {
                window.location.href = '../admin/index.php';
            } else {
                window.location.href = 'dashboard.php';
            }
        } else {
            errorMsg.textContent = data.message || 'Login failed';
            errorMsg.style.display = 'block';
            loginBtn.innerHTML = originalText;
            loginBtn.disabled = false;
        }
    } catch (error) {
        console.error('Login error:', error);
        errorMsg.innerHTML = 'Connection error: ' + error.message;
        errorMsg.style.display = 'block';
        loginBtn.innerHTML = originalText;
        loginBtn.disabled = false;
    }
});
    </script>
</body>
</html>