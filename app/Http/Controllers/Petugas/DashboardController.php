<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\ToolReturn;
use App\Models\Tool;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    public function index()
    {
        $stats = [
            'pending_loans' => Loan::where('status', 'pending')->count(),
            'active_loans' => Loan::where('status', 'borrowed')->count(),
            'overdue_loans' => Loan::where('status', 'borrowed')
                ->where('due_date', '<', now())
                ->count(),
            'total_tools' => Tool::count(),
            'available_tools' => Tool::where('available', '>', 0)->count(),
            'returns_today' => ToolReturn::whereDate('return_date', today())->count(),
            'my_approvals' => Loan::where('approved_by', auth()->id())->count(),
        ];

        $pendingLoans = Loan::with(['user', 'tool'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $overdueLoans = Loan::with(['user', 'tool'])
            ->where('status', 'borrowed')
            ->where('due_date', '<', now())
            ->latest()
            ->take(5)
            ->get();

        return view('petugas.dashboard', compact('stats', 'pendingLoans', 'overdueLoans'));
    }
}
