<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'messages' => []]);
    exit;
}

try {
    $messagesCollection = $database->getDatabaseName() . '.messages';
    
    // Get messages sent to this user OR from this user to admin
    $query = new MongoDB\Driver\Query(
        [
            '$or' => [
                ['to' => $_SESSION['user_name']],
                ['from_id' => $_SESSION['user_id'], 'to' => 'admin']
            ]
        ],
        ['sort' => ['created_at' => -1]]
    );
    
    $cursor = $database->getManager()->executeQuery($messagesCollection, $query);
    
    $messages = [];
    foreach ($cursor as $msg) {
        $messages[] = [
            'id' => (string)$msg->_id,
            'from' => $msg->from_name,
            'from_avatar' => $msg->from_avatar ?? substr($msg->from_name, 0, 2),
            'to' => $msg->to,
            'subject' => $msg->subject,
            'message' => $msg->message,
            'status' => $msg->status,
            'created_at' => $msg->created_at->toDateTime()->format('M d, Y H:i')
        ];
    }
    
    echo json_encode(['success' => true, 'messages' => $messages]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'messages' => []]);
}
?>