<?php

// DIAGNOSTIC - Check why script not running
echo "=== DIAGNOSTIC CHECK ===\n";
echo "=======================\n";

// 1. Check PHP Version
echo "PHP Version: " . phpversion() . "\n";

// 2. Check Database Connection
$databasePath = __DIR__ . '/database/database.sqlite';
echo "Database Path: " . $databasePath . "\n";
echo "Database Exists: " . (file_exists($databasePath) ? "YES" : "NO") . "\n";

// 3. Check if SQLite3 is available
if (extension_loaded('sqlite3')) {
    echo "SQLite3 Extension: AVAILABLE\n";
} else {
    echo "SQLite3 Extension: NOT AVAILABLE\n";
}

// 4. Check Storage Directories
$dirs = [
    __DIR__ . '/storage/framework/cache',
    __DIR__ . '/storage/framework/sessions',
    __DIR__ . '/storage/framework/views',
    __DIR__ . '/storage/logs'
];

echo "\nStorage Directories:\n";
foreach ($dirs as $dir) {
    echo "- " . $dir . ": " . (is_dir($dir) ? "EXISTS" : "MISSING") . "\n";
}

// 5. Check if we can write to database
if (file_exists($databasePath)) {
    try {
        $db = new SQLite3($databasePath);
        echo "Database Connection: SUCCESS\n";
        
        // Check tables
        $result = $db->query("SELECT name FROM sqlite_master WHERE type='table'");
        $tables = [];
        while ($row = $result->fetchArray()) {
            $tables[] = $row['name'];
        }
        echo "Tables: " . implode(', ', $tables) . "\n";
        
        // Check tools count
        $result = $db->query("SELECT COUNT(*) as count FROM tools");
        $count = $result->fetchArray();
        echo "Tools Count: " . $count['count'] . "\n";
        
        $db->close();
    } catch (Exception $e) {
        echo "Database Connection: FAILED - " . $e->getMessage() . "\n";
    }
}

echo "\n=== SOLUTIONS ===\n";
echo "1. If SQLite3 not available: Enable SQLite3 extension in php.ini\n";
echo "2. If database missing: Run http://peminjaman-alat.test/FIX_TOOLS_MENU_COMPLETE.php\n";
echo "3. If storage missing: Create directories manually\n";
echo "4. If script not running: Check Laragon status\n";
echo "\n=== NEXT STEPS ===\n";
echo "1. Start Laragon (Apache + PHP)\n";
echo "2. Open: http://peminjaman-alat.test/DIAGNOSTIC.php\n";
echo "3. Follow the solutions above\n";
