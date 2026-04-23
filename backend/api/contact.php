<?php
/** @noinspection PhpUndefinedClassInspection */
/** @noinspection PhpUndefinedNamespaceInspection */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!isset($data['name']) || !isset($data['email']) || !isset($data['subject']) || !isset($data['message'])) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

$name = trim($data['name']);
$email = trim($data['email']);
$subject = trim($data['subject']);
$message = trim($data['message']);

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address']);
    exit;
}

// Validate message length
if (strlen($message) < 10) {
    echo json_encode(['success' => false, 'message' => 'Message must be at least 10 characters']);
    exit;
}

try {
    $contactsCollection = $database->getDatabaseName() . '.contacts';
    
    // Save to database
    $contact = [
        'name' => $name,
        'email' => $email,
        'subject' => $subject,
        'message' => $message,
        'status' => 'unread',
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
        'created_at' => new MongoDB\BSON\UTCDateTime(),
        'read_at' => null
    ];
    
    $bulk = new MongoDB\Driver\BulkWrite;
    $contactId = $bulk->insert($contact);
    $result = $database->getManager()->executeBulkWrite($contactsCollection, $bulk);
    
    if ($result->getInsertedCount() > 0) {
        // Optional: Send email notification to admin
        $to = "admin@blognest.com";
        $email_subject = "New Contact Message: " . $subject;
        $email_message = "Name: $name\nEmail: $email\n\nMessage:\n$message";
        $headers = "From: $email\r\nReply-To: $email\r\n";
        
        // Uncomment to enable email notifications
        // mail($to, $email_subject, $email_message, $headers);
        
        echo json_encode([
            'success' => true,
            'message' => 'Message sent successfully! We will get back to you soon.',
            'contact_id' => (string)$contactId
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to save message']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>