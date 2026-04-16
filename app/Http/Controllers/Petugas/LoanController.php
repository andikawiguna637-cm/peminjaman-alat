<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;
use App\Models\ActivityLog;

class LoanController extends Controller
{

    public function index()
    {
        $loans = Loan::with(['user', 'tool', 'approvedBy'])->latest()->paginate(10);
        return view('petugas.loans.index', compact('loans'));
    }

    public function show(Loan $loan)
    {
        $loan->load(['user', 'tool', 'approvedBy', 'returnRecord']);
        return view('petugas.loans.show', compact('loan'));
    }

    public function pending()
    {
        $loans = Loan::with(['user', 'tool'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(10);
        return view('petugas.loans.pending', compact('loans'));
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

    public function markAsBorrowed(Loan $loan)
    {
        if ($loan->status !== 'approved') {
            return redirect()->back()
                ->with('error', 'Loan must be approved first.');
        }

        $loan->update(['status' => 'borrowed']);

        ActivityLog::log(auth()->id(), 'mark_borrowed', "Marked loan for {$loan->tool->name} as borrowed", 'Loan', $loan->id);

        return redirect()->back()
            ->with('success', 'Loan marked as borrowed successfully.');
    }

    public function overdue()
    {
        $loans = Loan::with(['user', 'tool'])
            ->where('status', 'borrowed')
            ->where('due_date', '<', now())
            ->latest()
            ->paginate(10);
        return view('petugas.loans.overdue', compact('loans'));
    }
}
