<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\ToolReturn;
use App\Models\Loan;
use Illuminate\Http\Request;
use App\Models\ActivityLog;

class ReturnController extends Controller
{

    public function index()
    {
        $returns = ToolReturn::with(['loan.user', 'loan.tool', 'processedBy'])->latest()->paginate(10);
        return view('petugas.returns.index', compact('returns'));
    }

    public function create()
    {
        $loans = Loan::where('status', 'borrowed')->with(['user', 'tool'])->get();
        return view('petugas.returns.create', compact('loans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'loan_id' => 'required|exists:loans,id',
            'return_date' => 'required|date',
            'condition' => 'required|in:good,damaged,lost',
            'notes' => 'nullable|string|max:500',
            'fine_amount' => 'nullable|numeric|min:0',
        ]);

        $loan = Loan::findOrFail($request->loan_id);

        if ($loan->status !== 'borrowed') {
            return redirect()->back()
                ->with('error', 'Invalid loan status.');
        }

        $lateFine = ToolReturn::calculateLateFine($loan, $request->return_date);
        $manualFine = (float) ($request->fine_amount ?? 0);
        $totalFine = max($lateFine, $manualFine);

        $return = ToolReturn::create([
            'loan_id' => $request->loan_id,
            'return_date' => $request->return_date,
            'condition' => $request->condition,
            'notes' => $request->notes,
            'processed_by' => auth()->id(),
            'fine_amount' => $totalFine,
        ]);

        $loan->update(['status' => 'returned']);
        $loan->tool->increment('available', $loan->quantity);

        ActivityLog::log(auth()->id(), 'process_return', "Processed return for {$loan->tool->name} by {$loan->user->name}", 'ToolReturn', $return->id);

        return redirect()->route('petugas.returns.index')
            ->with('success', 'Return processed successfully.');
    }

    public function show(ToolReturn $return)
    {
        $return->load(['loan.user', 'loan.tool', 'processedBy']);
        return view('petugas.returns.show', compact('return'));
    }

    public function monitor()
    {
        $activeLoans = Loan::with(['user', 'tool'])
            ->where('status', 'borrowed')
            ->latest()
            ->paginate(10);
        return view('petugas.returns.monitor', compact('activeLoans'));
    }
}
