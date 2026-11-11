<?php

namespace App\Models;

use App\Enums\Temperature;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'submission_id', 'submission_photo_id', 'drink_id', 'raw_name', 'price_yen',
    'temperature', 'is_sold_out', 'confidence', 'bbox', 'is_confirmed',
])]
class SubmissionItem extends Model
{
    protected function casts(): array
    {
        return [
            'price_yen' => 'integer',
            'temperature' => Temperature::class,
            'is_sold_out' => 'boolean',
            'confidence' => 'decimal:3',
            'bbox' => 'array',
            'is_confirmed' => 'boolean',
        ];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    public function photo(): BelongsTo
    {
        return $this->belongsTo(SubmissionPhoto::class, 'submission_photo_id');
    }

    public function drink(): BelongsTo
    {
        return $this->belongsTo(Drink::class);
    }
}
