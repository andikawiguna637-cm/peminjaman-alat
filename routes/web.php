<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('users', App\Http\Controllers\Admin\UserController::class);
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
    Route::resource('tools', App\Http\Controllers\Admin\ToolController::class);
    
    Route::prefix('loans')->name('loans.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\LoanController::class, 'index'])->name('index');
        Route::get('/{loan}', [App\Http\Controllers\Admin\LoanController::class, 'show'])->name('show');
        Route::post('/{loan}/approve', [App\Http\Controllers\Admin\LoanController::class, 'approve'])->name('approve');
        Route::post('/{loan}/reject', [App\Http\Controllers\Admin\LoanController::class, 'reject'])->name('reject');
        Route::delete('/{loan}', [App\Http\Controllers\Admin\LoanController::class, 'destroy'])->name('destroy');
    });
    
    Route::prefix('returns')->name('returns.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\ReturnController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Admin\ReturnController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Admin\ReturnController::class, 'store'])->name('store');
        Route::get('/{return}', [App\Http\Controllers\Admin\ReturnController::class, 'show'])->name('show');
        Route::get('/{return}/edit', [App\Http\Controllers\Admin\ReturnController::class, 'edit'])->name('edit');
        Route::put('/{return}', [App\Http\Controllers\Admin\ReturnController::class, 'update'])->name('update');
        Route::delete('/{return}', [App\Http\Controllers\Admin\ReturnController::class, 'destroy'])->name('destroy');
    });
    
    Route::prefix('activity-logs')->name('activity-logs.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('index');
        Route::delete('/clear', [App\Http\Controllers\Admin\ActivityLogController::class, 'clear'])->name('clear');
        Route::get('/{activityLog}', [App\Http\Controllers\Admin\ActivityLogController::class, 'show'])->name('show');
        Route::delete('/{activityLog}', [App\Http\Controllers\Admin\ActivityLogController::class, 'destroy'])->name('destroy');
    });
});

Route::prefix('petugas')->name('petugas.')->middleware(['auth', 'petugas'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Petugas\DashboardController::class, 'index'])->name('dashboard');
    
    Route::prefix('loans')->name('loans.')->group(function () {
        Route::get('/', [App\Http\Controllers\Petugas\LoanController::class, 'index'])->name('index');
        Route::get('/pending', [App\Http\Controllers\Petugas\LoanController::class, 'pending'])->name('pending');
        Route::get('/overdue', [App\Http\Controllers\Petugas\LoanController::class, 'overdue'])->name('overdue');
        Route::get('/{loan}', [App\Http\Controllers\Petugas\LoanController::class, 'show'])->name('show');
        Route::post('/{loan}/approve', [App\Http\Controllers\Petugas\LoanController::class, 'approve'])->name('approve');
        Route::post('/{loan}/reject', [App\Http\Controllers\Petugas\LoanController::class, 'reject'])->name('reject');
        Route::post('/{loan}/mark-borrowed', [App\Http\Controllers\Petugas\LoanController::class, 'markAsBorrowed'])->name('mark-borrowed');
    });
    
    Route::prefix('returns')->name('returns.')->group(function () {
        Route::get('/', [App\Http\Controllers\Petugas\ReturnController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Petugas\ReturnController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Petugas\ReturnController::class, 'store'])->name('store');
        Route::get('/{return}', [App\Http\Controllers\Petugas\ReturnController::class, 'show'])->name('show');
        Route::get('/monitor', [App\Http\Controllers\Petugas\ReturnController::class, 'monitor'])->name('monitor');
    });
    
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [App\Http\Controllers\Petugas\ReportController::class, 'index'])->name('index');
        Route::get('/tools', [App\Http\Controllers\Petugas\ReportController::class, 'toolsReport'])->name('tools');
        Route::get('/loans', [App\Http\Controllers\Petugas\ReportController::class, 'loansReport'])->name('loans');
        Route::get('/returns', [App\Http\Controllers\Petugas\ReportController::class, 'returnsReport'])->name('returns');
        Route::get('/activities', [App\Http\Controllers\Petugas\ReportController::class, 'activityReport'])->name('activities');
    });
});

Route::prefix('peminjam')->name('peminjam.')->middleware(['auth', 'peminjam'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Peminjam\DashboardController::class, 'index'])->name('dashboard');
    
    Route::prefix('tools')->name('tools.')->group(function () {
        Route::get('/', [App\Http\Controllers\Peminjam\ToolController::class, 'index'])->name('index');
        Route::get('/search', [App\Http\Controllers\Peminjam\ToolController::class, 'search'])->name('search');
        Route::get('/{tool}', [App\Http\Controllers\Peminjam\ToolController::class, 'show'])->name('show');
    });
    
    Route::prefix('loans')->name('loans.')->group(function () {
        Route::get('/', [App\Http\Controllers\Peminjam\LoanController::class, 'index'])->name('index');
        Route::get('/{loan}', [App\Http\Controllers\Peminjam\LoanController::class, 'show'])->name('show');
        Route::get('/create/{tool}', [App\Http\Controllers\Peminjam\LoanController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Peminjam\LoanController::class, 'store'])->name('store');
        Route::post('/{loan}/cancel', [App\Http\Controllers\Peminjam\LoanController::class, 'cancel'])->name('cancel');
    });
    
    Route::prefix('returns')->name('returns.')->group(function () {
        Route::get('/create/{loan}', [App\Http\Controllers\Peminjam\ReturnController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Peminjam\ReturnController::class, 'store'])->name('store');
        Route::get('/history', [App\Http\Controllers\Peminjam\ReturnController::class, 'history'])->name('history');
    });
});
