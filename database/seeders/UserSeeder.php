<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        try {
            // Check if database connection works
            DB::connection()->getPdo();
            $this->command->info('Database connection: OK');
        } catch (\Exception $e) {
            $this->command->error('Database connection failed: ' . $e->getMessage());
            return;
        }

        $users = [
            [
                'name' => 'Admin Utama',
                'email' => 'admin@admin.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'phone' => '08123456780',
                'address' => 'Jakarta, Indonesia',
            ],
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

        foreach ($users as $user) {
            try {
                $createdUser = User::updateOrCreate(
                    ['email' => $user['email']],
                    $user
                );
                $this->command->info("Synced user: {$createdUser['email']} ({$createdUser['role']}) - ID: {$createdUser->id}");
            } catch (\Exception $e) {
                $this->command->error("Failed to create user {$user['email']}: " . $e->getMessage());
            }
        }
        
        // Final verification
        $finalCount = User::count();
        $this->command->info("Final user count: {$finalCount}");
        
        if ($finalCount > 0) {
            $this->command->info('Default users created successfully!');
            $this->command->info('Login Credentials:');
            $this->command->info('Email: admin@admin.com | Password: admin123 | Role: admin');
            $this->command->info('Email: admin@gmail.com | Password: admin123 | Role: admin');
            $this->command->info('Email: petugas@gmail.com | Password: petugas123 | Role: petugas');
            $this->command->info('Email: peminjam@gmail.com | Password: peminjam123 | Role: peminjam');
        } else {
            $this->command->error('No users were created! Check database configuration.');
        }
    }
}
