<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

try {
    $postsCollection = $database->getPostsCollection();
    $usersCollection = $database->getUsersCollection();
    $activities = [];
    
    // Get recent posts (last 10)
    $recentPosts = new MongoDB\Driver\Query([], ['sort' => ['created_at' => -1], 'limit' => 10]);
    $postsCursor = $database->getManager()->executeQuery($postsCollection, $recentPosts);
    foreach ($postsCursor as $post) {
        $authorName = $post->author_name ?? ($post->is_guest ? 'Guest' : 'Anonymous');
        $status = $post->status ?? 'pending';
        $statusIcon = $status === 'published' ? '✅' : '⏳';
        $activities[] = [
            'icon' => 'fa-newspaper',
            'action' => $status === 'published' ? 'Post Published' : 'Post Submitted',
            'details' => '"' . substr($post->title, 0, 50) . '" by ' . $authorName,
            'time' => $post->created_at->toDateTime()->format('M d, H:i'),
            'status' => $status
        ];
    }
    
    // Get recent user registrations (last 10)
    $recentUsers = new MongoDB\Driver\Query([], ['sort' => ['created_at' => -1], 'limit' => 10]);
    $usersCursor = $database->getManager()->executeQuery($usersCollection, $recentUsers);
    foreach ($usersCursor as $user) {
        if (!isset($user->role) || $user->role !== 'admin') {
            $activities[] = [
                'icon' => 'fa-user-plus',
                'action' => 'New User Registered',
                'details' => $user->name . ' (' . $user->email . ')',
                'time' => isset($user->created_at) ? $user->created_at->toDateTime()->format('M d, H:i') : date('M d, H:i')
            ];
        }
    }
    
    // Sort by time (newest first)
    usort($activities, function($a, $b) {
        return strtotime($b['time']) - strtotime($a['time']);
    });
    
    // Take only last 15 activities
    $activities = array_slice($activities, 0, 15);
    
    // If no activities, return a welcome message
    if (empty($activities)) {
        $activities = [
            [
                'icon' => 'fa-info-circle',
                'action' => 'Welcome to Admin Dashboard',
                'details' => 'Activities will appear here when users create posts or register.',
                'time' => date('M d, H:i')
            ]
        ];
    }
    
    echo json_encode(['success' => true, 'activities' => $activities]);
    
} catch (Exception $e) {
    error_log("get-recent-activity.php error: " . $e->getMessage());
    echo json_encode([
        'success' => true, 
        'activities' => [
            [
                'icon' => 'fa-info-circle',
                'action' => 'System Ready',
                'details' => 'Admin dashboard is active. Check back for activities.',
                'time' => date('M d, H:i')
            ]
        ]
    ]);
}
?>