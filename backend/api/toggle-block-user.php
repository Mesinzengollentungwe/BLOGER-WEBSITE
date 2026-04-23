<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$userId = $data['user_id'] ?? null;
$action = $data['action'] ?? null;

if (!$userId) {
    echo json_encode(['success' => false, 'message' => 'User ID required']);
    exit;
}

try {
    $usersCollection = $database->getUsersCollection();
    $objectId = new MongoDB\BSON\ObjectId($userId);
    
    $newStatus = $action === 'block' ? 'blocked' : 'active';
    
    $bulk = new MongoDB\Driver\BulkWrite;
    $bulk->update(['_id' => $objectId], ['$set' => ['status' => $newStatus]]);
    $database->getManager()->executeBulkWrite($usersCollection, $bulk);
    
    echo json_encode(['success' => true, 'message' => 'User ' . $action . 'ed']);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>