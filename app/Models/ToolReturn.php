<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ToolReturn extends Model
{
    use HasFactory;

    #[Fillable(['loan_id', 'return_date', 'condition', 'notes', 'processed_by', 'fine_amount', 'fine_paid'])]

    protected function casts(): array
    {
        return [
            'return_date' => 'date',
            'condition' => 'string',
            'fine_amount' => 'decimal:2',
            'fine_paid' => 'boolean',
        ];
    }

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function getConditionColor(): string
    {
        return match($this->condition) {
            'good' => 'success',
            'damaged' => 'warning',
            'lost' => 'danger',
            default => 'secondary'
        };
    }

    public static function calculateLateDays(Loan $loan, string $returnDate): int
    {
        $dueDate = Carbon::parse($loan->due_date)->startOfDay();
        $returnedAt = Carbon::parse($returnDate)->startOfDay();

        if ($returnedAt->lessThanOrEqualTo($dueDate)) {
            return 0;
        }

        return $dueDate->diffInDays($returnedAt);
    }

    public static function calculateLateFine(Loan $loan, string $returnDate): float
    {
        $lateDays = self::calculateLateDays($loan, $returnDate);
        $finePerDay = (float) env('LOAN_FINE_PER_DAY', 5000);

        if ($lateDays === 0 || $finePerDay <= 0) {
            return 0;
        }

        return $lateDays * $finePerDay * max(1, (int) $loan->quantity);
    }
}
