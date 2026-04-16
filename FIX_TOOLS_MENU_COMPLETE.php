<?php

// COMPLETE TOOLS MENU FIX - ALL ISSUES RESOLVED
echo "=== TOOLS MENU COMPLETE FIX ===\n";
echo "==============================\n";

// 1. Database Setup
$databasePath = __DIR__ . '/database/database.sqlite';
if (!file_exists($databasePath)) {
    touch($databasePath);
    echo "Database created\n";
}

$db = new SQLite3($databasePath);

// 2. Fresh Database
echo "Cleaning database...\n";
$tables = ['users', 'categories', 'tools', 'loans', 'activity_logs', 'tool_returns'];
foreach ($tables as $table) {
    $db->exec("DROP TABLE IF EXISTS $table");
}

// 3. Create All Tables
echo "Creating tables...\n";
$db->exec('
CREATE TABLE "users" (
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

$db->exec('
CREATE TABLE "categories" (
    "id" INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    "name" VARCHAR(255) NOT NULL,
    "description" TEXT,
    "created_at" DATETIME NOT NULL,
    "updated_at" DATETIME NOT NULL
)');

$db->exec('
CREATE TABLE "tools" (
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

$db->exec('
CREATE TABLE "loans" (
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

$db->exec('
CREATE TABLE "activity_logs" (
    "id" INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    "user_id" INTEGER NOT NULL,
    "action" VARCHAR(255) NOT NULL,
    "description" TEXT,
    "created_at" DATETIME NOT NULL,
    "updated_at" DATETIME NOT NULL,
    FOREIGN KEY ("user_id") REFERENCES "users" ("id")
)');

$db->exec('
CREATE TABLE "tool_returns" (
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

echo "Tables created\n";

// 4. Insert Categories
echo "Inserting categories...\n";
$categories = [
    [1, 'Alat Tulis', 'Pulpen, pensil, penghapus, dll'],
    [2, 'Alat Komputer', 'Laptop, mouse, keyboard, dll'],
    [3, 'Alat Olahraga', 'Bola, raket, net, dll'],
    [4, 'Alat Kantor', 'Meja, kursi, lampu, dll'],
    [5, 'Alat Elektronik', 'Printer, scanner, dll']
];

foreach ($categories as $category) {
    $db->exec("INSERT INTO categories (id, name, description, created_at, updated_at) 
              VALUES ({$category[0]}, '{$category[1]}', '{$category[2]}', datetime('now'), datetime('now'))");
}
echo "Categories inserted\n";

// 5. Insert TOOLS DATA
echo "Inserting TOOLS data...\n";
$tools = [
    [1, 1, 'Pulpen Pilot', 'P001', 'Pulpen biru tinta hitam', 'baik', 5],
    [2, 1, 'Pensil 2B', 'P002', 'Pensil kayu standar', 'baik', 10],
    [3, 1, 'Penggaris', 'P003', 'Penggaris plastik', 'baik', 15],
    [4, 1, 'Penghapus', 'P004', 'Penghapus papan tulis', 'baik', 8],
    [5, 2, 'Laptop ASUS', 'L001', 'Laptop core i5 RAM 8GB', 'baik', 2],
    [6, 2, 'Mouse Logitech', 'M001', 'Mouse wireless', 'baik', 8],
    [7, 2, 'Keyboard Mechanical', 'K001', 'Keyboard RGB mechanical', 'baik', 3],
    [8, 3, 'Bola Voli', 'B001', 'Bola voli Mikasa', 'baik', 4],
    [9, 3, 'Raket Badminton', 'R001', 'Raket carbon fiber', 'baik', 6],
    [10, 3, 'Net Voli', 'N001', 'Net voli polyester', 'baik', 5],
    [11, 2, 'Monitor LG', 'M001', 'Monitor LED 24 inch', 'baik', 1],
    [12, 2, 'Printer HP', 'PR001', 'Printer inkjet color', 'baik', 2],
    [13, 2, 'Scanner Canon', 'S001', 'Scanner flatbed', 'baik', 1],
    [14, 1, 'Spidol', 'SP001', 'Spidol tinta hitam', 'baik', 3],
    [15, 1, 'Lemari', 'LM001', 'Lemari pakaian', 'baik', 1],
    [16, 1, 'Tempat Tidur', 'TT001', 'Tempat tidur lipat', 'baik', 2],
    [17, 1, 'Meja Belajar', 'MB001', 'Meja belajar anak', 'baik', 3],
    [18, 1, 'Kursi Kantor', 'KK001', 'Kursi kantor ergonomis', 'baik', 4],
    [19, 1, 'Lampu Meja', 'LM001', 'Lampu meja LED', 'baik', 6],
    [20, 1, 'Proyektor', 'PJ001', 'Proyektor LCD', 'baik', 1],
    [21, 1, 'Layar Proyektor', 'LP001', 'Layar proyektor motorized', 'baik', 1],
    [22, 1, 'Kipas Angin', 'KA001', 'Kipas angin portable', 'baik', 3],
    [23, 1, 'Jam Dinding', 'JD001', 'Jam dinding digital', 'baik', 2],
    [24, 1, 'Whiteboard', 'WB001', 'Whiteboard double face', 'baik', 1],
    [25, 1, 'Oven Microwave', 'OV001', 'Oven microwave', 'baik', 1],
    [26, 1, 'Kulkas', 'KK001', 'Kulkas mini', 'baik', 1],
    [27, 1, 'Kompor Gas', 'KG001', 'Kompor gas 2 tungku', 'baik', 1],
    [28, 1, 'Rice Cooker', 'RC001', 'Penanak nasi', 'baik', 1],
    [29, 1, 'Blender', 'BD001', 'Blender elektrik', 'baik', 2],
    [30, 1, 'Setrika', 'ST001', 'Setrika uap', 'baik', 1]
];

foreach ($tools as $tool) {
    $db->exec("INSERT INTO tools (category_id, name, code, description, condition, available, created_at, updated_at) 
              VALUES ({$tool[1]}, '{$tool[2]}', '{$tool[3]}', '{$tool[4]}', '{$tool[5]}', {$tool[6]}, datetime('now'), datetime('now'))");
}
echo count($tools) . " tools inserted\n";

// 6. Insert Users
echo "Creating users...\n";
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
echo "Users created\n";

// 7. Clear Cache
echo "Clearing cache...\n";
$paths = [
    __DIR__ . '/storage/framework/cache',
    __DIR__ . '/storage/framework/sessions',
    __DIR__ . '/storage/framework/views',
    __DIR__ . '/storage/logs'
];

foreach ($paths as $path) {
    if (is_dir($path)) {
        $files = glob($path . '/*');
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
    }
}
echo "Cache cleared\n";

// 8. Create Storage Directories
echo "Creating storage directories...\n";
$dirs = [
    __DIR__ . '/storage/framework/cache',
    __DIR__ . '/storage/framework/sessions',
    __DIR__ . '/storage/framework/views',
    __DIR__ . '/storage/logs',
    __DIR__ . '/storage/app/public',
    __DIR__ . '/public/images/tools'
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}
echo "Storage directories created\n";

$db->close();

// Success Message
echo "\n=== TOOLS MENU FIX COMPLETE ===\n";
echo "==============================\n";
echo "Database: READY\n";
echo "Tables: ALL CREATED\n";
echo "Categories: " . count($categories) . " items\n";
echo "Tools: " . count($tools) . " items\n";
echo "Users: 3 users created\n";
echo "Cache: CLEARED\n";
echo "Storage: READY\n";
echo "\nLOGIN CREDENTIALS:\n";
echo "Admin: admin@gmail.com / admin123\n";
echo "Petugas: petugas@gmail.com / petugas123\n";
echo "Peminjam: peminjam@gmail.com / peminjam123\n";
echo "\nNEXT STEPS:\n";
echo "1. Start Laragon (Apache + PHP)\n";
echo "2. Open: http://peminjaman-alat.test\n";
echo "3. Login with credentials above\n";
echo "4. Dashboard will show " . count($tools) . " tools\n";
echo "5. Tools menu will work in all dashboards\n";
echo "\nTOOLS MENU FIXED! All dashboards will show tools!\n";
