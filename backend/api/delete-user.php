<?php
/** @noinspection PhpUndefinedClassInspection */
/** @noinspection PhpUndefinedNamespaceInspection */

session_start();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: http://localhost:8000');
header('Access-Control-Allow-Methods: POST, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Credentials: true');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

// Check if admin
$user_role = $_SESSION['user_role'] ?? 'user';
if ($user_role !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Admin access required']);
    exit;
}

if (!isset($data['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User ID required']);
    exit;
}

try {
    $usersCollection = $database->getUsersCollection();
    $objectId = new MongoDB\BSON\ObjectId($data['user_id']);
    
    // Don't allow deleting self
    $current_user_id = $_SESSION['user_id'] ?? '';
    if ($current_user_id === (string)$objectId) {
        echo json_encode(['success' => false, 'message' => 'Cannot delete your own account']);
        exit;
    }
    
    $bulk = new MongoDB\Driver\BulkWrite;
    $bulk->delete(['_id' => $objectId]);
    
    $result = $database->getManager()->executeBulkWrite($usersCollection, $bulk);
    
    if ($result->getDeletedCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'User deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'User not found']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>