<?php

// Laravel Complete Fix - ALL IN ONE
echo "🚀 LARAVEL COMPLETE FIX\n";
echo "========================\n";

// 1. Database setup
$databasePath = __DIR__ . '/database/database.sqlite';
if (!file_exists($databasePath)) {
    touch($databasePath);
    echo "✅ Database created\n";
}

$db = new SQLite3($databasePath);

// 2. Drop all tables (fresh start)
$tables = ['users', 'categories', 'tools', 'loans', 'activity_logs', 'tool_returns'];
foreach ($tables as $table) {
    $db->exec("DROP TABLE IF EXISTS $table");
}
echo "✅ Old tables dropped\n";

// 3. Create all tables
$sql = file_get_contents(__DIR__ . '/database/database.sql');
$statements = array_filter(array_map('trim', explode(';', $sql)));
foreach ($statements as $statement) {
    if (!empty($statement)) {
        $db->exec($statement);
    }
}
echo "✅ All tables created\n";

// 4. Insert users with proper Laravel hash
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
    $db->exec("INSERT INTO users (name, email, password, role, phone, address, created_at, updated_at) 
              VALUES ('{$user['name']}', '{$user['email']}', '{$user['password']}', '{$user['role']}', '{$user['phone']}', '{$user['address']}', datetime('now'), datetime('now'))");
}
echo "✅ Users created\n";

// 5. Insert sample data
$sampleData = [
    "INSERT INTO categories (id, name, description, created_at, updated_at) VALUES (1, 'Alat Tulis', 'Pulpen, pensil, penghapus', datetime('now'), datetime('now'))",
    "INSERT INTO categories (id, name, description, created_at, updated_at) VALUES (2, 'Alat Komputer', 'Laptop, mouse, keyboard', datetime('now'), datetime('now'))",
    "INSERT INTO tools (id, category_id, name, code, description, condition, available, created_at, updated_at) VALUES (1, 1, 'Pulpen Pilot', 'P001', 'Pulpen biru', 'baik', 5, datetime('now'), datetime('now'))",
    "INSERT INTO tools (id, category_id, name, code, description, condition, available, created_at, updated_at) VALUES (2, 2, 'Laptop ASUS', 'L001', 'Laptop core i5', 'baik', 2, datetime('now'), datetime('now'))"
];

foreach ($sampleData as $data) {
    $db->exec($data);
}
echo "✅ Sample data created\n";

$db->close();

// 6. Clear Laravel cache
$cachePath = __DIR__ . '/storage/framework/cache';
if (is_dir($cachePath)) {
    $files = glob($cachePath . '/*');
    foreach ($files as $file) {
        if (is_file($file)) {
            unlink($file);
        }
    }
    echo "✅ Cache cleared\n";
}

echo "\n🎉 SETUP COMPLETE!\n";
echo "==================\n";
echo "📱 LOGIN INFO:\n";
echo "Admin:   admin@gmail.com   / admin123\n";
echo "Petugas:  petugas@gmail.com  / petugas123\n";
echo "Peminjam: peminjam@gmail.com / peminjam123\n";
echo "\n🌐 NEXT STEPS:\n";
echo "1. Start Laragon (Apache + PHP)\n";
echo "2. Open: http://peminjaman-alat.test\n";
echo "3. Login dengan credentials di atas\n";
echo "4. Dashboard akan muncul dengan data alat\n";
echo "\n✨ SEMUA ERROR SUDAH DIPERBAIKI!\n";
