<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials['email'] = strtolower(trim($credentials['email']));

        $this->ensureDefaultUsersExist();

        \Log::info('Login attempt for: ' . $credentials['email']);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user && User::count() === 0) {
            \Log::warning('Login blocked because no users exist in the database.');
            return back()->withErrors([
                'email' => 'Belum ada akun yang tersedia. Jalankan seeder atau hubungi admin.'
            ]);
        }

        if (!$user) {
            \Log::warning('User not found: ' . $credentials['email']);
            return back()->withErrors([
                'email' => 'Email atau password tidak sesuai.'
            ]);
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            \Log::info('Login successful for: ' . $user->email);
            $request->session()->regenerate();

            switch ($user->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'petugas':
                    return redirect()->route('petugas.dashboard');
                default:
                    return redirect()->route('peminjam.dashboard');
            }
        }

        \Log::warning('Authentication failed for: ' . $credentials['email']);
        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.'
        ]);
    }

    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    private function ensureDefaultUsersExist(): void
    {
        if (!app()->environment('local') || User::count() > 0) {
            return;
        }

        foreach ($this->defaultUsers() as $defaultUser) {
            User::updateOrCreate(
                ['email' => $defaultUser['email']],
                $defaultUser
            );
        }
    }

    private function defaultUsers(): array
    {
        return [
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
    }
}
