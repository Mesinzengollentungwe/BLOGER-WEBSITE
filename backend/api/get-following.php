<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

$username = $_GET['username'] ?? null;

if (!$username) {
    echo json_encode(['success' => false, 'message' => 'Username required']);
    exit;
}

try {
    $followersCollection = $database->getFollowersCollection();
    
    $query = new MongoDB\Driver\Query(['follower_id' => $username]);
    $cursor = $database->getManager()->executeQuery($followersCollection, $query);
    
    $writers = [];
    foreach ($cursor as $f) {
        $writers[] = [
            'name' => $f->following_id ?? '',
            'avatar' => strtoupper(substr($f->following_id ?? 'WR', 0, 2)),
            'bio' => $f->follower_name ?? 'Writer on BlogNest'
        ];
    }
    
    echo json_encode([
        'success' => true,
        'writers' => $writers,
        'count' => count($writers)
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>