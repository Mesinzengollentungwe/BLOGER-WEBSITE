<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

if (!isset($data['post_id'])) {
    echo json_encode(['success' => false, 'message' => 'Post ID required']);
    exit;
}

try {
    $postsCollection = $database->getPostsCollection();
    $commentsCollection = $database->getCommentsCollection();
    $likesCollection = $database->getLikesCollection();
    
    $postId = $data['post_id'];
    $objectId = new MongoDB\BSON\ObjectId($postId);
    
    // Delete the post
    $bulk = new MongoDB\Driver\BulkWrite;
    $bulk->delete(['_id' => $objectId], ['limit' => 1]);
    $database->getManager()->executeBulkWrite($postsCollection, $bulk);
    
    // Delete associated comments
    $bulkComments = new MongoDB\Driver\BulkWrite;
    $bulkComments->delete(['post_id' => $postId], ['limit' => 0]);
    $database->getManager()->executeBulkWrite($commentsCollection, $bulkComments);
    
    // Delete associated likes
    $bulkLikes = new MongoDB\Driver\BulkWrite;
    $bulkLikes->delete(['post_id' => $postId], ['limit' => 0]);
    $database->getManager()->executeBulkWrite($likesCollection, $bulkLikes);
    
    echo json_encode(['success' => true, 'message' => 'Post deleted successfully']);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>