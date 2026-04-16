<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Tool;
use App\Models\ToolReturn;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Loan;
use App\Models\ActivityLog;

class ReportController extends Controller
{

    public function index()
    {
        return view('petugas.reports.index');
    }

    public function toolsReport()
    {
        $tools = Tool::with('category')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();
        $pdf = PDF::loadView('petugas.reports.pdf.tools', compact('tools'));
        return $pdf->download('tools-report.pdf');
    }

    public function loansReport(Request $request)
    {
        $query = Loan::with(['user', 'tool']);

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $loans = $query->get();
        $pdf = PDF::loadView('petugas.reports.pdf.loans', compact('loans'));
        return $pdf->download('loans-report.pdf');
    }

    public function returnsReport(Request $request)
    {
        $query = ToolReturn::with(['loan.user', 'loan.tool']);

        if ($request->filled('date_from')) {
            $query->whereDate('return_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('return_date', '<=', $request->date_to);
        }

        $returns = $query->get();
        $pdf = PDF::loadView('petugas.reports.pdf.returns', compact('returns'));
        return $pdf->download('returns-report.pdf');
    }

    public function activityReport(Request $request)
    {
        $query = ActivityLog::with('user');

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $activities = $query->get();
        $pdf = PDF::loadView('petugas.reports.pdf.activities', compact('activities'));
        return $pdf->download('activity-report.pdf');
    }
}
