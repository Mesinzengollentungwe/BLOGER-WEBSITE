<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);
$postId = $data['post_id'] ?? null;

if (!$postId) {
    echo json_encode(['success' => false, 'message' => 'Post ID required']);
    exit;
}

try {
    $postsCollection = $database->getPostsCollection();
    $objectId = new MongoDB\BSON\ObjectId($postId);
    
    $bulk = new MongoDB\Driver\BulkWrite;
    $bulk->update(
        ['_id' => $objectId],
        ['$inc' => ['shares' => 1]]
    );
    $database->getManager()->executeBulkWrite($postsCollection, $bulk);
    
    echo json_encode(['success' => true, 'message' => 'Share recorded!']);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>