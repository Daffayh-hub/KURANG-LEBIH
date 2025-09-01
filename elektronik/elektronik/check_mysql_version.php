<?php
// check_mysql_version.php - Script to check MySQL version
require_once 'config.php';

try {
    $pdo = getConnection();
    $version = $pdo->getAttribute(PDO::ATTR_SERVER_VERSION);
    echo "MySQL Server version: " . $version . "\n";
    
    // Check if IF NOT EXISTS is supported
    if (version_compare($version, '8.0.16', '>=')) {
        echo "IF NOT EXISTS syntax is supported\n";
    } else {
        echo "IF NOT EXISTS syntax may not be supported\n";
    }
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
