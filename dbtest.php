<?php
// Database connection test
echo "Testing database connections...<br>";

// Test 1: aitf-mcl with aitf database
try {
    $pdo = new PDO('mysql:host=localhost;dbname=aitf', 'aitf-mcl', 'aitfmcl');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✓ Connection successful: aitf-mcl@aitf<br>";
} catch (PDOException $e) {
    echo "✗ Failed: aitf-mcl@aitf - " . $e->getMessage() . "<br>";
}

// Test 2: aitf-mcl with varkly_web database
try {
    $pdo = new PDO('mysql:host=localhost;dbname=varkly_web', 'aitf-mcl', 'aitfmcl');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✓ Connection successful: aitf-mcl@varkly_web<br>";
} catch (PDOException $e) {
    echo "✗ Failed: aitf-mcl@varkly_web - " . $e->getMessage() . "<br>";
}

// Test 3: root with aitf database
try {
    $pdo = new PDO('mysql:host=localhost;dbname=aitf', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✓ Connection successful: root@aitf<br>";
} catch (PDOException $e) {
    echo "✗ Failed: root@aitf - " . $e->getMessage() . "<br>";
}

// Test 4: root with varkly_web database
try {
    $pdo = new PDO('mysql:host=localhost;dbname=varkly_web', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✓ Connection successful: root@varkly_web<br>";
} catch (PDOException $e) {
    echo "✗ Failed: root@varkly_web - " . $e->getMessage() . "<br>";
}

// List available databases
try {
    $pdo = new PDO('mysql:host=localhost', 'root', '');
    $stmt = $pdo->query('SHOW DATABASES');
    echo "<br>Available databases:<br>";
    while ($row = $stmt->fetch()) {
        echo "- " . $row[0] . "<br>";
    }
} catch (PDOException $e) {
    echo "Could not list databases: " . $e->getMessage() . "<br>";
}
?>
