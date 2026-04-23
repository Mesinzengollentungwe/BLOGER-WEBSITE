<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$recipient = $data['recipient'] ?? 'all';
$subject = $data['subject'] ?? null;
$message = $data['message'] ?? null;

if (!$subject || !$message) {
    echo json_encode(['success' => false, 'message' => 'Subject and message required']);
    exit;
}

try {
    $usersCollection = $database->getUsersCollection();
    $postsCollection = $database->getPostsCollection();
    $messagesCollection = $database->getDatabaseName() . '.messages';
    
    // Build filter based on recipient type
    $filter = [];
    if ($recipient === 'pending') {
        // Find users with pending posts
        $pendingPosts = new MongoDB\Driver\Query(['status' => 'pending']);
        $cursor = $database->getManager()->executeQuery($postsCollection, $pendingPosts);
        $authors = [];
        foreach ($cursor as $post) {
            if ($post->author_name && $post->author_name !== 'Guest Writer') {
                $authors[] = $post->author_name;
            }
        }
        $filter = ['name' => ['$in' => array_unique($authors)]];
    } elseif ($recipient === 'active') {
        $filter = ['status' => 'active'];
    }
    
    $query = new MongoDB\Driver\Query($filter);
    $cursor = $database->getManager()->executeQuery($usersCollection, $query);
    
    $count = 0;
    foreach ($cursor as $user) {
        if ($user->role === 'admin') continue;
        
        $messageDoc = [
            'from_id' => $_SESSION['user_id'],
            'from_name' => 'Administrator',
            'from_avatar' => 'AD',
            'to' => $user->name,
            'to_id' => (string)$user->_id,
            'subject' => $subject,
            'message' => $message,
            'status' => 'unread',
            'created_at' => new MongoDB\BSON\UTCDateTime(),
            'is_bulk' => true
        ];
        
        $bulk = new MongoDB\Driver\BulkWrite;
        $bulk->insert($messageDoc);
        $database->getManager()->executeBulkWrite($messagesCollection, $bulk);
        $count++;
    }
    
    echo json_encode(['success' => true, 'message' => 'Notifications sent', 'count' => $count]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>