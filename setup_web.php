<!DOCTYPE html>
<html>
<head>
    <title>Manual Setup - Peminjaman Alat</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        .success { color: green; }
        .error { color: red; }
        .info { background: #f0f0f0; padding: 10px; margin: 10px 0; }
        button { background: #007cba; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        button:hover { background: #005a87; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Manual Database Setup</h1>
        
        <div class="info">
            <h3>⚠️ PHP Command Error Detected</h3>
            <p>PHP CLI tidak terinstall. Gunakan web interface ini untuk setup database.</p>
        </div>

        <h3>📊 Current Status</h3>
        <?php
        $databasePath = __DIR__ . '/database/database.sqlite';
        if (file_exists($databasePath)) {
            echo '<p class="success">✅ Database exists: ' . $databasePath . '</p>';
        } else {
            echo '<p class="error">❌ Database not found: ' . $databasePath . '</p>';
        }

        // Check if users table exists
        if (file_exists($databasePath)) {
            $db = new SQLite3($databasePath);
            $result = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='users'");
            if ($result->fetchArray()) {
                echo '<p class="success">✅ Users table exists</p>';
            } else {
                echo '<p class="error">❌ Users table missing</p>';
            }
            $db->close();
        }
        ?>

        <h3>🚀 Quick Setup</h3>
        <form method="post">
            <button type="submit" name="setup_database">📦 Create Database & Tables</button>
            <button type="submit" name="insert_users">👥 Create Default Users</button>
            <button type="submit" name="check_status">🔍 Check Status</button>
        </form>

        <?php
        if ($_POST) {
            require_once 'vendor/autoload.php';
            
            if (isset($_POST['setup_database'])) {
                // Create database and tables
                if (!file_exists($databasePath)) {
                    touch($databasePath);
                }
                
                $db = new SQLite3($databasePath);
                $sql = file_get_contents(__DIR__ . '/database/database.sql');
                $statements = array_filter(array_map('trim', explode(';', $sql)));
                
                foreach ($statements as $statement) {
                    if (!empty($statement)) {
                        $db->exec($statement);
                    }
                }
                $db->close();
                
                echo '<p class="success">✅ Database and tables created!</p>';
            }
            
            if (isset($_POST['insert_users'])) {
                // Hash passwords properly
                $db = new SQLite3($databasePath);
                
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
                
                echo '<p class="success">✅ Default users created!</p>';
            }
            
            if (isset($_POST['check_status'])) {
                echo '<div class="info">';
                echo '<h4>📋 System Status:</h4>';
                echo '<p>PHP Version: ' . phpversion() . '</p>';
                echo '<p>Laravel Path: ' . __DIR__ . '</p>';
                echo '<p>Database Path: ' . $databasePath . '</p>';
                echo '</div>';
            }
        }
        ?>

        <h3>🔑 Login Credentials</h3>
        <div class="info">
            <p><strong>Admin:</strong> admin@gmail.com / admin123</p>
            <p><strong>Petugas:</strong> petugas@gmail.com / petugas123</p>
            <p><strong>Peminjam:</strong> peminjam@gmail.com / peminjam123</p>
        </div>

        <h3>🌐 Next Steps</h3>
        <ol>
            <li>Klik "Create Database & Tables"</li>
            <li>Klik "Create Default Users"</li>
            <li>Buka: <a href="http://peminjaman-alat.test/login">http://peminjaman-alat.test/login</a></li>
            <li>Login dengan credentials di atas</li>
        </ol>
    </div>
</body>
</html>
