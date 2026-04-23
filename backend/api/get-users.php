<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

try {
    $usersCollection = $database->getUsersCollection();
    $postsCollection = $database->getPostsCollection();
    
    // Get all users except admin (or include all)
    $query = new MongoDB\Driver\Query([]);
    $cursor = $database->getManager()->executeQuery($usersCollection, $query);
    
    $users = [];
    foreach ($cursor as $user) {
        // Count user's posts
        $postFilter = ['author_name' => $user->name, 'status' => 'published'];
        $postCount = $database->countDocuments($postsCollection, $postFilter);
        
        // Get user status (default to 'active' if not set)
        $status = $user->status ?? 'active';
        
        $users[] = [
            'id' => (string)$user->_id,
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $user->avatar ?? substr($user->name, 0, 2),
            'role' => $user->role ?? 'writer',
            'status' => $status,
            'post_count' => $postCount,
            'joined_date' => isset($user->created_at) ? $user->created_at->toDateTime()->format('M d, Y') : date('M d, Y')
        ];
    }
    
    echo json_encode(['success' => true, 'users' => $users]);
    
} catch (Exception $e) {
    error_log("get-users.php error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>