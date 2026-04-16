<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateDefaultUsers extends Command
{
    protected $signature = 'users:create-default';
    protected $description = 'Create default users for the application';

    public function handle()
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

        $this->info('Default users created successfully!');
        
        // Display login credentials
        $this->newLine();
        $this->info('Login Credentials:');
        $this->info('Email: admin@gmail.com | Password: admin123 | Role: admin');
        $this->info('Email: petugas@gmail.com | Password: petugas123 | Role: petugas');
        $this->info('Email: peminjam@gmail.com | Password: peminjam123 | Role: peminjam');
    }
}
