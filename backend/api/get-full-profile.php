<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

try {
    $usersCollection = $database->getUsersCollection();
    $objectId = new MongoDB\BSON\ObjectId($_SESSION['user_id']);
    
    $query = new MongoDB\Driver\Query(['_id' => $objectId]);
    $cursor = $database->getManager()->executeQuery($usersCollection, $query);
    $users = iterator_to_array($cursor);
    
    if (count($users) == 0) {
        echo json_encode(['success' => false, 'message' => 'User not found']);
        exit;
    }
    
    $user = $users[0];
    
    // Count user's posts
    $postsCollection = $database->getPostsCollection();
    $postCount = $database->countDocuments($postsCollection, ['author_name' => $user->name, 'status' => 'published']);
    
    // Count followers
    $followersCollection = $database->getFollowersCollection();
    $followersCount = $database->countDocuments($followersCollection, ['following_id' => (string)$user->_id]);
    
    // Count following
    $followingCount = $database->countDocuments($followersCollection, ['follower_id' => (string)$user->_id]);
    
    echo json_encode([
        'success' => true,
        'profile' => [
            'id' => (string)$user->_id,
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $user->avatar ?? substr($user->name, 0, 2),
            'role' => $user->role ?? 'writer',
            'bio' => $user->bio ?? '',
            'birthday' => $user->birthday ?? '',
            'location' => $user->location ?? '',
            'website' => $user->website ?? '',
            'twitter' => $user->twitter ?? '',
            'instagram' => $user->instagram ?? '',
            'github' => $user->github ?? '',
            'joined_date' => isset($user->created_at) ? $user->created_at->toDateTime()->format('F Y') : 'January 2026',
            'stats' => [
                'posts' => $postCount,
                'followers' => $followersCount,
                'following' => $followingCount
            ]
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>