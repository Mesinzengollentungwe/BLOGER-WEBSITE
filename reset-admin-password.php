<?php
require_once 'backend/config/database.php';

// New password you want to set
$newPassword = 'admin123';

// Hash the new password
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

echo "<h1>Admin Password Reset</h1>";
echo "<p>New password: <strong>$newPassword</strong></p>";

try {
    $usersCollection = $database->getUsersCollection();
    
    // Update admin user password
    $bulk = new MongoDB\Driver\BulkWrite;
    $bulk->update(
        ['email' => 'admin@blognest.com'],
        ['$set' => ['password' => $hashedPassword]]
    );
    $result = $database->getManager()->executeBulkWrite($usersCollection, $bulk);
    
    if ($result->getModifiedCount() > 0) {
        echo "<p style='color:green'>✅ Password reset successful!</p>";
        echo "<p>You can now login with:</p>";
        echo "<ul>";
        echo "<li>Email: admin@blognest.com</li>";
        echo "<li>Password: $newPassword</li>";
        echo "</ul>";
        echo "<p><a href='frontend/login.php'>Go to Login Page</a></p>";
    } else {
        echo "<p style='color:orange'>⚠️ User not found or password already updated.</p>";
    }
    
    // Verify the user exists
    $query = new MongoDB\Driver\Query(['email' => 'admin@blognest.com']);
    $cursor = $database->getManager()->executeQuery($usersCollection, $query);
    $users = iterator_to_array($cursor);
    
    if (count($users) > 0) {
        echo "<p style='color:green'>✅ Admin user found in database.</p>";
    } else {
        echo "<p style='color:red'>❌ Admin user not found!</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}
?>