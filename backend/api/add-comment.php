<?php
/** @noinspection PhpUndefinedClassInspection */
/** @noinspection PhpUndefinedNamespaceInspection */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);
$postId = $data['post_id'] ?? null;
$content = $data['content'] ?? null;
$author_name = $data['author_name'] ?? 'Anonymous';

if (!$postId || !$content) {
    echo json_encode(['success' => false, 'message' => 'Post ID and content required']);
    exit;
}

try {
    $postsCollection = $database->getPostsCollection();
    $commentsCollection = $database->getCommentsCollection();
    
    $objectId = new MongoDB\BSON\ObjectId($postId);
    
    // Add comment
    $comment = [
        'post_id' => $objectId,
        'author_name' => $author_name,
        'author_avatar' => substr($author_name, 0, 2),
        'content' => $content,
        'created_at' => new MongoDB\BSON\UTCDateTime()
    ];
    
    $bulk = new MongoDB\Driver\BulkWrite;
    $commentId = $bulk->insert($comment);
    $database->getManager()->executeBulkWrite($commentsCollection, $bulk);
    
    // Increment comment count on post
    $bulk2 = new MongoDB\Driver\BulkWrite;
    $bulk2->update(
        ['_id' => $objectId],
        ['$inc' => ['comments_count' => 1]]
    );
    $database->getManager()->executeBulkWrite($postsCollection, $bulk2);
    
    echo json_encode([
        'success' => true,
        'message' => 'Comment added!',
        'comment_id' => (string)$commentId
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->GetMessage()]);
}
?>
