<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - BlogNest</title>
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
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.2s;
            font-family: inherit;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #e05a2b;
            box-shadow: 0 0 0 3px rgba(224, 90, 43, 0.1);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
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
        
        .error-msg {
            background: #fed7d7;
            color: #742a2a;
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
        <h1>Join <span>BlogNest</span></h1>
        <p>Start your writing journey today</p>
        
        <div id="errorMsg" class="error-msg"></div>
        
        <form id="registerForm">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" id="name" required placeholder="John Doe" autocomplete="name">
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" id="email" required placeholder="your@email.com" autocomplete="email">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" id="password" required placeholder="••••••••" autocomplete="new-password">
            </div>
            <div class="form-group">
                <label>Bio (optional)</label>
                <textarea id="bio" placeholder="Tell us about yourself..."></textarea>
            </div>
            <button type="submit" class="btn-auth" id="registerBtn">Create Account</button>
        </form>
        <div class="auth-footer">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>

    <script>
        const registerForm = document.getElementById('registerForm');
        const registerBtn = document.getElementById('registerBtn');
        const errorMsg = document.getElementById('errorMsg');
        
        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            const bio = document.getElementById('bio').value.trim();
            
            errorMsg.style.display = 'none';
            
            // Validation
            if (!name || !email || !password) {
                errorMsg.textContent = 'Please fill in all required fields';
                errorMsg.style.display = 'block';
                return;
            }
            
            if (password.length < 6) {
                errorMsg.textContent = 'Password must be at least 6 characters';
                errorMsg.style.display = 'block';
                return;
            }
            
            if (!email.includes('@') || !email.includes('.')) {
                errorMsg.textContent = 'Please enter a valid email address';
                errorMsg.style.display = 'block';
                return;
            }
            
            // Show loading
            const originalText = registerBtn.innerHTML;
            registerBtn.innerHTML = '<span class="loading-spinner"></span> Creating account...';
            registerBtn.disabled = true;
            
            try {
                const response = await fetch('../backend/api/register.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ name, email, password, bio })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    alert('Registration successful! Please login.');
                    window.location.href = 'login.php';
                } else {
                    errorMsg.textContent = data.message || 'Registration failed. Please try again.';
                    errorMsg.style.display = 'block';
                    registerBtn.innerHTML = originalText;
                    registerBtn.disabled = false;
                }
            } catch (error) {
                console.error('Registration error:', error);
                errorMsg.textContent = 'Connection error. Make sure server is running.';
                errorMsg.style.display = 'block';
                registerBtn.innerHTML = originalText;
                registerBtn.disabled = false;
            }
        });
    </script>
</body>
</html>