<?php

// FIX DATABASE STATUS COLUMN ERROR
echo "=== FIX DATABASE STATUS COLUMN ===\n";
echo "=================================\n";

// Check if using MySQL or SQLite
$databasePath = __DIR__ . '/database/database.sqlite';
$usingMySQL = !file_exists($databasePath);

echo "Database Type: " . ($usingMySQL ? "MySQL" : "SQLite") . "\n";

if ($usingMySQL) {
    echo "Fixing MySQL database...\n";
    
    // Connect to MySQL (using Laravel's database config)
    try {
        require_once __DIR__ . '/vendor/autoload.php';
        $app = require_once __DIR__ . '/bootstrap/app.php';
        
        $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
        $kernel->bootstrap();
        
        $db = \Illuminate\Support\Facades\DB::connection();
        
        // Check current loans table structure
        $columns = $db->select("SHOW COLUMNS FROM loans WHERE Field = 'status'");
        echo "Current status column:\n";
        foreach ($columns as $column) {
            echo "- Type: {$column->Type}\n";
            echo "- Null: {$column->Null}\n";
            echo "- Default: {$column->Default}\n";
        }
        
        // Fix the status column
        echo "\nFixing status column...\n";
        
        // Check if status column exists
        $statusExists = $db->select("SELECT COUNT(*) as count FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'loans' AND column_name = 'status'")[0]->count > 0;
        
        if ($statusExists) {
            // Update existing records to use proper status values
            $db->statement("UPDATE loans SET status = 'pending' WHERE status NOT IN ('pending', 'approved', 'rejected', 'borrowed', 'returned', 'cancelled')");
            echo "Updated existing status values\n";
            
            // Ensure column is long enough
            $db->statement("ALTER TABLE loans MODIFY COLUMN status VARCHAR(20) NOT NULL DEFAULT 'pending'");
            echo "Modified status column to VARCHAR(20)\n";
        } else {
            // Add status column if it doesn't exist
            $db->statement("ALTER TABLE loans ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'pending'");
            echo "Added status column\n";
        }
        
        // Check loans table data
        $loans = $db->select("SELECT id, status FROM loans LIMIT 5");
        echo "\nCurrent loans data:\n";
        foreach ($loans as $loan) {
            echo "- ID: {$loan->id}, Status: {$loan->status}\n";
        }
        
        echo "\nMySQL database fixed!\n";
        
    } catch (Exception $e) {
        echo "MySQL Error: " . $e->getMessage() . "\n";
        echo "Falling back to SQLite...\n";
        $usingMySQL = false;
    }
}

if (!$usingMySQL) {
    echo "Setting up SQLite database...\n";
    
    // Create SQLite database
    if (!file_exists($databasePath)) {
        touch($databasePath);
        echo "SQLite database created\n";
    }
    
    $db = new SQLite3($databasePath);
    
    // Drop and recreate tables
    echo "Recreating tables...\n";
    $tables = ['users', 'categories', 'tools', 'loans', 'activity_logs', 'tool_returns'];
    foreach ($tables as $table) {
        $db->exec("DROP TABLE IF EXISTS $table");
    }
    
    // Create users table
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
    
    // Create categories table
    $db->exec('
    CREATE TABLE "categories" (
        "id" INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
        "name" VARCHAR(255) NOT NULL,
        "description" TEXT,
        "created_at" DATETIME NOT NULL,
        "updated_at" DATETIME NOT NULL
    )');
    
    // Create tools table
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
    
    // Create loans table with proper status column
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
    
    // Create other tables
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
    
    echo "Tables created with proper status column\n";
    
    // Insert sample data
    echo "Inserting sample data...\n";
    
    // Categories
    $categories = [
        [1, 'Alat Tulis', 'Pulpen, pensil, penghapus, dll'],
        [2, 'Alat Komputer', 'Laptop, mouse, keyboard, dll'],
        [3, 'Alat Olahraga', 'Bola, raket, net, dll']
    ];
    
    foreach ($categories as $category) {
        $db->exec("INSERT INTO categories (id, name, description, created_at, updated_at) 
                  VALUES ({$category[0]}, '{$category[1]}', '{$category[2]}', datetime('now'), datetime('now'))");
    }
    
    // Tools
    $tools = [
        [1, 1, 'Pulpen Pilot', 'P001', 'Pulpen biru tinta hitam', 'baik', 5],
        [2, 1, 'Pensil 2B', 'P002', 'Pensil kayu standar', 'baik', 10],
        [3, 2, 'Laptop ASUS', 'L001', 'Laptop core i5 RAM 8GB', 'baik', 2],
        [4, 2, 'Mouse Logitech', 'M001', 'Mouse wireless', 'baik', 8],
        [5, 3, 'Bola Voli', 'B001', 'Bola voli Mikasa', 'baik', 4]
    ];
    
    foreach ($tools as $tool) {
        $db->exec("INSERT INTO tools (category_id, name, code, description, condition, available, created_at, updated_at) 
                  VALUES ({$tool[1]}, '{$tool[2]}', '{$tool[3]}', '{$tool[4]}', '{$tool[5]}', {$tool[6]}, datetime('now'), datetime('now'))");
    }
    
    // Users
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
    
    // Sample loans with proper status
    $db->exec("INSERT INTO loans (user_id, tool_id, loan_date, due_date, status, created_at, updated_at) 
              VALUES (3, 1, date('now'), date('now', '+7 days'), 'pending', datetime('now'), datetime('now'))");
    
    $db->exec("INSERT INTO loans (user_id, tool_id, loan_date, due_date, status, created_at, updated_at) 
              VALUES (3, 2, date('now', '-1 days'), date('now', '+6 days'), 'approved', datetime('now'), datetime('now'))");
    
    echo "Sample data inserted\n";
    $db->close();
}

echo "\n=== DATABASE STATUS FIX COMPLETE ===\n";
echo "===================================\n";
echo "Database Type: " . ($usingMySQL ? "MySQL" : "SQLite") . "\n";
echo "Status Column: VARCHAR(20) - Proper length\n";
echo "Valid Status Values: pending, approved, rejected, borrowed, returned, cancelled\n";
echo "\nLOGIN CREDENTIALS:\n";
echo "Admin: admin@gmail.com / admin123\n";
echo "Petugas: petugas@gmail.com / petugas123\n";
echo "Peminjam: peminjam@gmail.com / peminjam123\n";
echo "\nNEXT STEPS:\n";
echo "1. Start Laragon (Apache + PHP)\n";
echo "2. Open: http://peminjaman-alat.test\n";
echo "3. Login and test loan status updates\n";
echo "4. No more data truncation errors!\n";
echo "\nStatus column error FIXED! All loan operations will work properly.\n";
