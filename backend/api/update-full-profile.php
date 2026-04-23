<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'No data received']);
    exit;
}

try {
    $usersCollection = $database->getUsersCollection();
    $objectId = new MongoDB\BSON\ObjectId($_SESSION['user_id']);
    
    $update = [
        '$set' => [
            'name' => $data['name'] ?? $_SESSION['user_name'],
            'email' => $data['email'] ?? $_SESSION['user_email'],
            'bio' => $data['bio'] ?? '',
            'birthday' => $data['birthday'] ?? null,
            'location' => $data['location'] ?? '',
            'website' => $data['website'] ?? '',
            'twitter' => $data['twitter'] ?? '',
            'instagram' => $data['instagram'] ?? '',
            'github' => $data['github'] ?? '',
            'updated_at' => new MongoDB\BSON\UTCDateTime()
        ]
    ];
    
    $bulk = new MongoDB\Driver\BulkWrite;
    $bulk->update(['_id' => $objectId], $update);
    $database->getManager()->executeBulkWrite($usersCollection, $bulk);
    
    // Update session variables
    $_SESSION['user_name'] = $data['name'] ?? $_SESSION['user_name'];
    $_SESSION['user_email'] = $data['email'] ?? $_SESSION['user_email'];
    
    echo json_encode(['success' => true, 'message' => 'Profile updated successfully']);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>