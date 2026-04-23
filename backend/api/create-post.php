<?php
/** @noinspection PhpUndefinedClassInspection */
/** @noinspection PhpUndefinedNamespaceInspection */

session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: http://localhost:8000');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Credentials: true');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['title']) || !isset($data['content']) || !isset($data['category'])) {
    echo json_encode(['success' => false, 'message' => 'Missing title/content/category']);
    exit;
}

try {
    $postsCollection = $database->getPostsCollection();
    
    // Get logged-in user from session - THIS IS THE KEY
    $author_name = $_SESSION['user_name'] ?? null;
    $author_avatar = $_SESSION['user_avatar'] ?? null;
    $author_id = $_SESSION['user_id'] ?? null;
    
    error_log("Creating post with author from session: " . $author_name . " (ID: " . $author_id . ")");
    
    // If no session, check if user is logged in via other method
    if (!$author_name) {
        $author_name = 'Guest Writer';
        $author_avatar = 'GW';
        $author_id = null;
    }
    
    // Ensure avatar is 2 characters
    $author_avatar = strtoupper(substr($author_avatar, 0, 2));
    
    // Create post with the logged-in user
    $post = [
        'title' => $data['title'],
        'content' => $data['content'],
        'category' => $data['category'],
        'tags' => isset($data['tags']) ? explode(',', $data['tags']) : [],
        'author_id' => $author_id,
        'author_name' => $author_name,
        'author_avatar' => $author_avatar,
        'image_url' => $data['image_url'] ?? null,
        'status' => 'pending',  // Needs admin approval
        'views' => 0,
        'likes' => 0,
        'comments_count' => 0,
        'created_at' => new MongoDB\BSON\UTCDateTime(),
        'updated_at' => new MongoDB\BSON\UTCDateTime()
    ];
    
    $bulk = new MongoDB\Driver\BulkWrite;
    $postId = $bulk->insert($post);
    $result = $database->getManager()->executeBulkWrite($postsCollection, $bulk);
    
    if ($result->getInsertedCount() > 0) {
        echo json_encode([
            'success' => true, 
            'message' => 'Post submitted for review!',
            'post_id' => (string)$postId,
            'author' => $author_name,
            'author_avatar' => $author_avatar
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to insert post']);
    }
    
} catch (Exception $e) {
    error_log("Create post error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>