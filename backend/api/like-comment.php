<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);
$commentId = $data['comment_id'] ?? null;

if (!$commentId) {
    echo json_encode(['success' => false, 'message' => 'Comment ID required']);
    exit;
}

try {
    $commentsCollection = $database->getCommentsCollection();
    $objectId = new MongoDB\BSON\ObjectId($commentId);
    
    $filter = ['_id' => $objectId];
    $update = ['$inc' => ['likes' => 1]];
    
    $bulk = new MongoDB\Driver\BulkWrite;
    $bulk->update($filter, $update);
    $database->getManager()->executeBulkWrite($commentsCollection, $bulk);
    
    echo json_encode(['success' => true, 'message' => 'Comment liked!']);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>