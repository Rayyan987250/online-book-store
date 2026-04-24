<?php
/**
 * Database Connection Test Script
 * Run this to verify your database configuration is correct
 * 
 * Usage: php test-connection.php
 */

echo "========================================\n";
echo "  Database Connection Test\n";
echo "========================================\n\n";

// Load configuration
require_once __DIR__ . '/backend/config/config.php';

echo "Configuration:\n";
echo "  Host: " . DB_HOST . "\n";
echo "  Database: " . DB_NAME . "\n";
echo "  User: " . DB_USER . "\n";
echo "  Password: " . (DB_PASS ? str_repeat('*', strlen(DB_PASS)) : '(empty)') . "\n";
echo "  Charset: " . DB_CHARSET . "\n\n";

// Test connection
echo "Testing connection...\n";

try {
    $dsn = sprintf(
        'mysql:host=%s;charset=%s',
        DB_HOST,
        DB_CHARSET
    );
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    
    echo "✅ Successfully connected to MySQL server!\n\n";
    
    // Check if database exists
    echo "Checking database...\n";
    $stmt = $pdo->query("SHOW DATABASES LIKE '" . DB_NAME . "'");
    $dbExists = $stmt->fetch();
    
    if ($dbExists) {
        echo "✅ Database '" . DB_NAME . "' exists!\n\n";
        
        // Connect to the database
        $pdo->exec("USE " . DB_NAME);
        
        // Check tables
        echo "Checking tables...\n";
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        if (empty($tables)) {
            echo "⚠️  No tables found. You need to import database/schema.sql\n\n";
        } else {
            echo "✅ Found " . count($tables) . " tables:\n";
            foreach ($tables as $table) {
                $countStmt = $pdo->query("SELECT COUNT(*) FROM " . $table);
                $count = $countStmt->fetchColumn();
                echo "   - " . $table . " (" . $count . " rows)\n";
            }
            echo "\n";
            
            // Check indexes
            echo "Checking indexes...\n";
            $indexStmt = $pdo->query("
                SELECT TABLE_NAME, INDEX_NAME 
                FROM information_schema.STATISTICS 
                WHERE TABLE_SCHEMA = '" . DB_NAME . "' 
                AND INDEX_NAME != 'PRIMARY'
                GROUP BY TABLE_NAME, INDEX_NAME
            ");
            $indexes = $indexStmt->fetchAll();
            
            if (empty($indexes)) {
                echo "⚠️  No indexes found. You should import database/indexes.sql for better performance\n\n";
            } else {
                echo "✅ Found " . count($indexes) . " indexes:\n";
                foreach ($indexes as $index) {
                    echo "   - " . $index['TABLE_NAME'] . "." . $index['INDEX_NAME'] . "\n";
                }
                echo "\n";
            }
        }
        
        // Test Database class
        echo "Testing Database class...\n";
        require_once __DIR__ . '/backend/config/database.php';
        $db = Database::getConnection();
        echo "✅ Database class works correctly!\n\n";
        
        echo "========================================\n";
        echo "✅ ALL TESTS PASSED!\n";
        echo "========================================\n\n";
        echo "Your database is configured correctly.\n";
        echo "You can now start the server with:\n";
        echo "  php -S localhost:8000 -t public public/router.php\n\n";
        echo "Or double-click: start-server.bat\n\n";
        
    } else {
        echo "❌ Database '" . DB_NAME . "' does not exist!\n\n";
        echo "To create it:\n";
        echo "1. Open phpMyAdmin (http://localhost/phpmyadmin)\n";
        echo "2. Click 'New' and create database: " . DB_NAME . "\n";
        echo "3. Import database/schema.sql\n";
        echo "4. Import database/indexes.sql\n\n";
        echo "Or use MySQL command line:\n";
        echo "  mysql -u root -p < database/schema.sql\n";
        echo "  mysql -u root -p < database/indexes.sql\n\n";
    }
    
} catch (PDOException $e) {
    echo "❌ Connection failed!\n\n";
    echo "Error: " . $e->getMessage() . "\n\n";
    
    if (strpos($e->getMessage(), 'Access denied') !== false) {
        echo "This is a credentials problem. Check:\n";
        echo "1. Is MySQL running?\n";
        echo "2. Is the username correct? (DB_USER in config.php)\n";
        echo "3. Is the password correct? (DB_PASS in config.php)\n\n";
        echo "Try connecting manually:\n";
        echo "  mysql -u " . DB_USER . " -p\n\n";
    } elseif (strpos($e->getMessage(), 'Connection refused') !== false) {
        echo "MySQL server is not running. Start it:\n";
        echo "- XAMPP: Open XAMPP Control Panel and start MySQL\n";
        echo "- Standalone: net start MySQL80\n\n";
    } else {
        echo "Check your configuration in backend/config/config.php\n\n";
    }
}

echo "========================================\n";
