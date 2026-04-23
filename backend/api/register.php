<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['name']) || !isset($data['email']) || !isset($data['password'])) {
    echo json_encode(['success' => false, 'message' => 'Missing fields: name, email, password required']);
    exit;
}

try {
    $usersCollection = $database->getUsersCollection();
    
    // Check if user exists
    $existing = $database->findOne($usersCollection, ['email' => $data['email']]);
    if ($existing) {
        echo json_encode(['success' => false, 'message' => 'Email already exists']);
        exit;
    }
    
    $hashed = password_hash($data['password'], PASSWORD_DEFAULT);
    $initials = strtoupper(substr($data['name'], 0, 2));
    
    $user = [
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => $hashed,
        'avatar' => $initials,
'bio' => $data['bio'] ?? '',
        'role' => $data['role'] ?? 'user',
        'created_at' => new MongoDB\BSON\UTCDateTime(),
        'stats' => ['posts' => 0, 'followers' => 0, 'following' => 0, 'total_views' => 0]
    ];
    
    $result = $database->insertOne($usersCollection, $user);
    
    echo json_encode([
        'success' => true, 
        'message' => 'User registered successfully',
        'user_id' => (string)$result
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
