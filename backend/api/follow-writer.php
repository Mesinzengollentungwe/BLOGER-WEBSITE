<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);
$writerName = $data['writer_name'] ?? null;
$username = $data['username'] ?? null;
$action = $data['action'] ?? 'follow';

if (!$writerName) {
    echo json_encode(['success' => false, 'message' => 'Writer name required']);
    exit;
}

$userId = $username ?: 'guest';

try {
    $followersCollection = $database->getFollowersCollection();
    
    if ($action === 'follow') {
        $filter = ['follower_id' => $userId, 'following_id' => $writerName];
        $existing = $database->findOne($followersCollection, $filter);
        
        if (!$existing) {
            $follow = [
                'follower_id' => $userId,
                'following_id' => $writerName,
                'follower_name' => $username,
                'created_at' => new MongoDB\BSON\UTCDateTime()
            ];
            
            $bulk = new MongoDB\Driver\BulkWrite;
            $bulk->insert($follow);
            $database->getManager()->executeBulkWrite($followersCollection, $bulk);
            
            echo json_encode(['success' => true, 'message' => 'Following!', 'action' => 'follow']);
        } else {
            echo json_encode(['success' => true, 'message' => 'Already following', 'action' => 'follow']);
        }
    } else {
        $filter = ['follower_id' => $userId, 'following_id' => $writerName];
        $database->deleteOne($followersCollection, $filter);
        
        echo json_encode(['success' => true, 'message' => 'Unfollowed!', 'action' => 'unfollow']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
