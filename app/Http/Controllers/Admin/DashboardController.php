<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Tool;
use App\Models\Category;
use App\Models\Loan;
use App\Models\ToolReturn;
use App\Models\ActivityLog;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_tools' => Tool::count(),
            'total_categories' => Category::count(),
            'pending_loans' => Loan::where('status', 'pending')->count(),
            'active_loans' => Loan::where('status', 'borrowed')->count(),
            'overdue_loans' => Loan::where('status', 'borrowed')
                ->where('due_date', '<', now())
                ->count(),
            'total_returns' => ToolReturn::count(),
            'recent_activities' => ActivityLog::with('user')
                ->latest()
                ->take(10)
                ->get(),
        ];

        $loanStatusData = Loan::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $toolConditionData = Tool::selectRaw('`condition` as tool_condition, COUNT(*) as count')
            ->groupBy('condition')
            ->pluck('count', 'tool_condition')
            ->toArray();

        return view('admin.dashboard', compact('stats', 'loanStatusData', 'toolConditionData'));
    }
}
