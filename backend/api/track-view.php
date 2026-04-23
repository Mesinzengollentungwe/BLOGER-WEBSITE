<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);
$postId = $data['post_id'] ?? null;

if (!$postId) {
    echo json_encode(['success' => false, 'message' => 'Post ID required']);
    exit;
}

try {
    $postsCollection = $database->getPostsCollection();
    $viewsCollection = $database->getViewsCollection();
    
    $objectId = new MongoDB\BSON\ObjectId($postId);
    $sessionId = session_id();
    if (!session_id()) session_start();
    
    // Check if already viewed in this session
    $viewFilter = [
        'post_id' => $objectId,
        'session_id' => $sessionId
    ];
    $existingView = $database->findOne($viewsCollection, $viewFilter);
    
    if (!$existingView) {
        // Record new view
        $view = [
            'post_id' => $objectId,
            'session_id' => $sessionId,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'created_at' => new MongoDB\BSON\UTCDateTime()
        ];
        
        $bulk = new MongoDB\Driver\BulkWrite;
        $bulk->insert($view);
        $database->getManager()->executeBulkWrite($viewsCollection, $bulk);
        
        // Increment post view count
        $bulk2 = new MongoDB\Driver\BulkWrite;
        $bulk2->update(
            ['_id' => $objectId],
            ['$inc' => ['views' => 1]]
        );
        $database->getManager()->executeBulkWrite($postsCollection, $bulk2);
    }
    
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
