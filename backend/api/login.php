<?php
/** @noinspection PhpUndefinedClassInspection */
/** @noinspection PhpUndefinedNamespaceInspection */

// Start session and clear previous data
session_start();
session_regenerate_id(true); // Prevent session fixation

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: http://localhost:8000');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Credentials: true');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Only POST requests allowed']);
    exit();
}

require_once '../config/database.php';

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid JSON input']);
    exit;
}

if (!isset($data['email']) || !isset($data['password'])) {
    echo json_encode(['success' => false, 'message' => 'Email and password required']);
    exit;
}

$email = trim($data['email']);
$password = $data['password'];

try {
    $usersCollection = $database->getUsersCollection();
    
    // Find user by email
    $query = new MongoDB\Driver\Query(['email' => $email]);
    $cursor = $database->getManager()->executeQuery($usersCollection, $query);
    $users = iterator_to_array($cursor);
    
    if (count($users) == 0) {
        echo json_encode(['success' => false, 'message' => 'User not found']);
        exit;
    }
    
    $user = $users[0];
    
    // Verify password
    if (!password_verify($password, $user->password)) {
        echo json_encode(['success' => false, 'message' => 'Invalid password']);
        exit;
    }
    
    // Check if user is blocked
    if (isset($user->status) && $user->status === 'blocked') {
        echo json_encode(['success' => false, 'message' => 'Your account has been blocked. Contact admin.']);
        exit;
    }
    
    // Clear previous session data completely
    $_SESSION = array();
    
    // Set new session data for THIS user
    $_SESSION['user_id'] = (string)$user->_id;
    $_SESSION['user_name'] = $user->name;
    $_SESSION['user_email'] = $user->email;
    $_SESSION['user_avatar'] = $user->avatar ?? substr($user->name, 0, 2);
    $_SESSION['user_role'] = $user->role ?? 'writer';
    $_SESSION['user_bio'] = $user->bio ?? '';
    $_SESSION['login_time'] = time();
    
    error_log("User logged in: " . $user->name . " (ID: " . $_SESSION['user_id'] . ") - Role: " . $_SESSION['user_role']);
    
    echo json_encode([
        'success' => true,
        'message' => 'Login successful',
        'user' => [
            'id' => (string)$user->_id,
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $user->avatar ?? substr($user->name, 0, 2),
            'bio' => $user->bio ?? '',
            'role' => $user->role ?? 'writer'
        ]
    ]);
    
} catch (Exception $e) {
    error_log("Login error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>