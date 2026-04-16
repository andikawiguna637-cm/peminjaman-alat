<?php

// DIAGNOSTIC TOOLS - Check why alat not showing
echo "🔍 DIAGNOSTIC TOOLS MENU\n";
echo "========================\n";

// 1. Check Database Connection
$databasePath = __DIR__ . '/database/database.sqlite';
if (!file_exists($databasePath)) {
    echo "❌ Database file tidak ada: " . $databasePath . "\n";
    echo "🔧 Solution: Buat database dulu\n";
    exit;
}

echo "✅ Database file exists: " . $databasePath . "\n";

// 2. Check Database Connection
try {
    $db = new SQLite3($databasePath);
    echo "✅ Database connection: SUCCESS\n";
} catch (Exception $e) {
    echo "❌ Database connection: FAILED - " . $e->getMessage() . "\n";
    exit;
}

// 3. Check Tables
$tables = ['users', 'categories', 'tools', 'loans', 'activity_logs', 'tool_returns'];
foreach ($tables as $table) {
    $result = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='$table'");
    if ($result->fetchArray()) {
        echo "✅ Table '$table': EXISTS\n";
    } else {
        echo "❌ Table '$table': MISSING\n";
    }
}

// 4. Check Tools Data
echo "\n📊 Checking Tools Data...\n";
$result = $db->query("SELECT COUNT(*) as count FROM tools");
$count = $result->fetchArray();
echo "Total tools: " . $count['count'] . "\n";

if ($count['count'] == 0) {
    echo "❌ TIDAK ADA DATA TOOLS/ALAT!\n";
    echo "🔧 Solution: Insert tools data\n";
} else {
    echo "✅ Tools data exists: " . $count['count'] . " items\n";
    
    // Show sample data
    $result = $db->query("SELECT id, name, code, category_id, available FROM tools LIMIT 5");
    echo "Sample tools:\n";
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        echo "  ID: {$row['id']} | {$row['name']} ({$row['code']}) | Available: {$row['available']}\n";
    }
}

// 5. Check Users Data
echo "\n👥 Checking Users Data...\n";
$result = $db->query("SELECT COUNT(*) as count FROM users");
$count = $result->fetchArray();
echo "Total users: " . $count['count'] . "\n";

if ($count['count'] == 0) {
    echo "❌ TIDAK ADA DATA USERS!\n";
    echo "🔧 Solution: Insert users data\n";
} else {
    echo "✅ Users data exists: " . $count['count'] . " items\n";
    
    // Show users
    $result = $db->query("SELECT id, name, email, role FROM users");
    echo "Users:\n";
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        echo "  ID: {$row['id']} | {$row['name']} ({$row['email']}) | Role: {$row['role']}\n";
    }
}

// 6. Check Categories Data
echo "\n📁 Checking Categories Data...\n";
$result = $db->query("SELECT COUNT(*) as count FROM categories");
$count = $result->fetchArray();
echo "Total categories: " . $count['count'] . "\n";

if ($count['count'] == 0) {
    echo "❌ TIDAK ADA DATA CATEGORIES!\n";
    echo "🔧 Solution: Insert categories data\n";
} else {
    echo "✅ Categories data exists: " . $count['count'] . " items\n";
}

$db->close();

// 7. Solutions
echo "\n🎯 SOLUTIONS:\n";
echo "================\n";
echo "1. JIKA TOOLS KOSONG:\n";
echo "   - Jalankan: http://peminjaman-alat.test/FIX_TOOLS_MENU.php\n";
echo "   - Atau: http://peminjaman-alat.test/FIX_TOOLS_MENU.php?insert_tools=1\n";
echo "\n2. JIKA USERS KOSONG:\n";
echo "   - Jalankan: http://peminjaman-alat.test/FIX_TOOLS_MENU.php?insert_users=1\n";
echo "\n3. JIKA SEMUA KOSONG:\n";
echo "   - Jalankan: http://peminjaman-alat.test/FIX_TOOLS_MENU.php?fix_all=1\n";
echo "\n4. JIKA MASIH ERROR:\n";
echo "   - Cek: http://peminjaman-alat.test/DIAGNOSTIC_TOOLS.php\n";
echo "\n🌐 Setelah Fix: http://peminjaman-alat.test/admin/tools\n";
echo "\n✨ Tools menu akan muncul dengan alat data!\n";
