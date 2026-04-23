<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

try {
    $usersCollection = $database->getUsersCollection();
    $postsCollection = $database->getPostsCollection();
    
    // Get all users count (excluding admin)
    $allUsersQuery = new MongoDB\Driver\Query([]);
    $allUsersCursor = $database->getManager()->executeQuery($usersCollection, $allUsersQuery);
    $totalUsers = 0;
    $blockedUsers = 0;
    
    foreach ($allUsersCursor as $user) {
        if (!isset($user->role) || $user->role !== 'admin') {
            $totalUsers++;
            if (isset($user->status) && $user->status === 'blocked') {
                $blockedUsers++;
            }
        }
    }
    
    // Count total published posts
    $totalPosts = $database->countDocuments($postsCollection, ['status' => 'published']);
    
    // Count pending posts
    $pendingPosts = $database->countDocuments($postsCollection, ['status' => 'pending']);
    
    // Count guest posts (is_guest = true)
    $guestPosts = $database->countDocuments($postsCollection, ['is_guest' => true]);
    
    // Calculate total views and likes from all posts
    $allPostsQuery = new MongoDB\Driver\Query([]);
    $allPostsCursor = $database->getManager()->executeQuery($postsCollection, $allPostsQuery);
    $totalViews = 0;
    $totalLikes = 0;
    foreach ($allPostsCursor as $post) {
        $totalViews += $post->views ?? 0;
        $totalLikes += $post->likes ?? 0;
    }
    
    echo json_encode([
        'success' => true,
        'stats' => [
            'total_users' => $totalUsers,
            'blocked_users' => $blockedUsers,
            'total_posts' => $totalPosts,
            'pending_posts' => $pendingPosts,
            'guest_posts' => $guestPosts,
            'total_views' => $totalViews,
            'total_likes' => $totalLikes
        ]
    ]);
    
} catch (Exception $e) {
    error_log("admin-stats.php error: " . $e->getMessage());
    echo json_encode([
        'success' => false, 
        'stats' => [
            'total_users' => 0,
            'blocked_users' => 0,
            'total_posts' => 0,
            'pending_posts' => 0,
            'guest_posts' => 0,
            'total_views' => 0,
            'total_likes' => 0
        ],
        'message' => $e->getMessage()
    ]);
}
?>