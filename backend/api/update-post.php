<?php
/** @noinspection PhpUndefinedClassInspection */
/** @noinspection PhpUndefinedNamespaceInspection */

session_start();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: http://localhost:8000');
header('Access-Control-Allow-Methods: POST, PUT, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Credentials: true');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['post_id']) || !isset($data['title']) || !isset($data['content']) || !isset($data['category'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

try {
    $postsCollection = $database->getPostsCollection();
    $objectId = new MongoDB\BSON\ObjectId($data['post_id']);
    
    // Check if user is author or admin
    $author_id = $_SESSION['user_id'] ?? null;
    $user_role = $_SESSION['user_role'] ?? 'user';
    
    if (!$author_id && $user_role !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Not authorized']);
        exit;
    }
    
    // Find existing post
    $query = new MongoDB\Driver\Query(['_id' => $objectId]);
    $cursor = $database->getManager()->executeQuery($postsCollection, $query);
    $posts = iterator_to_array($cursor);
    
    if (count($posts) === 0) {
        echo json_encode(['success' => false, 'message' => 'Post not found']);
        exit;
    }
    
    $existingPost = $posts[0];
    
    // Check permissions
    if ($user_role !== 'admin' && (string)$existingPost->author_id !== $author_id) {
        echo json_encode(['success' => false, 'message' => 'Not authorized to edit this post']);
        exit;
    }
    
    // Update post
    $updateData = [
        'title' => $data['title'],
        'content' => $data['content'],
        'category' => $data['category'],
        'tags' => isset($data['tags']) ? explode(',', $data['tags']) : ($existingPost->tags ?? []),
        'image_url' => $data['image_url'] ?? $existingPost->image_url,
        'updated_at' => new MongoDB\BSON\UTCDateTime()
    ];
    
    $bulk = new MongoDB\Driver\BulkWrite;
    $bulk->update(
        ['_id' => $objectId],
        ['$set' => $updateData]
    );
    
    $result = $database->getManager()->executeBulkWrite($postsCollection, $bulk);
    
    if ($result->getModifiedCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Post updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'No changes made']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>