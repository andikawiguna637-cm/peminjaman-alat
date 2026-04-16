<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DeepDebug extends Command
{
    protected $signature = 'debug:deep';
    protected $description = 'Deep debugging for login issues';

    public function handle()
    {
        $this->info('=== DEEP DEBUG LOGIN ISSUES ===');
        
        // Step 1: Database Connection
        $this->newLine();
        $this->info('STEP 1: Database Connection');
        try {
            $pdo = DB::connection()->getPdo();
            $this->info('Database connection: SUCCESS');
            $this->info('Database name: ' . DB::connection()->getDatabaseName());
        } catch (\Exception $e) {
            $this->error('Database connection: FAILED');
            $this->error('Error: ' . $e->getMessage());
            return;
        }
        
        // Step 2: Check Tables
        $this->newLine();
        $this->info('STEP 2: Database Tables');
        $tables = Schema::getTableListing();
        if (in_array('users', $tables)) {
            $this->info('Users table: EXISTS');
        } else {
            $this->error('Users table: NOT FOUND');
            $this->line('Available tables: ' . implode(', ', $tables));
            return;
        }
        
        // Step 3: Check Users
        $this->newLine();
        $this->info('STEP 3: Users in Database');
        $userCount = User::count();
        $this->info("Total users: {$userCount}");
        
        if ($userCount === 0) {
            $this->error('NO USERS FOUND - Creating users...');
            $this->createUsers();
        } else {
            $users = User::all(['id', 'name', 'email', 'role', 'created_at']);
            foreach ($users as $user) {
                $this->line("  ID: {$user->id} | Email: {$user->email} | Role: {$user->role}");
            }
        }
        
        // Step 4: Test Password Hashing
        $this->newLine();
        $this->info('STEP 4: Password Hashing Test');
        $testPassword = 'admin123';
        $hash = Hash::make($testPassword);
        $check = Hash::check($testPassword, $hash);
        $this->line("Test password: {$testPassword}");
        $this->line("Generated hash: {$hash}");
        $this->line("Hash verification: " . ($check ? 'SUCCESS' : 'FAILED'));
        
        // Step 5: Test Actual Users
        $this->newLine();
        $this->info('STEP 5: Test Actual User Passwords');
        $testCredentials = [
            'admin@gmail.com' => 'admin123',
            'petugas@gmail.com' => 'petugas123',
            'peminjam@gmail.com' => 'peminjam123',
        ];
        
        foreach ($testCredentials as $email => $password) {
            $user = User::where('email', $email)->first();
            if ($user) {
                $check = Hash::check($password, $user->password);
                $status = $check ? 'VALID' : 'INVALID';
                $this->line("  {$email}: {$status}");
                
                if (!$check) {
                    // Fix the password
                    $user->password = Hash::make($password);
                    $user->save();
                    $this->line("    -> Password fixed and updated");
                }
            } else {
                $this->line("  {$email}: USER NOT FOUND");
            }
        }
        
        // Step 6: Test Laravel Auth
        $this->newLine();
        $this->info('STEP 6: Test Laravel Authentication');
        foreach ($testCredentials as $email => $password) {
            $user = User::where('email', $email)->first();
            if ($user) {
                $credentials = ['email' => $email, 'password' => $password];
                $auth = \Auth::attempt($credentials);
                $status = $auth ? 'SUCCESS' : 'FAILED';
                $this->line("  Auth test for {$email}: {$status}");
                
                if ($auth) {
                    \Auth::logout(); // Logout after test
                }
            }
        }
        
        // Step 7: Check Session Configuration
        $this->newLine();
        $this->info('STEP 7: Session Configuration');
        $this->line('Session driver: ' . config('session.driver'));
        $this->line('Session lifetime: ' . config('session.lifetime') . ' minutes');
        $this->line('Session path: ' . session_save_path());
        
        // Step 8: Check Storage Permissions
        $this->newLine();
        $this->info('STEP 8: Storage Permissions');
        $storagePath = storage_path();
        $writable = is_writable($storagePath);
        $this->line("Storage writable: " . ($writable ? 'YES' : 'NO'));
        
        if (!$writable) {
            $this->error('Storage directory is not writable!');
            $this->line('Fix: chmod -R 755 ' . $storagePath);
        }
        
        // Step 9: Clear Everything
        $this->newLine();
        $this->info('STEP 9: Clear Cache and Sessions');
        $this->call('cache:clear');
        $this->call('config:clear');
        $this->call('session:clear');
        $this->call('view:clear');
        $this->info('All caches cleared');
        
        // Final Summary
        $this->newLine();
        $this->info('=== FINAL SUMMARY ===');
        $this->info('Try logging in with:');
        $this->info('Admin: admin@gmail.com / admin123');
        $this->info('Petugas: petugas@gmail.com / petugas123');
        $this->info('Peminjam: peminjam@gmail.com / peminjam123');
        
        $this->newLine();
        $this->info('If still failing, check:');
        $this->info('1. storage/logs/laravel.log');
        $this->info('2. Browser console errors');
        $this->info('3. Network tab in browser dev tools');
    }
    
    private function createUsers()
    {
        $users = [
            [
                'name' => 'Administrator Sistem',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'phone' => '08123456789',
                'address' => 'Jakarta, Indonesia',
            ],
            [
                'name' => 'Petugas Peminjaman',
                'email' => 'petugas@gmail.com',
                'password' => Hash::make('petugas123'),
                'role' => 'petugas',
                'phone' => '08123456788',
                'address' => 'Bandung, Indonesia',
            ],
            [
                'name' => 'Peminjam Alat',
                'email' => 'peminjam@gmail.com',
                'password' => Hash::make('peminjam123'),
                'role' => 'peminjam',
                'phone' => '08123456787',
                'address' => 'Surabaya, Indonesia',
            ],
        ];
        
        foreach ($users as $userData) {
            $user = User::create($userData);
            $this->info("Created user: {$user->email} ({$user->role})");
        }
    }
}
