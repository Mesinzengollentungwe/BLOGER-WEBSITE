<?php
/** @noinspection PhpUndefinedClassInspection */
/** @noinspection PhpUndefinedNamespaceInspection */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Credentials: true');

require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);
$writerId = $data['writer_id'] ?? null;
$action = $data['action'] ?? 'follow';

if (!$writerId) {
    echo json_encode(['success' => false, 'message' => 'Writer ID required']);
    exit;
}

session_start();
$userId = $_SESSION['user_id'] ?? null;

if (!$userId) {
    echo json_encode(['success' => false, 'message' => 'Please login to follow writers', 'redirect' => 'login.php']);
    exit;
}

try {
    $followersCollection = $database->getFollowersCollection();
    
    if ($action === 'follow') {
        // Check if already following
        $filter = ['follower_id' => $userId, 'following_id' => $writerId];
        $existing = $database->findOne($followersCollection, $filter);
        
        if (!$existing) {
            $follow = [
                'follower_id' => $userId,
                'following_id' => $writerId,
                'created_at' => new MongoDB\BSON\UTCDateTime()
            ];
            
            $bulk = new MongoDB\Driver\BulkWrite;
            $bulk->insert($follow);
            $database->getManager()->executeBulkWrite($followersCollection, $bulk);
            
            echo json_encode(['success' => true, 'message' => 'Following!', 'action' => 'follow']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Already following']);
        }
    } else {
        // Unfollow
        $filter = ['follower_id' => $userId, 'following_id' => $writerId];
        $database->deleteOne($followersCollection, $filter);
        
        echo json_encode(['success' => true, 'message' => 'Unfollowed!', 'action' => 'unfollow']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
