<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DebugAuth extends Command
{
    protected $signature = 'auth:debug';
    protected $description = 'Debug authentication issues and create test users';

    public function handle()
    {
        $this->info('=== Authentication Debug ===');
        
        // Check database connection
        try {
            DB::connection()->getPdo();
            $this->info('Database connection: OK');
        } catch (\Exception $e) {
            $this->error('Database connection: FAILED - ' . $e->getMessage());
            return;
        }
        
        // Check if users table exists
        if (!DB::getSchemaBuilder()->hasTable('users')) {
            $this->error('Users table does not exist. Please run: php artisan migrate');
            return;
        }
        $this->info('Users table: EXISTS');
        
        // Count users
        $userCount = User::count();
        $this->info("Total users in database: {$userCount}");
        
        if ($userCount === 0) {
            $this->warn('No users found. Creating default users...');
            $this->createDefaultUsers();
        } else {
            $this->info('Current users:');
            $users = User::all(['id', 'name', 'email', 'role', 'created_at']);
            foreach ($users as $user) {
                $this->line("  ID: {$user->id} | Name: {$user->name} | Email: {$user->email} | Role: {$user->role}");
            }
        }
        
        // Test password hashing
        $this->newLine();
        $this->info('Testing password hashing:');
        $testPassword = 'anara0708';
        $hash = Hash::make($testPassword);
        $check = Hash::check($testPassword, $hash);
        $this->line("  Password: {$testPassword}");
        $this->line("  Hash: {$hash}");
        $this->line("  Verification: " . ($check ? 'SUCCESS' : 'FAILED'));
        
        // Test existing user passwords
        $this->newLine();
        $this->info('Testing existing user passwords:');
        $users = User::all();
        foreach ($users as $user) {
            $check = Hash::check($testPassword, $user->password);
            $status = $check ? 'VALID' : 'INVALID';
            $this->line("  {$user->email}: {$status}");
        }
        
        $this->newLine();
        $this->info('=== Login Credentials ===');
        $this->info('Email: admin@gmail.com | Password: admin123 | Role: admin');
        $this->info('Email: petugas@gmail.com | Password: petugas123 | Role: petugas');
        $this->info('Email: peminjam@gmail.com | Password: peminjam123 | Role: peminjam');
        
        $this->newLine();
        $this->info('=== Troubleshooting Steps ===');
        $this->info('1. If no users exist, run: php artisan db:seed');
        $this->info('2. If passwords are invalid, run: php artisan users:create-default');
        $this->info('3. Check logs at: storage/logs/laravel.log');
        $this->info('4. Clear cache: php artisan cache:clear && php artisan config:clear');
    }
    
    private function createDefaultUsers()
    {
        $users = [
            [
                'name' => 'Administrator Sistem',
                'email' => 'admin@gmail.com',
                'password' => 'admin123',
                'role' => 'admin',
                'phone' => '08123456789',
                'address' => 'Jakarta, Indonesia',
            ],
            [
                'name' => 'Petugas Peminjaman',
                'email' => 'petugas@gmail.com',
                'password' => 'petugas123',
                'role' => 'petugas',
                'phone' => '08123456788',
                'address' => 'Bandung, Indonesia',
            ],
            [
                'name' => 'Peminjam Alat',
                'email' => 'peminjam@gmail.com',
                'password' => 'peminjam123',
                'role' => 'peminjam',
                'phone' => '08123456787',
                'address' => 'Surabaya, Indonesia',
            ],
        ];

        foreach ($users as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make($userData['password']),
                    'role' => $userData['role'],
                    'phone' => $userData['phone'],
                    'address' => $userData['address'],
                ]
            );

            if ($user->wasRecentlyCreated) {
                $this->info("Created user: {$user->email} ({$user->role})");
            } else {
                $this->info("User already exists: {$user->email} ({$user->role})");
            }
        }
    }
}
