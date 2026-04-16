<?php

// Laravel Quick Fix Script
echo "=== LARAVEL QUICK FIX ===\n";

// 1. Create database
$databasePath = __DIR__ . '/database/database.sqlite';
if (!file_exists($databasePath)) {
    touch($databasePath);
    echo "✅ Database created\n";
}

// 2. Create tables using SQLite
$db = new SQLite3($databasePath);

// Create users table
$db->exec('
CREATE TABLE IF NOT EXISTS "users" (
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
)');

// Create categories table
$db->exec('
CREATE TABLE IF NOT EXISTS "categories" (
    "id" INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    "name" VARCHAR(255) NOT NULL,
    "description" TEXT,
    "created_at" DATETIME NOT NULL,
    "updated_at" DATETIME NOT NULL
)');

// Create tools table
$db->exec('
CREATE TABLE IF NOT EXISTS "tools" (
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
)');

// Create loans table
$db->exec('
CREATE TABLE IF NOT EXISTS "loans" (
    "id" INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    "user_id" INTEGER NOT NULL,
    "tool_id" INTEGER NOT NULL,
    "approved_by" INTEGER,
    "loan_date" DATETIME NOT NULL,
    "due_date" DATETIME NOT NULL,
    "return_date" DATETIME,
    "status" VARCHAR(20) DEFAULT "pending" NOT NULL,
    "notes" TEXT,
    "created_at" DATETIME NOT NULL,
    "updated_at" DATETIME NOT NULL,
    FOREIGN KEY ("user_id") REFERENCES "users" ("id"),
    FOREIGN KEY ("tool_id") REFERENCES "tools" ("id"),
    FOREIGN KEY ("approved_by") REFERENCES "users" ("id")
)');

// Create activity_logs table
$db->exec('
CREATE TABLE IF NOT EXISTS "activity_logs" (
    "id" INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    "user_id" INTEGER NOT NULL,
    "action" VARCHAR(255) NOT NULL,
    "description" TEXT,
    "created_at" DATETIME NOT NULL,
    "updated_at" DATETIME NOT NULL,
    FOREIGN KEY ("user_id") REFERENCES "users" ("id")
)');

// Create tool_returns table
$db->exec('
CREATE TABLE IF NOT EXISTS "tool_returns" (
    "id" INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    "loan_id" INTEGER NOT NULL,
    "processed_by" INTEGER NOT NULL,
    "return_date" DATETIME NOT NULL,
    "condition" VARCHAR(20) DEFAULT "baik" NOT NULL,
    "notes" TEXT,
    "created_at" DATETIME NOT NULL,
    "updated_at" DATETIME NOT NULL,
    FOREIGN KEY ("loan_id") REFERENCES "loans" ("id"),
    FOREIGN KEY ("processed_by") REFERENCES "users" ("id")
)');

echo "✅ All tables created\n";

// 3. Insert default data
// Categories
$db->exec('INSERT OR REPLACE INTO "categories" ("id", "name", "description", "created_at", "updated_at") VALUES
(1, "Alat Tulis", "Pulpen, pensil, penghapus, dll", datetime("now"), datetime("now")),
(2, "Alat Komputer", "Laptop, mouse, keyboard, dll", datetime("now"), datetime("now")),
(3, "Alat Olahraga", "Bola, raket, net, dll", datetime("now"), datetime("now"))');

// Tools
$db->exec('INSERT OR REPLACE INTO "tools" ("id", "category_id", "name", "code", "description", "condition", "available", "created_at", "updated_at") VALUES
(1, 1, "Pulpen Pilot", "P001", "Pulpen biru tinta hitam", "baik", 5, datetime("now"), datetime("now")),
(2, 1, "Pensil 2B", "P002", "Pensil kayu standar", "baik", 10, datetime("now"), datetime("now")),
(3, 2, "Laptop ASUS", "L001", "Laptop core i5 RAM 8GB", "baik", 2, datetime("now"), datetime("now")),
(4, 2, "Mouse Logitech", "M001", "Mouse wireless", "baik", 3, datetime("now"), datetime("now"))');

// Users with proper password hash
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
    $db->exec("INSERT OR REPLACE INTO users (name, email, password, role, phone, address, created_at, updated_at) 
              VALUES ('{$user['name']}', '{$user['email']}', '{$user['password']}', '{$user['role']}', '{$user['phone']}', '{$user['address']}', datetime('now'), datetime('now'))");
}

$db->close();

echo "✅ Default data inserted\n";
echo "\n=== SETUP COMPLETE ===\n";
echo "🌐 Buka: http://peminjaman-alat.test/login\n";
echo "👤 Login:\n";
echo "   Admin: admin@gmail.com / admin123\n";
echo "   Petugas: petugas@gmail.com / petugas123\n";
echo "   Peminjam: peminjam@gmail.com / peminjam123\n";
echo "\n✨ System siap digunakan!\n";
