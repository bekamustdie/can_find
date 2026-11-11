<?php

namespace App\Models;

use App\Casts\GeographyPoint;
use App\Enums\SubmissionStatus;
use Database\Factories\SubmissionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id', 'vending_machine_id', 'location', 'gps_accuracy_m', 'status',
    'recognizer', 'ai_result', 'ai_confidence', 'final_result',
    'reviewed_by', 'reviewed_at', 'rejection_reason',
])]
class Submission extends Model
{
    /** @use HasFactory<SubmissionFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'location' => GeographyPoint::class,
            'gps_accuracy_m' => 'float',
            'status' => SubmissionStatus::class,
            'ai_result' => 'array',
            'ai_confidence' => 'decimal:3',
            'final_result' => 'array',
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vendingMachine(): BelongsTo
    {
        return $this->belongsTo(VendingMachine::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(SubmissionPhoto::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SubmissionItem::class);
    }
}
