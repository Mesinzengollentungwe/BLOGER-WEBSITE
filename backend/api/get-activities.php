<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

try {
    $activitiesCollection = $database->getDatabaseName() . '.activities';
    
    // Try to get activities collection, create if not exists
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
    
    $query = new MongoDB\Driver\Query([], ['sort' => ['created_at' => -1], 'limit' => $limit]);
    $cursor = $database->getManager()->executeQuery($activitiesCollection, $query);
    
    $activities = [];
    foreach ($cursor as $activity) {
        $activities[] = [
            'id' => (string)$activity->_id,
            'user' => $activity->user ?? 'System',
            'action' => $activity->action,
            'details' => $activity->details,
            'time' => $activity->created_at->toDateTime()->format('M d, Y H:i')
        ];
    }
    
    // If no activities, return sample data
    if (count($activities) == 0) {
        $activities = [
            ['action' => 'System Ready', 'details' => 'Admin dashboard is active', 'time' => date('M d, Y H:i')]
        ];
    }
    
    echo json_encode(['success' => true, 'activities' => $activities]);
    
} catch (Exception $e) {
    // Return empty activities
    echo json_encode(['success' => true, 'activities' => []]);
}
?>