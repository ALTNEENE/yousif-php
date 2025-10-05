<?php
// Script to add tables to hotel_app database
// Run this in your browser: http://localhost/project/add_tables.php

echo "<h2>Adding Tables to Hotel App Database</h2>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    .success { color: green; }
    .error { color: red; }
    .info { color: blue; }
</style>";

try {
    // Connect to MySQL server (without specifying database)
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    
    $pdo = new PDO("mysql:host={$host};charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    echo "<p class='success'>✅ Connected to MySQL server</p>";
    
    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS hotel_app CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    echo "<p class='success'>✅ Database 'hotel_app' created or already exists</p>";
    
    // Switch to hotel_app database
    $pdo->exec("USE hotel_app");
    echo "<p class='info'>📋 Using database 'hotel_app'</p>";
    
    // Read the schema file
    $schemaFile = __DIR__ . '/schema.sql';
    if (!file_exists($schemaFile)) {
        throw new Exception("Schema file not found: " . $schemaFile);
    }
    
    $schema = file_get_contents($schemaFile);
    echo "<p class='info'>📄 Schema file loaded</p>";
    
    // Split schema into individual SQL statements
    $statements = [];
    $lines = explode("\n", $schema);
    $currentStatement = '';
    
    foreach ($lines as $line) {
        $line = trim($line);
        
        // Skip comments and empty lines
        if (empty($line) || strpos($line, '--') === 0) {
            continue;
        }
        
        $currentStatement .= $line . "\n";
        
        // If line ends with semicolon, it's a complete statement
        if (substr($line, -1) === ';') {
            $statements[] = trim($currentStatement);
            $currentStatement = '';
        }
    }
    
    echo "<p class='info'>🔧 Found " . count($statements) . " SQL statements to execute</p>";
    
    // Execute each statement
    $tablesCreated = [];
    foreach ($statements as $index => $statement) {
        if (!empty($statement)) {
            try {
                $pdo->exec($statement);
                
                // Extract table name from CREATE TABLE statement
                if (preg_match('/CREATE TABLE.*?`?(\w+)`?/i', $statement, $matches)) {
                    $tableName = $matches[1];
                    $tablesCreated[] = $tableName;
                    echo "<p class='success'>✅ Created table: {$tableName}</p>";
                } else {
                    echo "<p class='success'>✅ Executed statement " . ($index + 1) . "</p>";
                }
            } catch (PDOException $e) {
                echo "<p class='error'>❌ Error executing statement " . ($index + 1) . ": " . htmlspecialchars($e->getMessage()) . "</p>";
            }
        }
    }
    
    // Verify tables were created
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "<h3>📋 Tables in hotel_app database:</h3>";
    echo "<ul>";
    foreach ($tables as $table) {
        echo "<li class='success'>{$table}</li>";
    }
    echo "</ul>";
    
    // Show table structures
    echo "<h3>🔍 Table Structures:</h3>";
    foreach ($tables as $table) {
        echo "<h4>{$table}:</h4>";
        $columns = $pdo->query("DESCRIBE {$table}")->fetchAll();
        echo "<table border='1' style='border-collapse: collapse; margin-bottom: 20px;'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        foreach ($columns as $column) {
            echo "<tr>";
            echo "<td>{$column['Field']}</td>";
            echo "<td>{$column['Type']}</td>";
            echo "<td>{$column['Null']}</td>";
            echo "<td>{$column['Key']}</td>";
            echo "<td>{$column['Default']}</td>";
            echo "<td>{$column['Extra']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    echo "<h3 class='success'>🎉 Database setup complete!</h3>";
    echo "<p><a href='index.php' style='background: #007cba; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Hotel Management System</a></p>";
    
} catch (Exception $e) {
    echo "<p class='error'>❌ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Make sure:</p>";
    echo "<ul>";
    echo "<li>XAMPP MySQL service is running</li>";
    echo "<li>MySQL is accessible on localhost:3306</li>";
    echo "<li>Username 'root' has proper permissions</li>";
    echo "</ul>";
}
?>
