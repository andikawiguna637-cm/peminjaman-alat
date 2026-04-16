<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'model_type',
        'model_id',
        'description',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function log($user_id, $action, $description = null, $model_type = null, $model_id = null, $old_values = null, $new_values = null)
    {
        return static::create([
            'user_id' => $user_id,
            'action' => $action,
            'description' => $description,
            'model_type' => $model_type,
            'model_id' => $model_id,
            'old_values' => $old_values,
            'new_values' => $new_values,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
