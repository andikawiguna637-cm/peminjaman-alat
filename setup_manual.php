<?php

// Manual database setup for Laravel
echo "=== Manual Database Setup ===\n";

// Create database if not exists
$databasePath = __DIR__ . '/database/database.sqlite';
if (!file_exists($databasePath)) {
    touch($databasePath);
    echo "✅ Database created: " . $databasePath . "\n";
} else {
    echo "✅ Database exists: " . $databasePath . "\n";
}

// Import SQL
$sqlFile = __DIR__ . '/database/database.sql';
if (file_exists($sqlFile)) {
    $db = new SQLite3($databasePath);
    $sql = file_get_contents($sqlFile);
    
    // Execute SQL statements
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    foreach ($statements as $statement) {
        if (!empty($statement)) {
            $db->exec($statement);
        }
    }
    
    echo "✅ Database tables and data imported\n";
    $db->close();
}

echo "\n=== LOGIN CREDENTIALS ===\n";
echo "Admin: admin@gmail.com / admin123\n";
echo "Petugas: petugas@gmail.com / petugas123\n";
echo "Peminjam: peminjam@gmail.com / peminjam123\n";
echo "\n=== NEXT STEPS ===\n";
echo "1. Start Laragon (Apache + PHP)\n";
echo "2. Open browser: http://peminjaman-alat.test\n";
echo "3. Login with credentials above\n";
echo "4. If still error, check: storage/logs/laravel.log\n";
