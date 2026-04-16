<?php

require_once 'vendor/autoload.php';

// Create database if not exists
$databasePath = __DIR__ . '/database/database.sqlite';
if (!file_exists($databasePath)) {
    touch($databasePath);
}

echo "Database created/checked: " . $databasePath . "\n";

// Run migrations
echo "Running migrations...\n";
$output = shell_exec('php artisan migrate --force');
echo $output . "\n";

// Run seeders
echo "Running seeders...\n";
$output = shell_exec('php artisan db:seed --force');
echo $output . "\n";

echo "Setup complete!\n";
echo "Login credentials:\n";
echo "Admin: admin@gmail.com / admin123\n";
echo "Petugas: petugas@gmail.com / petugas123\n";
echo "Peminjam: peminjam@gmail.com / peminjam123\n";
