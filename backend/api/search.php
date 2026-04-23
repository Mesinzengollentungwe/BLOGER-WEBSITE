<?php
/** @noinspection PhpUndefinedClassInspection */
/** @noinspection PhpUndefinedNamespaceInspection */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../config/database.php';

$query = $_GET['q'] ?? '';
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;

if (strlen($query) < 2) {
    echo json_encode(['success' => true, 'posts' => [], 'message' => 'Search term too short']);
    exit;
}

try {
    $postsCollection = $database->getPostsCollection();
    
    // Get all posts and filter manually (MongoDB PHP driver doesn't support text search easily)
    $allPosts = new MongoDB\Driver\Query(['status' => 'published']);
    $cursor = $database->getManager()->executeQuery($postsCollection, $allPosts);
    
    $results = [];
    $searchLower = strtolower($query);
    
    foreach ($cursor as $post) {
        $title = strtolower($post->title ?? '');
        $content = strtolower($post->content ?? '');
        $tags = implode(' ', $post->tags ?? []);
        
        if (strpos($title, $searchLower) !== false || 
            strpos($content, $searchLower) !== false || 
            strpos($tags, $searchLower) !== false) {
            
            $results[] = [
                'id' => (string)$post->_id,
                'title' => $post->title ?? 'Untitled',
                'excerpt' => substr(strip_tags($post->content ?? ''), 0, 150) . '...',
                'category' => $post->category ?? 'general',
                'author_name' => $post->author_name ?? 'Anonymous',
                'created_at' => isset($post->created_at) ? $post->created_at->toDateTime()->format('M d, Y') : date('M d, Y')
            ];
            
            if (count($results) >= $limit) break;
        }
    }
    
    echo json_encode([
        'success' => true,
        'query' => $query,
        'posts' => $results,
        'total' => count($results)
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
