<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Peminjaman Alat') - Sistem Peminjaman Alat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    @stack('styles')
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.9);
            padding: 0.75rem 1.25rem;
            border-radius: 8px;
            margin: 0.25rem 0.75rem;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .sidebar .nav-link:hover {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.15);
            transform: translateX(5px);
        }
        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.25);
            color: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        .sidebar .nav-link i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }
        .sidebar h6 {
            color: rgba(255, 255, 255, 0.6);
            font-weight: 600;
            letter-spacing: 0.5px;
            margin: 1.5rem 0 0.5rem 1rem;
            font-size: 0.75rem;
            text-transform: uppercase;
        }
        .main-content {
            min-height: 100vh;
            background-color: #f8f9fa;
        }
        .card {
            border: none;
            box-shadow: 0 0.25rem 0.75rem rgba(0, 0, 0, 0.1);
            border-radius: 12px;
        }
        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #dee2e6;
            font-weight: 600;
            border-radius: 12px 12px 0 0 !important;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 8px;
            font-weight: 500;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        .table th {
            border-top: none;
            font-weight: 600;
            color: #495057;
            background-color: #f8f9fa;
        }
        .badge {
            font-size: 0.75em;
            border-radius: 6px;
        }
        .login-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            border: none;
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175);
            border-radius: 16px;
        }
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
            margin: -1rem -1.5rem 2rem -1.5rem;
            border-radius: 0 0 16px 16px;
        }
        .page-header h1 {
            margin: 0;
            font-weight: 600;
        }
        .sidebar-header {
            padding: 1.5rem;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 1rem;
        }
        .sidebar-header h5 {
            color: #fff;
            font-weight: 600;
            margin: 0;
        }
        .sidebar-header small {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.8rem;
        }
        .user-profile {
            padding: 1rem;
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: auto;
        }
        .user-profile .user-name {
            color: #fff;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        .user-profile .user-role {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .btn-outline-light {
            border-color: rgba(255, 255, 255, 0.3);
            color: rgba(255, 255, 255, 0.9);
        }
        .btn-outline-light:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.5);
            color: #fff;
        }
        
        /* Login Page Character Animations */
        .character-container {
            text-align: center;
            padding: 2rem;
        }
        
        .floating-character {
            animation: float 3s ease-in-out infinite;
        }
        
        .character-body {
            animation: bounce 2s ease-in-out infinite;
        }
        
        .character-head {
            animation: nod 3s ease-in-out infinite;
        }
        
        .eye-left, .eye-right {
            animation: blink 4s ease-in-out infinite;
        }
        
        .mouth {
            animation: smile 3s ease-in-out infinite;
        }
        
        .arm-left {
            animation: wave-left 2s ease-in-out infinite;
            transform-origin: 87px 170px;
        }
        
        .arm-right {
            animation: wave-right 2s ease-in-out infinite;
            transform-origin: 212px 170px;
        }
        
        .tool-left, .tool-right {
            animation: sparkle 1.5s ease-in-out infinite;
        }
        
        .leg-left {
            animation: tap-left 1s ease-in-out infinite;
            transform-origin: 130px 240px;
        }
        
        .leg-right {
            animation: tap-right 1s ease-in-out infinite;
            transform-origin: 170px 240px;
        }
        
        .floating-tool-1 {
            animation: float-around-1 4s ease-in-out infinite;
        }
        
        .floating-tool-2 {
            animation: float-around-2 5s ease-in-out infinite;
        }
        
        .floating-tool-3 {
            animation: float-around-3 3.5s ease-in-out infinite;
        }
        
        .floating-tool-4 {
            animation: float-around-4 4.5s ease-in-out infinite;
        }
        
        .character-text {
            margin-top: 2rem;
            opacity: 0;
            animation: fadeInUp 1s ease-out 0.5s forwards;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        @keyframes bounce {
            0%, 100% { transform: scaleY(1); }
            50% { transform: scaleY(0.95); }
        }
        
        @keyframes nod {
            0%, 100% { transform: translateY(0px); }
            25% { transform: translateY(-5px); }
            75% { transform: translateY(5px); }
        }
        
        @keyframes blink {
            0%, 90%, 100% { transform: scaleY(1); }
            95% { transform: scaleY(0.1); }
        }
        
        @keyframes smile {
            0%, 100% { d: path("M 135 90 Q 150 100 165 90"); }
            50% { d: path("M 135 95 Q 150 105 165 95"); }
        }
        
        @keyframes wave-left {
            0%, 100% { transform: rotate(-20deg); }
            50% { transform: rotate(-40deg); }
        }
        
        @keyframes wave-right {
            0%, 100% { transform: rotate(20deg); }
            50% { transform: rotate(40deg); }
        }
        
        @keyframes sparkle {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.7; transform: scale(1.1); }
        }
        
        @keyframes tap-left {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-5deg); }
            75% { transform: rotate(5deg); }
        }
        
        @keyframes tap-right {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(5deg); }
            75% { transform: rotate(-5deg); }
        }
        
        @keyframes float-around-1 {
            0% { transform: translate(0px, 0px); }
            25% { transform: translate(10px, -10px); }
            50% { transform: translate(20px, 0px); }
            75% { transform: translate(10px, 10px); }
            100% { transform: translate(0px, 0px); }
        }
        
        @keyframes float-around-2 {
            0% { transform: translate(0px, 0px); }
            25% { transform: translate(-15px, 10px); }
            50% { transform: translate(-10px, 20px); }
            75% { transform: translate(5px, 10px); }
            100% { transform: translate(0px, 0px); }
        }
        
        @keyframes float-around-3 {
            0% { transform: translate(0px, 0px); }
            33% { transform: translate(15px, -15px); }
            66% { transform: translate(-10px, -10px); }
            100% { transform: translate(0px, 0px); }
        }
        
        @keyframes float-around-4 {
            0% { transform: translate(0px, 0px); }
            50% { transform: translate(-20px, -20px); }
            100% { transform: translate(0px, 0px); }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    @if(auth()->check())
        <div class="container-fluid">
            <div class="row">
                <!-- Sidebar -->
                <nav class="col-12 col-sm-4 col-lg-2 d-block sidebar">
                    <div class="d-flex flex-column h-100">
                        <!-- Sidebar Header -->
                        <div class="sidebar-header">
                            <h5><i class="bi bi-tools me-2"></i>Sistem Peminjaman</h5>
                            <small>Alat & Peralatan</small>
                        </div>
                        
                        <!-- Navigation Menu -->
                        <div class="flex-grow-1 overflow-auto">
                            @if(auth()->user()->isAdmin())
                                @include('layouts.sidebar.admin')
                            @elseif(auth()->user()->isPetugas())
                                @include('layouts.sidebar.petugas')
                            @else
                                @include('layouts.sidebar.peminjam')
                            @endif
                        </div>
                        
                        <!-- User Profile -->
                        <div class="user-profile">
                            <div class="user-name">{{ auth()->user()->name }}</div>
                            <div class="user-role">{{ auth()->user()->role }}</div>
                            <form action="{{ route('logout') }}" method="POST" class="mt-3">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-light w-100">
                                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </nav>

                <!-- Main content -->
                <main class="col-12 col-sm-8 ms-sm-auto col-lg-10 px-md-4 main-content">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h1 class="h2">@yield('page-title', 'Dashboard')</h1>
                        <div class="btn-toolbar mb-2 mb-md-0">
                            @yield('page-actions')
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Errors:</strong>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>
    @else
        @yield('content')
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
    @yield('scripts')
</body>
</html>
