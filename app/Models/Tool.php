<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tool extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'code',
        'category_id',
        'available',
        'stock',
        'image',
        'condition',
        'created_at',
        'updated_at'
    ];

    protected function casts(): array
    {
        return [
            'condition' => 'string',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function isAvailable(): bool
    {
        return $this->available > 0;
    }

    public function getAvailabilityStatus(): string
    {
        return $this->isAvailable() ? 'Available' : 'Not Available';
    }
}
