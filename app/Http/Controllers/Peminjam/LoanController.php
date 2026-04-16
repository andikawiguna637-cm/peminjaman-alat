<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\Tool;
use Illuminate\Http\Request;
use App\Models\ActivityLog;

class LoanController extends Controller
{
    public function index()
    {
        $loans = auth()->user()->loans()
            ->with('tool')
            ->latest()
            ->paginate(10);
        return view('peminjam.loans.index', compact('loans'));
    }

    public function show(Loan $loan)
    {
        if ($loan->user_id !== auth()->id()) {
            abort(403);
        }
        
        $loan->load(['tool', 'approvedBy', 'returnRecord']);
        return view('peminjam.loans.show', compact('loan'));
    }

    public function create(Tool $tool)
    {
        if (!$tool->isAvailable()) {
            return redirect()->back()
                ->with('error', 'Tool is not available for loan.');
        }

        return view('peminjam.loans.create', compact('tool'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tool_id' => 'required|exists:tools,id',
            'quantity' => 'required|integer|min:1|max:5',
            'loan_date' => 'required|date|after_or_equal:today',
            'due_date' => 'required|date|after:loan_date',
            'borrower_name' => 'required|string|max:255',
            'borrower_phone' => 'required|string|max:20',
            'borrower_address' => 'required|string|max:500',
            'borrower_email' => 'required|email|max:255',
            'borrower_institution' => 'required|string|max:255',
            'notes' => 'nullable|string|max:500',
        ]);

        $tool = Tool::findOrFail($request->tool_id);

        if ($tool->available < $request->quantity) {
            return redirect()->back()
                ->with('error', 'Requested quantity exceeds available stock.');
        }

        // Create loan with borrower details
        $loan = Loan::create([
            'user_id' => auth()->id(),
            'tool_id' => $request->tool_id,
            'quantity' => $request->quantity,
            'loan_date' => $request->loan_date,
            'due_date' => $request->due_date,
            'borrower_name' => $request->borrower_name,
            'borrower_phone' => $request->borrower_phone,
            'borrower_address' => $request->borrower_address,
            'borrower_email' => $request->borrower_email,
            'borrower_institution' => $request->borrower_institution,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        ActivityLog::log(auth()->id(), 'request_loan', "Requested loan for {$tool->name} by {$request->borrower_name}", 'Loan', $loan->id);

        return redirect()->route('peminjam.loans.index')
            ->with('success', 'Loan request submitted successfully. We will contact you soon.');
    }

    public function cancel(Loan $loan)
    {
        if ($loan->user_id !== auth()->id()) {
            abort(403);
        }

        if ($loan->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Cannot cancel loan that is no longer pending.');
        }

        $loan->update(['status' => 'cancelled']);

        ActivityLog::log(auth()->id(), 'cancel_loan', "Cancelled loan for {$loan->tool->name}", 'Loan', $loan->id);

        return redirect()->back()
            ->with('success', 'Loan cancelled successfully.');
    }
}
