<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['id'])) {
    echo json_encode(['success' => false, 'message' => 'Message ID required']);
    exit;
}

try {
    $messagesCollection = $database->getDatabaseName() . '.messages';
    $objectId = new MongoDB\BSON\ObjectId($data['id']);
    
    $bulk = new MongoDB\Driver\BulkWrite;
    $bulk->update(
        ['_id' => $objectId],
        ['$set' => ['status' => 'read', 'read_at' => new MongoDB\BSON\UTCDateTime()]]
    );
    $database->getManager()->executeBulkWrite($messagesCollection, $bulk);
    
    echo json_encode(['success' => true]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>