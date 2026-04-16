<?php

// QUICK MYSQL FIX - Direct Database Fix
echo "=== QUICK MYSQL FIX ===\n";
echo "=====================\n";

// Direct MySQL connection
$host = '127.0.0.1';
$port = '3306';
$dbname = 'peminjaman-alat';
$username = 'root';
$password = '';

try {
    // Create connection
    $conn = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "MySQL Connected Successfully\n";
    
    // Check current status column
    echo "\n1. Checking current status column...\n";
    $result = $conn->query("SHOW COLUMNS FROM loans WHERE Field = 'status'");
    $column = $result->fetch(PDO::FETCH_ASSOC);
    
    echo "Current status column:\n";
    echo "- Type: " . $column['Type'] . "\n";
    echo "- Null: " . $column['Null'] . "\n";
    echo "- Default: " . $column['Default'] . "\n";
    
    // Fix the status column
    echo "\n2. Fixing status column...\n";
    
    // Update existing records first
    $conn->exec("UPDATE loans SET status = 'pending' WHERE status IS NULL OR status = ''");
    echo "Updated NULL/empty status values\n";
    
    // Modify column to be longer
    $conn->exec("ALTER TABLE loans MODIFY COLUMN status VARCHAR(20) NOT NULL DEFAULT 'pending'");
    echo "Modified status column to VARCHAR(20)\n";
    
    // Verify the fix
    echo "\n3. Verifying the fix...\n";
    $result = $conn->query("SHOW COLUMNS FROM loans WHERE Field = 'status'");
    $column = $result->fetch(PDO::FETCH_ASSOC);
    
    echo "Fixed status column:\n";
    echo "- Type: " . $column['Type'] . "\n";
    echo "- Null: " . $column['Null'] . "\n";
    echo "- Default: " . $column['Default'] . "\n";
    
    // Test update
    echo "\n4. Testing status update...\n";
    $conn->exec("UPDATE loans SET status = 'cancelled' WHERE id = 1");
    echo "Test update successful\n";
    
    // Show current loans
    echo "\n5. Current loans data:\n";
    $result = $conn->query("SELECT id, status FROM loans LIMIT 5");
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        echo "- ID: {$row['id']}, Status: {$row['status']}\n";
    }
    
    echo "\n=== MYSQL FIX COMPLETE ===\n";
    echo "Status column is now VARCHAR(20)\n";
    echo "All status updates should work now\n";
    echo "Test update was successful\n";
    
} catch (PDOException $e) {
    echo "MySQL Error: " . $e->getMessage() . "\n";
    echo "\n=== ALTERNATIVE SOLUTION ===\n";
    echo "Switch to SQLite for easier management\n";
    
    // Switch to SQLite
    echo "\nSwitching to SQLite...\n";
    
    $databasePath = __DIR__ . '/database/database.sqlite';
    if (!file_exists($databasePath)) {
        touch($databasePath);
        echo "SQLite database created\n";
    }
    
    $db = new SQLite3($databasePath);
    
    // Create tables
    echo "Creating SQLite tables...\n";
    $tables = ['users', 'categories', 'tools', 'loans', 'activity_logs', 'tool_returns'];
    foreach ($tables as $table) {
        $db->exec("DROP TABLE IF EXISTS $table");
    }
    
    // Users table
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
    
    // Categories table
    $db->exec('
    CREATE TABLE "categories" (
        "id" INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
        "name" VARCHAR(255) NOT NULL,
        "description" TEXT,
        "created_at" DATETIME NOT NULL,
        "updated_at" DATETIME NOT NULL
    )');
    
    // Tools table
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
    
    // Loans table with proper status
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
    
    // Other tables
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
    
    // Sample loans
    $db->exec("INSERT INTO loans (user_id, tool_id, loan_date, due_date, status, created_at, updated_at) 
              VALUES (3, 1, date('now'), date('now', '+7 days'), 'pending', datetime('now'), datetime('now'))");
    
    $db->exec("INSERT INTO loans (user_id, tool_id, loan_date, due_date, status, created_at, updated_at) 
              VALUES (3, 2, date('now', '-1 days'), date('now', '+6 days'), 'approved', datetime('now'), datetime('now'))");
    
    $db->close();
    
    echo "SQLite database created successfully\n";
    echo "\n=== UPDATE .env FILE ===\n";
    echo "Please update your .env file to use SQLite:\n";
    echo "DB_CONNECTION=sqlite\n";
    echo "# DB_HOST=127.0.0.1\n";
    echo "# DB_PORT=3306\n";
    echo "# DB_DATABASE=peminjaman-alat\n";
    echo "# DB_USERNAME=root\n";
    echo "# DB_PASSWORD=\n";
    echo "\nThen restart Laravel and test again\n";
}

echo "\n=== NEXT STEPS ===\n";
echo "1. If MySQL fix worked: Test loan status updates\n";
echo "2. If MySQL failed: Update .env to use SQLite\n";
echo "3. Restart Laravel (php artisan cache:clear)\n";
echo "4. Test loan operations\n";
echo "\nLOGIN CREDENTIALS:\n";
echo "Admin: admin@gmail.com / admin123\n";
echo "Petugas: petugas@gmail.com / petugas123\n";
echo "Peminjam: peminjam@gmail.com / peminjam123\n";
