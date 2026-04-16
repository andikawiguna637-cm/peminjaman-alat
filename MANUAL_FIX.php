<?php

// MANUAL FIX - Step by Step Solution
echo "=== MANUAL FIX - STEP BY STEP ===\n";
echo "===============================\n";

// Step 1: Create Database
echo "Step 1: Creating database...\n";
$databasePath = __DIR__ . '/database/database.sqlite';
if (!file_exists($databasePath)) {
    touch($databasePath);
    echo "Database file created\n";
} else {
    echo "Database file exists\n";
}

// Step 2: Connect to Database
echo "Step 2: Connecting to database...\n";
try {
    $db = new SQLite3($databasePath);
    echo "Database connection: SUCCESS\n";
} catch (Exception $e) {
    echo "Database connection: FAILED - " . $e->getMessage() . "\n";
    echo "Solution: Check if SQLite3 extension is enabled in php.ini\n";
    exit;
}

// Step 3: Create Tables
echo "Step 3: Creating tables...\n";
$queries = [
    'CREATE TABLE IF NOT EXISTS "users" (
        "id" INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
        "name" VARCHAR(255) NOT NULL,
        "email" VARCHAR(255) UNIQUE NOT NULL,
        "email_verified_at" DATETIME,
        "password" VARCHAR(255) NOT NULL,
        "remember_token" VARCHAR(100),
        "role" VARCHAR(20) DEFAULT "peminjam" NOT NULL,
        "phone" VARCHAR(20),
        "address" TEXT,
        "created_at" DATETIME NOT NULL,
        "updated_at" DATETIME NOT NULL
    )',
    'CREATE TABLE IF NOT EXISTS "categories" (
        "id" INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
        "name" VARCHAR(255) NOT NULL,
        "description" TEXT,
        "created_at" DATETIME NOT NULL,
        "updated_at" DATETIME NOT NULL
    )',
    'CREATE TABLE IF NOT EXISTS "tools" (
        "id" INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
        "category_id" INTEGER NOT NULL,
        "name" VARCHAR(255) NOT NULL,
        "code" VARCHAR(50) UNIQUE NOT NULL,
        "description" TEXT,
        "condition" VARCHAR(20) DEFAULT "baik" NOT NULL,
        "available" INTEGER DEFAULT 1 NOT NULL,
        "image" VARCHAR(255),
        "created_at" DATETIME NOT NULL,
        "updated_at" DATETIME NOT NULL,
        FOREIGN KEY ("category_id") REFERENCES "categories" ("id")
    )'
];

foreach ($queries as $query) {
    try {
        $db->exec($query);
        echo "Table created: SUCCESS\n";
    } catch (Exception $e) {
        echo "Table creation: FAILED - " . $e->getMessage() . "\n";
    }
}

// Step 4: Insert Categories
echo "Step 4: Inserting categories...\n";
$categories = [
    [1, 'Alat Tulis', 'Pulpen, pensil, penghapus, dll'],
    [2, 'Alat Komputer', 'Laptop, mouse, keyboard, dll'],
    [3, 'Alat Olahraga', 'Bola, raket, net, dll']
];

