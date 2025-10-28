<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MonthlyReward extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'month', 'year', 'reward_amount', 'qualified', 'qualification_notes'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
