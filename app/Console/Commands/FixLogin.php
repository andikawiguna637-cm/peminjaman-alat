<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class FixLogin extends Command
{
    protected $signature = 'login:fix';
    protected $description = 'Fix login issues by creating users and verifying setup';

    public function handle()
    {
        $this->info('=== Fixing Login Issues ===');
        
        // Step 1: Check database
        try {
            DB::connection()->getPdo();
            $this->info('Step 1: Database connection - OK');
        } catch (\Exception $e) {
            $this->error('Step 1: Database connection - FAILED');
            $this->error('Error: ' . $e->getMessage());
            $this->line('Please check your .env database configuration');
            return;
        }
        
        // Step 2: Check migrations
        if (!DB::getSchemaBuilder()->hasTable('users')) {
            $this->error('Step 2: Users table - NOT FOUND');
            $this->line('Running migrations...');
            $this->call('migrate');
        } else {
            $this->info('Step 2: Users table - EXISTS');
        }
        
        // Step 3: Clear existing users
        User::truncate();
        $this->info('Step 3: Cleared existing users');
        
        // Step 4: Create users
        $users = [
            [
                'name' => 'Administrator Sistem',
                'email' => 'admin@gmail.com',
                'password' => 'admin123',
                'role' => 'admin',
            ],
            [
                'name' => 'Petugas Peminjaman',
                'email' => 'petugas@gmail.com',
                'password' => 'petugas123',
                'role' => 'petugas',
            ],
            [
                'name' => 'Peminjam Alat',
                'email' => 'peminjam@gmail.com',
                'password' => 'peminjam123',
                'role' => 'peminjam',
            ],
        ];
        
        foreach ($users as $userData) {
            try {
                $user = User::create([
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'password' => Hash::make($userData['password']),
                    'role' => $userData['role'],
                    'phone' => '0812345678' . rand(0, 9),
                    'address' => 'Indonesia',
                ]);
                
                $this->info("Step 4: Created user - {$user->email} ({$user->role})");
                
                // Test password
                if (Hash::check($userData['password'], $user->password)) {
                    $this->info("  Password verification: OK");
                } else {
                    $this->error("  Password verification: FAILED");
                }
            } catch (\Exception $e) {
                $this->error("Failed to create {$userData['email']}: " . $e->getMessage());
            }
        }
        
        // Step 5: Final verification
        $userCount = User::count();
        $this->info("Step 5: Total users created: {$userCount}");
        
        if ($userCount === 3) {
            $this->info('Step 6: All users created successfully!');
        } else {
            $this->error("Step 6: Expected 3 users, got {$userCount}");
        }
        
        // Step 7: Clear cache
        $this->call('cache:clear');
        $this->call('config:clear');
        $this->call('session:clear');
        $this->info('Step 7: Cache cleared');
        
        $this->newLine();
        $this->info('=== LOGIN READY ===');
        $this->info('Try these credentials:');
        $this->info('Admin: admin@gmail.com / admin123');
        $this->info('Petugas: petugas@gmail.com / petugas123');
        $this->info('Peminjam: peminjam@gmail.com / peminjam123');
        
        $this->newLine();
        $this->info('If login still fails, check: storage/logs/laravel.log');
    }
}
