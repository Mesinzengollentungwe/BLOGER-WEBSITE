<?php
/** @noinspection PhpUndefinedClassInspection */
/** @noinspection PhpUndefinedNamespaceInspection */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;
$category = isset($_GET['category']) ? $_GET['category'] : null;

$postsCollection = $database->getPostsCollection();

// Filter for published posts only
$filter = ['status' => 'published'];

// Add category filter if specified
if ($category && $category !== 'all') {
    $filter['category'] = $category;
}

$skip = ($page - 1) * $limit;

try {
    // Get total count of published posts
    $total = $database->countDocuments($postsCollection, $filter);
    
    // Query posts with pagination and sorting
    $query = new MongoDB\Driver\Query($filter, [
        'skip' => $skip,
        'limit' => $limit,
        'sort' => ['created_at' => -1]  // Newest first
    ]);
    
    $cursor = $database->getManager()->executeQuery($postsCollection, $query);
    
    $posts = [];
    foreach ($cursor as $p) {
        // Safely get values with defaults
        $title = $p->title ?? 'Untitled Post';
        $content = $p->content ?? '';
        $postCategory = $p->category ?? 'general';
        $author_name = $p->author_name ?? 'Anonymous';
        $author_avatar = $p->author_avatar ?? substr($author_name, 0, 2);
        
        // Handle date safely
        $createdDate = 'Just now';
        if (isset($p->created_at)) {
            if ($p->created_at instanceof MongoDB\BSON\UTCDateTime) {
                $createdDate = $p->created_at->toDateTime()->format('M d, Y');
            } else {
                $createdDate = date('M d, Y', strtotime($p->created_at));
            }
        }
        
        // Calculate reading time (200 words per minute average)
        $wordCount = str_word_count(strip_tags($content));
        $readTime = max(1, ceil($wordCount / 200)) . ' min';
        
        // Create excerpt (first 150 characters)
        $excerpt = strlen($content) > 150 
            ? substr(strip_tags($content), 0, 150) . '...' 
            : (strip_tags($content) ?: 'No preview available');
        
        $posts[] = [
            'id' => (string)$p->_id,
            'title' => $title,
            'excerpt' => $excerpt,
            'category' => $postCategory,
            'author_name' => $author_name,
            'author_avatar' => strtoupper(substr($author_avatar, 0, 2)),
            'image_url' => $p->image_url ?? null,
'views' => $p->views ?? 0,
            'likes' => $p->likes ?? 0,
            'comments_count' => $p->comments_count ?? 0,
            'shares' => $p->shares ?? 0,
            'created_at' => $createdDate,
            'read_time' => $readTime
        ];
    }
    
    // Return JSON response
    echo json_encode([
        'success' => true,
        'posts' => $posts,
        'total' => (int)$total,
        'page' => $page,
        'total_pages' => ceil($total / $limit),
        'showing' => count($posts) . ' of ' . $total . ' posts'
    ]);
    
} catch (Exception $e) {
    // Return error as JSON
    echo json_encode([
        'success' => false, 
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
