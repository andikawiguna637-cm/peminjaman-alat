<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ToolReturn;
use Illuminate\Http\Request;
use App\Models\ActivityLog;

class ReturnController extends Controller
{

    public function index()
    {
        $returns = ToolReturn::with(['loan.user', 'loan.tool', 'processedBy'])->latest()->paginate(10);
        return view('admin.returns.index', compact('returns'));
    }

    public function create()
    {
        $loans = \App\Models\Loan::where('status', 'borrowed')->with(['user', 'tool'])->get();
        return view('admin.returns.create', compact('loans'));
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

        $loan = \App\Models\Loan::findOrFail($request->loan_id);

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

        return redirect()->route('admin.returns.index')
            ->with('success', 'Return processed successfully.');
    }

    public function show(ToolReturn $return)
    {
        $return->load(['loan.user', 'loan.tool', 'processedBy']);
        return view('admin.returns.show', compact('return'));
    }

    public function edit(ToolReturn $return)
    {
        $return->load(['loan.user', 'loan.tool']);
        return view('admin.returns.edit', compact('return'));
    }

    public function update(Request $request, ToolReturn $return)
    {
        $request->validate([
            'return_date' => 'required|date',
            'condition' => 'required|in:good,damaged,lost',
            'notes' => 'nullable|string|max:500',
            'fine_amount' => 'nullable|numeric|min:0',
            'fine_paid' => 'boolean',
        ]);

        $oldValues = $return->toArray();
        $lateFine = ToolReturn::calculateLateFine($return->loan, $request->return_date);
        $manualFine = (float) ($request->fine_amount ?? 0);
        $return->update([
            'return_date' => $request->return_date,
            'condition' => $request->condition,
            'notes' => $request->notes,
            'fine_amount' => max($lateFine, $manualFine),
            'fine_paid' => (bool) $request->boolean('fine_paid'),
        ]);

        ActivityLog::log(auth()->id(), 'update_return', "Updated return for {$return->loan->tool->name}", 'ToolReturn', $return->id, $oldValues, $return->toArray());

        return redirect()->route('admin.returns.index')
            ->with('success', 'Return updated successfully.');
    }

    public function destroy(ToolReturn $return)
    {
        $loan = $return->loan;
        $returnInfo = "Return for {$loan->tool->name} by {$loan->user->name}";
        
        $return->delete();

        ActivityLog::log(auth()->id(), 'delete_return', "Deleted {$returnInfo}", 'ToolReturn', $return->id);

        return redirect()->route('admin.returns.index')
            ->with('success', 'Return deleted successfully.');
    }
}
