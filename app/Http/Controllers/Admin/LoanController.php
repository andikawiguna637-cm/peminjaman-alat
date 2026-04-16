<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;
use App\Models\ActivityLog;

class LoanController extends Controller
{

    public function index()
    {
        $loans = Loan::with(['user', 'tool', 'approvedBy'])
            ->latest()
            ->paginate(10);
        return view('admin.loans.index', compact('loans'));
    }

    public function show(Loan $loan)
    {
        $loan->load(['user', 'tool', 'approvedBy', 'returnRecord']);
        return view('admin.loans.show', compact('loan'));
    }

    public function approve(Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Loan is no longer pending.');
        }

        if ($loan->tool->available < $loan->quantity) {
            return redirect()->back()
                ->with('error', 'Tool stock is not sufficient for this request.');
        }

        $loan->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        $loan->tool->decrement('available', $loan->quantity);

        ActivityLog::log(auth()->id(), 'approve_loan', "Approved loan for {$loan->tool->name} by {$loan->user->name}", 'Loan', $loan->id);

        return redirect()->back()
            ->with('success', 'Loan approved successfully.');
    }

    public function reject(Request $request, Loan $loan)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        if ($loan->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Loan is no longer pending.');
        }

        $loan->update([
            'status' => 'rejected',
            'notes' => $request->rejection_reason,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        ActivityLog::log(auth()->id(), 'reject_loan', "Rejected loan for {$loan->tool->name} by {$loan->user->name}", 'Loan', $loan->id);

        return redirect()->back()
            ->with('success', 'Loan rejected successfully.');
    }

    public function destroy(Loan $loan)
    {
        if ($loan->status === 'borrowed') {
            return redirect()->back()
                ->with('error', 'Cannot delete borrowed loan.');
        }

        $loanInfo = "Loan for {$loan->tool->name} by {$loan->user->name}";
        $loan->delete();

        ActivityLog::log(auth()->id(), 'delete_loan', "Deleted {$loanInfo}", 'Loan', $loan->id);

        return redirect()->route('admin.loans.index')
            ->with('success', 'Loan deleted successfully.');
    }
}
