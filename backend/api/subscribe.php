<?php
/** @noinspection PhpUndefinedClassInspection */
/** @noinspection PhpUndefinedNamespaceInspection */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);
$email = $data['email'] ?? null;

if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Valid email required']);
    exit;
}

try {
    $subscribersCollection = $database->getDatabaseName() . '.subscribers';
    
    // Check if email already exists
    $filter = ['email' => $email];
    $existing = $database->findOne($subscribersCollection, $filter);
    
    if ($existing) {
        echo json_encode(['success' => false, 'message' => 'Email already subscribed']);
        exit;
    }
    
    // Add new subscriber
    $subscriber = [
        'email' => $email,
        'subscribed_at' => new MongoDB\BSON\UTCDateTime(),
        'status' => 'active',
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
    ];
    
    $bulk = new MongoDB\Driver\BulkWrite;
    $bulk->insert($subscriber);
    $database->getManager()->executeBulkWrite($subscribersCollection, $bulk);
    
    echo json_encode(['success' => true, 'message' => 'Subscribed successfully!']);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