foreach ($categories as $category) {
    try {
        $db->exec("INSERT INTO categories (id, name, description, created_at, updated_at) 
                  VALUES ({$category[0]}, '{$category[1]}', '{$category[2]}', datetime('now'), datetime('now'))");
        echo "Category inserted: {$category[1]}\n";
    } catch (Exception $e) {
        echo "Category insertion: FAILED - " . $e->getMessage() . "\n";
    }
}

// Step 5: Insert Tools
echo "Step 5: Inserting tools...\n";
$tools = [
    [1, 1, 'Pulpen Pilot', 'P001', 'Pulpen biru tinta hitam', 'baik', 5],
    [2, 1, 'Pensil 2B', 'P002', 'Pensil kayu standar', 'baik', 10],
    [3, 1, 'Penggaris', 'P003', 'Penggaris plastik', 'baik', 15],
    [4, 2, 'Laptop ASUS', 'L001', 'Laptop core i5 RAM 8GB', 'baik', 2],
    [5, 2, 'Mouse Logitech', 'M001', 'Mouse wireless', 'baik', 8],
    [6, 3, 'Bola Voli', 'B001', 'Bola voli Mikasa', 'baik', 4]
];

foreach ($tools as $tool) {
    try {
        $db->exec("INSERT INTO tools (category_id, name, code, description, condition, available, created_at, updated_at) 
                  VALUES ({$tool[1]}, '{$tool[2]}', '{$tool[3]}', '{$tool[4]}', '{$tool[5]}', {$tool[6]}, datetime('now'), datetime('now'))");
        echo "Tool inserted: {$tool[2]}\n";
    } catch (Exception $e) {
        echo "Tool insertion: FAILED - " . $e->getMessage() . "\n";
    }
}

// Step 6: Insert Users
echo "Step 6: Inserting users...\n";
$users = [
    [
        'name' => 'Administrator Sistem',
        'email' => 'admin@gmail.com',
        'password' => password_hash('admin123', PASSWORD_DEFAULT),
        'role' => 'admin',
        'phone' => '08123456789',
        'address' => 'Jakarta, Indonesia'
    ],
    [
        'name' => 'Petugas Peminjaman',
        'email' => 'petugas@gmail.com',
        'password' => password_hash('petugas123', PASSWORD_DEFAULT),
        'role' => 'petugas',
        'phone' => '08123456788',
        'address' => 'Bandung, Indonesia'
    ],
    [
        'name' => 'Peminjam Alat',
        'email' => 'peminjam@gmail.com',
        'password' => password_hash('peminjam123', PASSWORD_DEFAULT),
        'role' => 'peminjam',
        'phone' => '08123456787',
        'address' => 'Surabaya, Indonesia'
    ]
];

foreach ($users as $user) {
    try {
        $db->exec("INSERT INTO users (name, email, password, role, phone, address, created_at, updated_at) 
                  VALUES ('{$user['name']}', '{$user['email']}', '{$user['password']}', '{$user['role']}', '{$user['phone']}', '{$user['address']}', datetime('now'), datetime('now'))");
        echo "User inserted: {$user['name']}\n";
    } catch (Exception $e) {
        echo "User insertion: FAILED - " . $e->getMessage() . "\n";
    }
}

$db->close();

// Step 7: Create Storage Directories
echo "Step 7: Creating storage directories...\n";
$dirs = [
    __DIR__ . '/storage/framework/cache',
    __DIR__ . '/storage/framework/sessions',
    __DIR__ . '/storage/framework/views',
    __DIR__ . '/storage/logs'
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
        echo "Directory created: " . basename($dir) . "\n";
    } else {
        echo "Directory exists: " . basename($dir) . "\n";
    }
}

echo "\n=== MANUAL FIX COMPLETE ===\n";
echo "=========================\n";
echo "Database: READY\n";
echo "Tables: CREATED\n";
echo "Categories: INSERTED\n";
echo "Tools: INSERTED\n";
echo "Users: INSERTED\n";
echo "Storage: READY\n";
echo "\nLOGIN CREDENTIALS:\n";
echo "Admin: admin@gmail.com / admin123\n";
echo "Petugas: petugas@gmail.com / petugas123\n";
echo "Peminjam: peminjam@gmail.com / peminjam123\n";
echo "\nNEXT STEPS:\n";
echo "1. Start Laragon (Apache + PHP)\n";
echo "2. Open: http://peminjaman-alat.test\n";
echo "3. Login with credentials above\n";
echo "4. Check tools menu\n";
echo "\nIf still not working, check:\n";
echo "- Laragon status (Apache + PHP should be ON)\n";
echo "- SQLite3 extension in php.ini\n";
echo "- File permissions\n";
