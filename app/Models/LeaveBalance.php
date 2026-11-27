<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveBalance extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'year', 'annual', 'used'];

    protected function casts(): array
    {
        return ['year' => 'integer', 'annual' => 'integer', 'used' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function remaining(): int
    {
        return max(0, $this->annual - $this->used);
    }
}
