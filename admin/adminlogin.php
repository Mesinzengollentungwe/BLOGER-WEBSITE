<?php
session_start();

// Check if already logged in as admin
if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
    header('Location: index.php');
    exit;
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: adminlogin.php');
    exit;
}

// Handle login form submission
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password';
    } else {
        // Include database connection
        require_once '../backend/config/database.php';
        
        try {
            $usersCollection = $database->getUsersCollection();
            $query = new MongoDB\Driver\Query(['email' => $email]);
            $cursor = $database->getManager()->executeQuery($usersCollection, $query);
            $users = iterator_to_array($cursor);
            
            if (count($users) > 0) {
                $user = $users[0];
                
                // Verify password
                if (password_verify($password, $user->password)) {
                    // Check if user is admin
                    if (isset($user->role) && $user->role === 'admin') {
                        $_SESSION['user_id'] = (string)$user->_id;
                        $_SESSION['user_name'] = $user->name;
                        $_SESSION['user_email'] = $user->email;
                        $_SESSION['user_avatar'] = $user->avatar ?? substr($user->name, 0, 2);
                        $_SESSION['user_role'] = 'admin';
                        
                        header('Location: index.php');
                        exit;
                    } else {
                        $error = 'You do not have admin privileges';
                    }
                } else {
                    $error = 'Invalid password';
                }
            } else {
                $error = 'User not found';
            }
        } catch (Exception $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - BlogNest</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .admin-login-container {
            max-width: 450px;
            width: 90%;
            margin: 20px;
        }

        .login-card {
            background: white;
            border-radius: 30px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header .admin-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #e05a2b, #f7a05a);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 15px;
            color: white;
        }

        .login-header h1 {
            font-family: 'Merriweather', serif;
            font-size: 1.8rem;
            color: #1a202c;
        }

        .login-header h1 span {
            color: #e05a2b;
        }

        .login-header p {
            color: #718096;
            margin-top: 5px;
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

        .btn-login {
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
            margin-top: 10px;
        }

        .btn-login:hover {
            background: #c44a1f;
            transform: translateY(-2px);
        }

        .error-msg {
            background: #fed7d7;
            color: #742a2a;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            text-align: center;
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: #718096;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .back-link a:hover {
            color: #e05a2b;
        }
    </style>
</head>
<body>
    <div class="admin-login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="admin-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h1>Admin <span>Login</span></h1>
                <p>Enter your credentials to access the admin panel</p>
            </div>

            <?php if ($error): ?>
                <div class="error-msg">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email Address</label>
                    <input type="email" name="email" required placeholder="admin@blognest.com" autocomplete="email">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" required placeholder="Enter your password" autocomplete="current-password">
                </div>
                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Login to Admin Panel
                </button>
            </form>
            <div class="back-link">
                <a href="../frontend/index.php">
                    <i class="fas fa-arrow-left"></i> Back to Website
                </a>
            </div>
        </div>
    </div>
</body>
</html>