<?php
session_start();
include_once 'dbConnect.php';

echo "<h2>Login Debug - Live Server</h2>";

// Test database connection
if ($db) {
    echo "<p style='color: green;'>✓ Database connected</p>";
    
    // Check user table
    try {
        $stmt = $db->query("SELECT COUNT(*) as count FROM user");
        $count = $stmt->fetch()['count'];
        echo "<p>Total users: " . $count . "</p>";
        
        // Check admin user
        $stmt = $db->prepare("SELECT * FROM user WHERE LOWER(email_id) = LOWER(:email)");
        $stmt->execute([':email' => 'admin@varkley.com']);
        $admin = $stmt->fetch();
        
        if ($admin) {
            echo "<h3>Admin User Found:</h3>";
            echo "<pre>";
            echo "ID: " . $admin['user_id'] . "\n";
            echo "Name: " . $admin['user_name'] . "\n";
            echo "Email: " . $admin['email_id'] . "\n";
            echo "Role: " . $admin['role'] . "\n";
            echo "Password Hash: " . substr($admin['password'], 0, 30) . "...\n";
            echo "</pre>";
            
            // Test password verification
            $testPassword = 'Admin@123';
            if (password_verify($testPassword, $admin['password'])) {
                echo "<p style='color: green;'>✓ Password verification SUCCESS</p>";
            } else {
                echo "<p style='color: red;'>✗ Password verification FAILED</p>";
                
                // Check if it's plain text
                if ($admin['password'] === $testPassword) {
                    echo "<p style='color: orange;'>⚠ Password is plain text - updating to hash</p>";
                    $newHash = password_hash($testPassword, PASSWORD_DEFAULT);
                    $update = $db->prepare("UPDATE user SET password = :pwd WHERE user_id = :id");
                    $update->execute([':pwd' => $newHash, ':id' => $admin['user_id']]);
                    echo "<p style='color: green;'>✓ Password updated to hash</p>";
                } else {
                    echo "<p style='color: orange;'>⚠ Resetting password to default</p>";
                    $newHash = password_hash($testPassword, PASSWORD_DEFAULT);
                    $update = $db->prepare("UPDATE user SET password = :pwd WHERE user_id = :id");
                    $update->execute([':pwd' => $newHash, ':id' => $admin['user_id']]);
                    echo "<p style='color: green;'>✓ Password reset to default</p>";
                }
            }
            
            // Test login simulation
            echo "<h3>Login Simulation:</h3>";
            $userLogin = "SELECT user_id, user_name, abbreviation, email_id, password, role FROM user WHERE LOWER(email_id) = LOWER(:useremail) LIMIT 1";
            $statement = $db->prepare($userLogin);
            $postedEmail = 'admin@varkley.com';
            $inputPassword = 'Admin@123';
            $statement->bindParam(':useremail', $postedEmail);
            $statement->execute();
            $row = $statement->fetch();
            
            if ($row) {
                echo "<p style='color: green;'>✓ User found in database</p>";
                
                // Test password verification
                $passwordOk = false;
                if (!empty($row['password']) && password_verify($inputPassword, $row['password'])) {
                    $passwordOk = true;
                    echo "<p style='color: green;'>✓ Hashed password verification SUCCESS</p>";
                } elseif (hash_equals($row['password'], $inputPassword)) {
                    $passwordOk = true;
                    echo "<p style='color: orange;'>⚠ Plain text password verification SUCCESS</p>";
                } else {
                    echo "<p style='color: red;'>✗ Password verification FAILED</p>";
                }
                
                if ($passwordOk) {
                    echo "<p style='color: green;'>✓ Login would be SUCCESSFUL</p>";
                    echo "<p>Session data would be set:</p>";
                    echo "<pre>";
                    echo "username: " . $row['user_name'] . "\n";
                    echo "id: " . $row['user_id'] . "\n";
                    echo "role: " . $row['role'] . "\n";
                    echo "abbreviation: " . $row['abbreviation'] . "\n";
                    echo "</pre>";
                }
            } else {
                echo "<p style='color: red;'>✗ User NOT found in database</p>";
            }
            
        } else {
            echo "<p style='color: red;'>✗ Admin user NOT found</p>";
            
            // Create admin user
            echo "<p>Creating admin user...</p>";
            $seedPassword = password_hash('Admin@123', PASSWORD_DEFAULT);
            $seed = $db->prepare("INSERT INTO user (user_name, abbreviation, email_id, password, role) VALUES (?, ?, ?, ?, ?)");
            if ($seed->execute(['Administrator', 'ADM', 'admin@varkley.com', $seedPassword, 'Admin'])) {
                echo "<p style='color: green;'>✓ Admin user created</p>";
            } else {
                echo "<p style='color: red;'>✗ Failed to create admin user</p>";
            }
        }
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    }
    
} else {
    echo "<p style='color: red;'>✗ Database connection FAILED</p>";
    echo "<p>Check database credentials and server status</p>";
}

echo "<hr>";
echo "<p><a href='loginSelection.php'>Go to Login Page</a></p>";
?>
