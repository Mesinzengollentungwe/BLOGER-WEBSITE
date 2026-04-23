<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to send messages']);
    exit;
}

if (!isset($data['subject']) || !isset($data['message'])) {
    echo json_encode(['success' => false, 'message' => 'Subject and message are required']);
    exit;
}

try {
    $messagesCollection = $database->getDatabaseName() . '.messages';
    
    $message = [
        'from_id' => $_SESSION['user_id'],
        'from_name' => $_SESSION['user_name'],
        'from_avatar' => $_SESSION['user_avatar'],
        'to' => $data['to'] ?? 'admin',
        'to_role' => 'admin',
        'subject' => $data['subject'],
        'message' => $data['message'],
        'status' => 'unread',
        'created_at' => new MongoDB\BSON\UTCDateTime(),
        'read_at' => null
    ];
    
    $bulk = new MongoDB\Driver\BulkWrite;
    $messageId = $bulk->insert($message);
    $database->getManager()->executeBulkWrite($messagesCollection, $bulk);
    
    echo json_encode(['success' => true, 'message' => 'Message sent successfully']);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>