<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

try {
    $messagesCollection = $database->getDatabaseName() . '.messages';
    
    // FIXED: Correct query syntax
    $query = new MongoDB\Driver\Query([], ['sort' => ['created_at' => -1]]);
    $cursor = $database->getManager()->executeQuery($messagesCollection, $query);
    
    $messages = [];
    foreach ($cursor as $msg) {
        $messages[] = [
            'id' => (string)$msg->_id,
            'from_name' => $msg->from_name ?? 'Unknown',
            'from_id' => $msg->from_id ?? '',
            'subject' => $msg->subject ?? 'No subject',
            'message' => $msg->message ?? '',
            'status' => $msg->status ?? 'unread',
            'created_at' => isset($msg->created_at) ? $msg->created_at->toDateTime()->format('M d, Y H:i') : date('M d, Y H:i')
        ];
    }
    
    echo json_encode(['success' => true, 'messages' => $messages]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'messages' => [], 'error' => $e->getMessage()]);
}
?>