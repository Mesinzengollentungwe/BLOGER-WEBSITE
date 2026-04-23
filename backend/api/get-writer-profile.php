<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../config/database.php';

$writerId = $_GET['id'] ?? null;
$writerName = $_GET['name'] ?? null;

if (!$writerId && !$writerName) {
    echo json_encode(['success' => false, 'message' => 'Writer ID or name required']);
    exit;
}

try {
    $usersCollection = $database->getUsersCollection();
    $postsCollection = $database->getPostsCollection();
    $followersCollection = $database->getFollowersCollection();
    
    $writer = null;
    
    // Try to find by ID first
    if ($writerId) {
        try {
            $objectId = new MongoDB\BSON\ObjectId($writerId);
            $query = new MongoDB\Driver\Query(['_id' => $objectId]);
            $cursor = $database->getManager()->executeQuery($usersCollection, $query);
            $users = iterator_to_array($cursor);
            if (count($users) > 0) {
                $writer = $users[0];
            }
        } catch (Exception $e) {}
    }
    
    // If not found by ID, try by name
    if (!$writer && $writerName) {
        $query = new MongoDB\Driver\Query(['name' => $writerName]);
        $cursor = $database->getManager()->executeQuery($usersCollection, $query);
        $users = iterator_to_array($cursor);
        if (count($users) > 0) {
            $writer = $users[0];
        }
    }
    
    // If still not found, create a virtual writer from post data
    if (!$writer) {
        // Get the most recent post by this author name
        $postQuery = new MongoDB\Driver\Query(
            ['author_name' => $writerName],
            ['sort' => ['created_at' => -1], 'limit' => 1]
        );
        $postCursor = $database->getManager()->executeQuery($postsCollection, $postQuery);
        $posts = iterator_to_array($postCursor);
        
        if (count($posts) > 0) {
            $post = $posts[0];
            // Create a virtual writer from post data
            $writer = new stdClass();
            $writer->_id = $post->author_id ?? uniqid();
            $writer->name = $post->author_name;
            $writer->avatar = $post->author_avatar ?? substr($post->author_name, 0, 2);
            $writer->bio = "Writer on BlogNest";
            $writer->created_at = new MongoDB\BSON\UTCDateTime();
            $writer->email = "";
        }
    }
    
    if (!$writer) {
        echo json_encode(['success' => false, 'message' => 'Writer not found']);
        exit;
    }
    
    // Count writer's posts
    $postFilter = ['author_name' => $writer->name, 'status' => 'published'];
    $postCount = $database->countDocuments($postsCollection, $postFilter);
    
    // Get writer's recent posts
    $recentPosts = [];
    $postQuery = new MongoDB\Driver\Query(
        ['author_name' => $writer->name, 'status' => 'published'],
        ['sort' => ['created_at' => -1], 'limit' => 3]
    );
    $postCursor = $database->getManager()->executeQuery($postsCollection, $postQuery);
    foreach ($postCursor as $post) {
        $recentPosts[] = [
            'id' => (string)$post->_id,
            'title' => $post->title ?? 'Untitled',
            'created_at' => isset($post->created_at) ? $post->created_at->toDateTime()->format('M d, Y') : date('M d, Y')
        ];
    }
    
    // Count followers (users following this writer)
    $followersCount = $database->countDocuments($followersCollection, ['following_id' => (string)$writer->_id]);
    
    // Count following (writers this user follows)
    $followingCount = $database->countDocuments($followersCollection, ['follower_id' => (string)$writer->_id]);
    
    // Get total views from writer's posts
    $totalViews = 0;
    $totalLikes = 0;
    $allPostsQuery = new MongoDB\Driver\Query(['author_name' => $writer->name]);
    $allPostsCursor = $database->getManager()->executeQuery($postsCollection, $allPostsQuery);
    foreach ($allPostsCursor as $post) {
        $totalViews += $post->views ?? 0;
        $totalLikes += $post->likes ?? 0;
    }
    
    // Check if current user is following this writer
    session_start();
    $currentUserId = $_SESSION['user_id'] ?? null;
    $isFollowing = false;
    
    if ($currentUserId) {
        $followCheck = $database->findOne($followersCollection, [
            'follower_id' => $currentUserId,
            'following_id' => (string)$writer->_id
        ]);
        $isFollowing = !is_null($followCheck);
    }
    
    echo json_encode([
        'success' => true,
        'writer' => [
            'id' => (string)$writer->_id,
            'name' => $writer->name,
            'email' => $writer->email ?? '',
            'avatar' => $writer->avatar ?? substr($writer->name, 0, 2),
            'bio' => $writer->bio ?? 'Passionate writer sharing stories on BlogNest.',
            'joined_date' => isset($writer->created_at) ? $writer->created_at->toDateTime()->format('F Y') : 'January 2026',
            'post_count' => $postCount,
            'followers' => $followersCount,
            'following' => $followingCount,
            'total_views' => $totalViews,
            'total_likes' => $totalLikes,
            'is_following' => $isFollowing,
            'recent_posts' => $recentPosts
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>