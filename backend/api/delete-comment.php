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

if (!isset($data['comment_id'])) {
    echo json_encode(['success' => false, 'message' => 'Comment ID required']);
    exit;
}

try {
    $commentsCollection = $database->getCommentsCollection();
    $objectId = new MongoDB\BSON\ObjectId($data['comment_id']);
    
    $bulk = new MongoDB\Driver\BulkWrite;
    $bulk->delete(['_id' => $objectId]);
    
    $result = $database->getManager()->executeBulkWrite($commentsCollection, $bulk);
    
    if ($result->getDeletedCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Comment deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Comment not found']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>