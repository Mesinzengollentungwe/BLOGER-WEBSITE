<?php
/** @noinspection PhpUndefinedClassInspection */
/** @noinspection PhpUndefinedNamespaceInspection */

session_start();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: http://localhost:8000');
header('Access-Control-Allow-Methods: POST, PUT, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Credentials: true');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

// Check if admin
$user_role = $_SESSION['user_role'] ?? 'user';
if ($user_role !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Admin access required']);
    exit;
}

if (!isset($data['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User ID required']);
    exit;
}

try {
    $usersCollection = $database->getUsersCollection();
    $objectId = new MongoDB\BSON\ObjectId($data['user_id']);
    
    // Find user
    $query = new MongoDB\Driver\Query(['_id' => $objectId]);
    $cursor = $database->getManager()->executeQuery($usersCollection, $query);
    $users = iterator_to_array($cursor);
    
    if (count($users) === 0) {
        echo json_encode(['success' => false, 'message' => 'User not found']);
        exit;
    }
    
    // Update user
    $updateData = [];
    
    if (isset($data['name'])) $updateData['name'] = $data['name'];
    if (isset($data['email'])) $updateData['email'] = $data['email'];
    if (isset($data['bio'])) $updateData['bio'] = $data['bio'];
    if (isset($data['role'])) $updateData['role'] = $data['role'];
    
    if (isset($data['password']) && !empty($data['password'])) {
        $updateData['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
    }
    
    if (empty($updateData)) {
        echo json_encode(['success' => false, 'message' => 'No fields to update']);
        exit;
    }
    
    $bulk = new MongoDB\Driver\BulkWrite;
    $bulk->update(
        ['_id' => $objectId],
        ['$set' => $updateData]
    );
    
    $result = $database->getManager()->executeBulkWrite($usersCollection, $bulk);
    
    if ($result->getModifiedCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'User updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'No changes made']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>