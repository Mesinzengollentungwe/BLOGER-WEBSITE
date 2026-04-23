<?php
/** @noinspection PhpUndefinedClassInspection */
/** @noinspection PhpUndefinedNamespaceInspection */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../config/database.php';

$status = isset($_GET['status']) ? $_GET['status'] : null;
$guest = isset($_GET['guest']) ? $_GET['guest'] : false;
$category = isset($_GET['category']) ? $_GET['category'] : null;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 100;

$postsCollection = $database->getPostsCollection();

// Build filter
$filter = [];

if ($status) {
    $filter['status'] = $status;
}

if ($guest === 'true') {
    $filter['is_guest'] = true;
}

if ($category && $category !== 'all' && $category !== 'null') {
    $filter['category'] = $category;
}

try {
    $query = new MongoDB\Driver\Query($filter, [
        'sort' => ['created_at' => -1],
        'limit' => $limit
    ]);
    
    $cursor = $database->getManager()->executeQuery($postsCollection, $query);
    
    $posts = [];
    foreach ($cursor as $p) {
        // Format date
        $createdDate = 'Just now';
        if (isset($p->created_at)) {
            if ($p->created_at instanceof MongoDB\BSON\UTCDateTime) {
                $createdDate = $p->created_at->toDateTime()->format('M d, Y');
            } else {
                $createdDate = date('M d, Y', strtotime($p->created_at));
            }
        }
        
        $posts[] = [
            'id' => (string)$p->_id,
            'title' => $p->title ?? 'Untitled',
            'excerpt' => isset($p->content) ? substr(strip_tags($p->content), 0, 150) . '...' : '',
            'content' => $p->content ?? '',
            'category' => $p->category ?? 'general',
            'author_name' => $p->author_name ?? 'Anonymous',
            'author_avatar' => $p->author_avatar ?? substr($p->author_name ?? 'AN', 0, 2),
            'is_guest' => $p->is_guest ?? false,
            'guest_name' => $p->guest_name ?? null,
            'guest_email' => $p->guest_email ?? null,
            'views' => $p->views ?? 0,
            'likes' => $p->likes ?? 0,
            'comments_count' => $p->comments_count ?? 0,
            'status' => $p->status ?? 'pending',
            'created_at' => $createdDate
        ];
    }
    
    echo json_encode([
        'success' => true,
        'posts' => $posts,
        'total' => count($posts)
    ]);
    
} catch (Exception $e) {
    error_log("get-posts.php error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>