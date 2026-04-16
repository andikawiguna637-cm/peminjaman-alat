<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Tool;
use App\Models\Loan;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $stats = [
            'total_loans' => $user->loans()->count(),
            'pending_loans' => $user->loans()->where('status', 'pending')->count(),
            'active_loans' => $user->loans()->where('status', 'borrowed')->count(),
            'returned_loans' => $user->loans()->where('status', 'returned')->count(),
            'overdue_loans' => $user->loans()
                ->where('status', 'borrowed')
                ->where('due_date', '<', now())
                ->count(),
        ];

        $recentLoans = $user->loans()
            ->with('tool')
            ->latest()
            ->take(5)
            ->get();

        $availableTools = Tool::where('available', '>', 0)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        return view('peminjam.dashboard', compact('stats', 'recentLoans', 'availableTools'));
    }
}
