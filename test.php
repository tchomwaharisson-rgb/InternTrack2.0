<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Server Test</h1>";

// Check PHP version
echo "<p>PHP Version: " . phpversion() . "</p>";

// Check if PDO is installed
echo "<p>PDO Extension: " . (extension_loaded('pdo_mysql') ? '✅ Yes' : '❌ No') . "</p>";

// Check database connection
try {
    require_once 'config/database.php';
    $db = new Database();
    $conn = $db->getConnection();
    echo "<p>Database Connection: ✅ Success</p>";
} catch (Exception $e) {
    echo "<p>Database Connection: ❌ Failed - " . $e->getMessage() . "</p>";
}

// List all files in directory
echo "<h2>Files in directory:</h2>";
$files = scandir(__DIR__);
echo "<ul>";
foreach ($files as $file) {
    if ($file != '.' && $file != '..') {
        echo "<li>" . $file . "</li>";
    }
}
echo "</ul>";
?>