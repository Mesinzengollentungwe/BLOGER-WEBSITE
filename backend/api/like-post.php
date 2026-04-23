<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);
$postId = $data['post_id'] ?? null;
$userId = $data['user_id'] ?? 'guest';

if (!$postId) {
    echo json_encode(['success' => false, 'message' => 'Post ID required']);
    exit;
}

try {
    $postsCollection = $database->getPostsCollection();
    $likesCollection = $database->getLikesCollection();
    
    $objectId = new MongoDB\BSON\ObjectId($postId);
    
    $filter = ['post_id' => $objectId, 'user_id' => $userId];
    $existing = $database->findOne($likesCollection, $filter);
    
    if ($existing) {
        $bulk = new MongoDB\Driver\BulkWrite;
        $bulk->delete(['post_id' => $objectId, 'user_id' => $userId], ['limit' => 1]);
        $database->getManager()->executeBulkWrite($likesCollection, $bulk);
        
        $bulk2 = new MongoDB\Driver\BulkWrite;
        $bulk2->update(['_id' => $objectId], ['$inc' => ['likes' => -1]]);
        $database->getManager()->executeBulkWrite($postsCollection, $bulk2);
        
        echo json_encode(['success' => true, 'action' => 'unliked', 'message' => 'Post unliked']);
    } else {
        $like = [
            'post_id' => $objectId,
            'user_id' => $userId,
            'created_at' => new MongoDB\BSON\UTCDateTime()
        ];
        
        $bulk = new MongoDB\Driver\BulkWrite;
        $bulk->insert($like);
        $database->getManager()->executeBulkWrite($likesCollection, $bulk);
        
        $bulk2 = new MongoDB\Driver\BulkWrite;
        $bulk2->update(['_id' => $objectId], ['$inc' => ['likes' => 1]]);
        $database->getManager()->executeBulkWrite($postsCollection, $bulk2);
        
        echo json_encode(['success' => true, 'action' => 'liked', 'message' => 'Post liked!']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>