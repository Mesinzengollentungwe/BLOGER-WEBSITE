<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

$username = $_GET['name'] ?? null;

if (!$username) {
    echo json_encode(['success' => false, 'message' => 'Username required']);
    exit;
}

try {
    $postsCollection = $database->getPostsCollection();
    $followersCollection = $database->getFollowersCollection();
    $usersCollection = $database->getUsersCollection();
    
    $userQuery = new MongoDB\Driver\Query(['name' => $username], ['limit' => 1]);
    $userCursor = $database->getManager()->executeQuery($usersCollection, $userQuery);
    $user = current(iterator_to_array($userCursor));
    
    $postsQuery = new MongoDB\Driver\Query(
        ['author_name' => $username, 'status' => 'published'],
        ['sort' => ['created_at' => -1], 'limit' => 50]
    );
    $postsCursor = $database->getManager()->executeQuery($postsCollection, $postsQuery);
    
    $posts = [];
    $totalViews = 0;
    $totalLikes = 0;
    
    foreach ($postsCursor as $p) {
        $totalViews += $p->views ?? 0;
        $totalLikes += $p->likes ?? 0;
        
        $posts[] = [
            'id' => (string)$p->_id,
            'title' => $p->title ?? '',
            'excerpt' => substr(strip_tags($p->content ?? ''), 0, 150) . '...',
            'category' => $p->category ?? 'general',
            'views' => $p->views ?? 0,
            'likes' => $p->likes ?? 0,
            'created_at' => isset($p->created_at) && $p->created_at instanceof MongoDB\BSON\UTCDateTime 
                ? $p->created_at->toDateTime()->format('M d, Y') 
                : date('M d, Y')
        ];
    }
    
    $followersQuery = new MongoDB\Driver\Query(['following_id' => $username]);
    $followersCursor = $database->getManager()->executeQuery($followersCollection, $followersQuery);
    $followerCount = iterator_count($followersCursor);
    
    $followingQuery = new MongoDB\Driver\Query(['follower_id' => $username]);
    $followingCursor = $database->getManager()->executeQuery($followersCollection, $followingQuery);
    $followingCount = iterator_count($followingCursor);
    
    echo json_encode([
        'success' => true,
        'profile' => [
            'name' => $username,
            'avatar' => strtoupper(substr($username, 0, 2)),
            'bio' => $user->bio ?? 'Writer on BlogNest',
            'joined' => isset($user->created_at) && $user->created_at instanceof MongoDB\BSON\UTCDateTime
                ? $user->created_at->toDateTime()->format('M d, Y')
                : date('M d, Y'),
            'post_count' => count($posts),
            'total_views' => $totalViews,
            'total_likes' => $totalLikes,
            'followers' => $followerCount,
            'following' => $followingCount,
            'posts' => $posts
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>