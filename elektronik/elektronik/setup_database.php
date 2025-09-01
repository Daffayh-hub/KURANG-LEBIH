<?php
// setup_database.php - Script to set up the database for toko_online
require_once 'config.php';

try {
    $pdo = getConnection();

    // Read the SQL file
    $sql = file_get_contents('database.sql');
    
    // Split into individual statements
    $statements = explode(';', $sql);
    
    // Execute each statement separately
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            try {
                $pdo->exec($statement);
                echo "Executed: " . substr($statement, 0, 50) . "...\n";
            } catch(PDOException $e) {
                echo "Warning: " . $e->getMessage() . "\n";
                // Continue with next statement
            }
        }
    }
    
    echo "Database setup completed successfully!\n";
    echo "You can now access the admin dashboard at: http://localhost/elektronik/admin/dashboard.php\n";
    
} catch(PDOException $e) {
    echo "Error setting up database: " . $e->getMessage() . "\n";
    echo "Make sure the database 'toko_online' exists and MySQL is running.\n";
}
?>
