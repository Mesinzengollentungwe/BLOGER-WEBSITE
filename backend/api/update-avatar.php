<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

try {
    $usersCollection = $database->getUsersCollection();
    $objectId = new MongoDB\BSON\ObjectId($_SESSION['user_id']);
    
    // If avatar is base64 image data
    $avatar = $data['avatar'] ?? null;
    
    if ($avatar && strpos($avatar, 'data:image') === 0) {
        // Store the base64 image
        $avatarData = $avatar;
        $avatarText = $_SESSION['user_name'] ? substr($_SESSION['user_name'], 0, 2) : 'US';
    } else {
        // Use text avatar (initials)
        $avatarData = null;
        $avatarText = $_SESSION['user_name'] ? substr($_SESSION['user_name'], 0, 2) : 'US';
    }
    
    $update = [
        '$set' => [
            'avatar' => $avatarText,
            'avatar_image' => $avatarData,
            'updated_at' => new MongoDB\BSON\UTCDateTime()
        ]
    ];
    
    $bulk = new MongoDB\Driver\BulkWrite;
    $bulk->update(['_id' => $objectId], $update);
    $database->getManager()->executeBulkWrite($usersCollection, $bulk);
    
    $_SESSION['user_avatar'] = $avatarText;
    
    echo json_encode(['success' => true, 'message' => 'Avatar updated successfully']);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
