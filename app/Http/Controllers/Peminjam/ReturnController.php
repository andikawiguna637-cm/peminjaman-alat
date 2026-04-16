<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\ToolReturn;
use App\Models\Loan;
use Illuminate\Http\Request;

class ReturnController extends Controller
{
    public function create(Loan $loan)
    {
        if ($loan->user_id !== auth()->id()) {
            abort(403);
        }

        if ($loan->status !== 'borrowed') {
            return redirect()->back()
                ->with('error', 'Tool is not currently borrowed.');
        }

        return view('peminjam.returns.create', compact('loan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'loan_id' => 'required|exists:loans,id',
            'return_date' => 'required|date|before_or_equal:today',
            'notes' => 'nullable|string|max:500',
        ]);

        $loan = Loan::findOrFail($request->loan_id);

        if ($loan->user_id !== auth()->id()) {
            abort(403);
        }

        if ($loan->status !== 'borrowed') {
            return redirect()->back()
                ->with('error', 'Invalid loan status.');
        }

        $lateFine = ToolReturn::calculateLateFine($loan, $request->return_date);

        $return = ToolReturn::create([
            'loan_id' => $request->loan_id,
            'return_date' => $request->return_date,
            'condition' => 'good',
            'notes' => $request->notes,
            'processed_by' => null,
            'fine_amount' => $lateFine,
        ]);

        $loan->update(['status' => 'returned_pending']);

        return redirect()->route('peminjam.loans.index')
            ->with('success', 'Return request submitted. Please wait for staff confirmation.');
    }

    public function history()
    {
        $returns = ToolReturn::whereHas('loan', function($query) {
            $query->where('user_id', auth()->id());
        })->with(['loan.tool', 'processedBy'])->latest()->paginate(10);

        return view('peminjam.returns.history', compact('returns'));
    }
}
