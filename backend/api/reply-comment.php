<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);
$commentId = $data['comment_id'] ?? null;
$content = $data['content'] ?? null;
$author_name = $data['author_name'] ?? 'Anonymous';

if (!$commentId || !$content) {
    echo json_encode(['success' => false, 'message' => 'Comment ID and content required']);
    exit;
}

try {
    $commentsCollection = $database->getCommentsCollection();
    $objectId = new MongoDB\BSON\ObjectId($commentId);
    
    $reply = [
        '_id' => new MongoDB\BSON\ObjectId(),
        'author_name' => $author_name,
        'author_avatar' => strtoupper(substr($author_name, 0, 2)),
        'content' => $content,
        'likes' => 0,
        'created_at' => new MongoDB\BSON\UTCDateTime()
    ];
    
    $bulk = new MongoDB\Driver\BulkWrite;
    $bulk->update(
        ['_id' => $objectId],
        ['$push' => ['replies' => $reply]]
    );
    $database->getManager()->executeBulkWrite($commentsCollection, $bulk);
    
    echo json_encode(['success' => true, 'message' => 'Reply added!']);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>