<?php
// run_database_update.php - Script to update database structure
require_once 'config.php';

try {
    $pdo = getConnection();

    // Read the update SQL file
    $sql = file_get_contents(__DIR__ . '/update_database_structure.sql');
    
    if ($sql === false) {
        die("Error: Cannot read update_database_structure.sql file");
    }
    
    // Split into individual statements
    $statements = explode(';', $sql);
    
    echo "<h2>Running Database Update</h2>";
    echo "<pre>";
    
    // Execute each statement separately
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            try {
                $pdo->exec($statement);
                echo "✓ Executed: " . substr($statement, 0, 100) . "...\n";
            } catch(PDOException $e) {
                echo "⚠ Warning: " . $e->getMessage() . "\n";
                // Continue with next statement
            }
        }
    }
    
    echo "\nDatabase update completed!\n";
    echo "You can now access the add stock functionality at: http://localhost/elektronik/admin/add_stock.php\n";
    echo "</pre>";
    
} catch(PDOException $e) {
    echo "<h2>Error updating database</h2>";
    echo "<pre>Error: " . $e->getMessage() . "\n";
    echo "Make sure the database 'toko_online' exists and MySQL is running.</pre>";
}
?>
