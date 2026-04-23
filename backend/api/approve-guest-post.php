<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$postId = $data['post_id'] ?? null;
$action = $data['action'] ?? null;

if (!$postId) {
    echo json_encode(['success' => false, 'message' => 'Post ID required']);
    exit;
}

try {
    $postsCollection = $database->getPostsCollection();
    $objectId = new MongoDB\BSON\ObjectId($postId);
    
    if ($action === 'approve') {
        $bulk = new MongoDB\Driver\BulkWrite;
        $bulk->update(
            ['_id' => $objectId],
            ['$set' => ['status' => 'published', 'approved_at' => new MongoDB\BSON\UTCDateTime()]]
        );
        $database->getManager()->executeBulkWrite($postsCollection, $bulk);
        echo json_encode(['success' => true, 'message' => 'Post approved and published']);
    } else if ($action === 'reject') {
        $bulk = new MongoDB\Driver\BulkWrite;
        $bulk->delete(['_id' => $objectId], ['limit' => 1]);
        $database->getManager()->executeBulkWrite($postsCollection, $bulk);
        echo json_encode(['success' => true, 'message' => 'Post rejected and deleted']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>