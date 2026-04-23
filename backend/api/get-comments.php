<?php
/** @noinspection PhpUndefinedClassInspection */
/** @noinspection PhpUndefinedNamespaceInspection */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../config/database.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;

$commentsCollection = $database->getCommentsCollection();

$skip = ($page - 1) * $limit;

try {
    // Get total count
    $total = $database->countDocuments($commentsCollection, []);
    
    // Query comments with pagination
    $query = new MongoDB\Driver\Query([], [
        'skip' => $skip,
        'limit' => $limit,
        'sort' => ['created_at' => -1]
    ]);
    
    $cursor = $database->getManager()->executeQuery($commentsCollection, $query);
    
    $comments = [];
    foreach ($cursor as $comment) {
        $createdDate = 'Just now';
        if (isset($comment->created_at)) {
            if ($comment->created_at instanceof MongoDB\BSON\UTCDateTime) {
                $createdDate = $comment->created_at->toDateTime()->format('M d, Y H:i');
            }
        }
        
        $comments[] = [
            'id' => (string)$comment->_id,
            'post_id' => (string)$comment->post_id,
            'user_id' => (string)$comment->user_id,
            'user_name' => $comment->user_name ?? 'Anonymous',
            'content' => $comment->content ?? '',
            'created_at' => $createdDate,
            'likes' => $comment->likes ?? 0
        ];
    }
    
    echo json_encode([
        'success' => true,
        'comments' => $comments,
        'total' => (int)$total,
        'page' => $page,
        'total_pages' => ceil($total / $limit)
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>