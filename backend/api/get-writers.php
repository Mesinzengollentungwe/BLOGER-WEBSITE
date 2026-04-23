<?php
/** @noinspection PhpUndefinedClassInspection */
/** @noinspection PhpUndefinedNamespaceInspection */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../config/database.php';

try {
    $usersCollection = $database->getUsersCollection();
    $postsCollection = $database->getPostsCollection();
    
    // Get all users
    $query = new MongoDB\Driver\Query([]);
    $cursor = $database->getManager()->executeQuery($usersCollection, $query);
    
    $writers = [];
    foreach ($cursor as $user) {
        // Count user's posts
        $postFilter = ['author_id' => $user->_id, 'status' => 'published'];
        $postCount = $database->countDocuments($postsCollection, $postFilter);
        
        $writers[] = [
            'id' => (string)$user->_id,
            'name' => $user->name ?? 'Anonymous',
            'avatar' => $user->avatar ?? substr($user->name ?? 'WR', 0, 2),
            'bio' => $user->bio ?? 'Writer on BlogNest',
            'post_count' => $postCount,
            'followers' => rand(10, 5000), // Placeholder - implement followers system
            'joined_date' => isset($user->created_at) ? $user->created_at->toDateTime()->format('M Y') : 'Jan 2026'
        ];
    }
    
    // If no users, create sample writers
    if (count($writers) == 0) {
        $writers = [
            ['id' => '1', 'name' => 'Sarah Johnson', 'avatar' => 'SJ', 'bio' => 'Tech enthusiast', 'post_count' => 12, 'followers' => 2340, 'joined_date' => 'Jan 2025'],
            ['id' => '2', 'name' => 'Michael Chen', 'avatar' => 'MC', 'bio' => 'Lifestyle blogger', 'post_count' => 8, 'followers' => 1890, 'joined_date' => 'Mar 2025'],
            ['id' => '3', 'name' => 'Emma Williams', 'avatar' => 'EW', 'bio' => 'Health & wellness', 'post_count' => 15, 'followers' => 3420, 'joined_date' => 'Nov 2024'],
            ['id' => '4', 'name' => 'David Kim', 'avatar' => 'DK', 'bio' => 'Travel photographer', 'post_count' => 6, 'followers' => 2100, 'joined_date' => 'Feb 2025']
        ];
    }
    
    echo json_encode([
        'success' => true,
        'writers' => $writers,
        'total' => count($writers)
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
