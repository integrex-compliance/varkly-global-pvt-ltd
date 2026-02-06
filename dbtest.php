<?php
// Enhanced database connection test
echo "Testing multiple database connections...<br>";

$possibleDatabases = ['varkly_web', 'aitf_web', 'aitf', 'varklyglobal', 'varkly'];
$possibleUsers = [
    ['aitf-mcl', 'aitfmcl'],
    ['root', ''],
    ['root', 'root'],
    ['varkly_web', 'password'],
    ['varkly_web', 'varkly123'],
    ['aitfgroup', 'aitfgroup'],
    ['aitfgroup_varkly', 'password'],
    ['localhost', ''],
];

$workingConnections = [];

foreach ($possibleDatabases as $db) {
    foreach ($possibleUsers as $user) {
        $username = $user[0];
        $password = $user[1];
        
        try {
            $pdo = new PDO("mysql:host=localhost;dbname=$db", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            echo "✓ SUCCESS: $username@$db with password '$password'<br>";
            $workingConnections[] = ['db' => $db, 'user' => $username, 'pass' => $password];
            
            // Test if we can query tables
            $stmt = $pdo->query("SHOW TABLES");
            $tableCount = $stmt->rowCount();
            echo "  └─ Tables found: $tableCount<br>";
            
        } catch (PDOException $e) {
            // Silently fail for this test
        }
    }
}

if (empty($workingConnections)) {
    echo "<br><strong>❌ No working database connections found!</strong><br>";
    echo "Please check your hosting control panel for correct database credentials.<br>";
    
    // Try to connect without database to list available databases
    echo "<br>Trying to list available databases...<br>";
    foreach (['root', 'aitf-mcl', 'varkly_web'] as $user) {
        try {
            $pdo = new PDO('mysql:host=localhost', $user, '');
            $stmt = $pdo->query('SHOW DATABASES');
            echo "✓ Connected as $user (no password). Available databases:<br>";
            while ($row = $stmt->fetch()) {
                echo "  - " . $row[0] . "<br>";
            }
            break;
        } catch (PDOException $e) {
            echo "✗ Failed to connect as $user: " . $e->getMessage() . "<br>";
        }
    }
} else {
    echo "<br><strong>✅ Found working connections!</strong><br>";
    echo "Update your dbConnect.php with one of these configurations:<br>";
    foreach ($workingConnections as $conn) {
        echo "\$hostname = 'mysql:host=localhost;dbname={$conn['db']};charset=utf8';<br>";
        echo "\$primaryUser = '{$conn['user']}';<br>";
        echo "\$primaryPass = '{$conn['pass']}';<br><br>";
    }
}
?>
