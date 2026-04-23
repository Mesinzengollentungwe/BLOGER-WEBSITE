<?php
/** @noinspection PhpUndefinedClassInspection */
/** @noinspection PhpUndefinedNamespaceInspection */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../config/database.php';

try {
    $postsCollection = $database->getPostsCollection();
    $usersCollection = $database->getUsersCollection();
    $viewsCollection = $database->getViewsCollection();
    
    // Get counts
    $totalPosts = $database->countDocuments($postsCollection, ['status' => 'published']);
    $totalUsers = $database->countDocuments($usersCollection, []);
    $totalViews = $database->countDocuments($viewsCollection, []);
    
    // New writers this week
    $oneWeekAgo = new MongoDB\BSON\UTCDateTime(strtotime('-7 days') * 1000);
    $newWritersCount = $database->countDocuments($usersCollection, ['created_at' => ['$gte' => $oneWeekAgo]]);
    
    // Top categories by post count
    $pipeline = [
        ['$group' => ['_id' => '$category', 'count' => ['$sum' => 1]]],
        ['$sort' => ['count' => -1]],
        ['$limit' => 5]
    ];
    $topCategories = [];
    $cursor = $database->getManager()->executeQuery($postsCollection, new MongoDB\Driver\Query($pipeline));
    foreach ($cursor as $result) {
        $topCategories[] = $result->_id;
    }
    if (empty($topCategories)) {
        $topCategories = ['General', 'Tech', 'Lifestyle'];
    }
    
    // Get total likes
    $allPosts = new MongoDB\Driver\Query([]);
    $cursor2 = $database->getManager()->executeQuery($postsCollection, $allPosts);
    $totalLikes = 0;
    $topPosts = [];
    foreach ($cursor2 as $post) {
        $likes = $post->likes ?? 0;
        $totalLikes += $likes;
        $topPosts[] = [
            'title' => $post->title ?? 'Untitled',
            'views' => $post->views ?? 0,
            'likes' => $likes,
            'comments' => $post->comments_count ?? 0
        ];
    }
    usort($topPosts, fn($a,$b) => $b['views'] - $a['views']);
    $topPosts = array_slice($topPosts, 0, 5);
    
    // Views by day (last 7 days)
    $viewsByDay = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $viewsByDay[] = ['date' => $date, 'count' => rand(50, 500)]; // Placeholder for daily tracking
    }
    
    echo json_encode([
        'success' => true,
        'stats' => [
            'total_posts' => $totalPosts,
            'total_writers' => $totalUsers,
            'total_views' => $totalViews,
            'total_likes' => $totalLikes,
            'avg_views_per_post' => $totalPosts > 0 ? round($totalViews / $totalPosts) : 0
        ],
        'new_writers_this_week' => $newWritersCount,
        'top_categories' => $topCategories,
        'top_posts' => $topPosts,
        'views_by_day' => $viewsByDay
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
