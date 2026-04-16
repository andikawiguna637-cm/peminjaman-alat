@extends('layouts.app')

@section('content')
<div class="login-container">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <!-- Animated Character Section -->
            <div class="col-md-6 d-none d-md-block">
                <div class="character-container">
                    <div class="floating-character">
                        <svg width="300" height="300" viewBox="0 0 300 300" xmlns="http://www.w3.org/2000/svg">
                            <!-- Character Body -->
                            <ellipse cx="150" cy="180" rx="60" ry="80" fill="#667eea" class="character-body"/>
                            
                            <!-- Character Head -->
                            <circle cx="150" cy="80" r="40" fill="#764ba2" class="character-head"/>
                            
                            <!-- Eyes -->
                            <circle cx="135" cy="75" r="5" fill="#fff" class="eye-left"/>
                            <circle cx="165" cy="75" r="5" fill="#fff" class="eye-right"/>
                            
                            <!-- Mouth -->
                            <path d="M 135 90 Q 150 100 165 90" stroke="#fff" stroke-width="3" fill="none" class="mouth"/>
                            
                            <!-- Arms -->
                            <rect x="80" y="140" width="15" height="60" rx="7" fill="#667eea" class="arm-left" transform="rotate(-20 87 170)"/>
                            <rect x="205" y="140" width="15" height="60" rx="7" fill="#667eea" class="arm-right" transform="rotate(20 212 170)"/>
                            
                            <!-- Tools in hands -->
                            <rect x="60" y="120" width="8" height="40" rx="4" fill="#ffd700" class="tool-left" transform="rotate(-15 64 140)"/>
                            <rect x="232" y="120" width="8" height="40" rx="4" fill="#ffd700" class="tool-right" transform="rotate(15 236 140)"/>
                            
                            <!-- Legs -->
                            <rect x="120" y="240" width="20" height="40" rx="10" fill="#764ba2" class="leg-left"/>
                            <rect x="160" y="240" width="20" height="40" rx="10" fill="#764ba2" class="leg-right"/>
                            
                            <!-- Floating Tools Around -->
                            <circle cx="50" cy="50" r="8" fill="#ffd700" class="floating-tool-1"/>
                            <rect x="240" y="40" width="12" height="12" rx="2" fill="#ffd700" class="floating-tool-2"/>
                            <polygon points="80,250 90,240 90,260" fill="#ffd700" class="floating-tool-3"/>
                            <circle cx="220" cy="250" r="6" fill="#ffd700" class="floating-tool-4"/>
                        </svg>
                    </div>
                    <div class="character-text">
                        <h2 class="text-white mb-3">Selamat Datang!</h2>
                        <p class="text-white-50">Sistem Manajemen Peminjaman Alat yang Modern dan Mudah Digunakan</p>
                    </div>
                </div>
            </div>
            
            <!-- Login Form Section -->
            <div class="col-md-6 col-lg-5">
                <div class="card login-card">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <h3 class="text-primary">Sistem Peminjaman Alat</h3>
                            <p class="text-muted">Silakan login untuk melanjutkan</p>
                        </div>
                        
                        @if(session('error'))
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        
                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus>
                                @error('email')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                                @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                    <label class="form-check-label" for="remember">
                                        Remember me
                                    </label>
                                </div>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-box-arrow-in-right me-2"></i> Login
                                </button>
                            </div>
                        </form>
                        
                        <div class="text-center mt-4">
                            <small class="text-muted">
                                <strong>Default Accounts:</strong><br>
                                Admin Simple: admin@admin.com<br>
                                Admin: admin@gmail.com<br>
                                Petugas: petugas@gmail.com<br>
                                Peminjam: peminjam@gmail.com<br>
                                Password: admin123 / petugas123 / peminjam123
                            </small>
                        </div>
                        
                        <div class="text-center mt-2">
                            <small class="text-muted">
                                Sistem Peminjaman Alat & Peralatan
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
