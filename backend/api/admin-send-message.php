<?php
/** @noinspection PhpUndefinedClassInspection */
/** @noinspection PhpUndefinedNamespaceInspection */

session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$userId = $data['user_id'] ?? null;
$subject = $data['subject'] ?? null;
$message = $data['message'] ?? null;

if (!$userId || !$subject || !$message) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

try {
    $usersCollection = $database->getUsersCollection();
    $messagesCollection = $database->getDatabaseName() . '.messages';
    
    $objectId = new MongoDB\BSON\ObjectId($userId);
    $query = new MongoDB\Driver\Query(['_id' => $objectId]);
    $cursor = $database->getManager()->executeQuery($usersCollection, $query);
    $users = iterator_to_array($cursor);
    
    if (count($users) == 0) {
        echo json_encode(['success' => false, 'message' => 'User not found']);
        exit;
    }
    
    $user = $users[0];
    
    $messageDoc = [
        'from_id' => $_SESSION['user_id'],
        'from_name' => 'Administrator',
        'from_avatar' => 'AD',
        'to' => $user->name,
        'to_id' => $userId,
        'subject' => $subject,
        'message' => $message,
        'status' => 'unread',
        'created_at' => new MongoDB\BSON\UTCDateTime()
    ];
    
    $bulk = new MongoDB\Driver\BulkWrite;
    $bulk->insert($messageDoc);
    $database->getManager()->executeBulkWrite($messagesCollection, $bulk);
    
    echo json_encode(['success' => true, 'message' => 'Message sent']);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>