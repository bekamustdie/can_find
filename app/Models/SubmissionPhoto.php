<?php

namespace App\Models;

use App\Casts\GeographyPoint;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'submission_id', 'disk', 'path', 'width', 'height', 'taken_at',
    'exif_location', 'perceptual_hash', 'training_consent',
])]
class SubmissionPhoto extends Model
{
    protected function casts(): array
    {
        return [
            'width' => 'integer',
            'height' => 'integer',
            'taken_at' => 'datetime',
            'exif_location' => GeographyPoint::class,
            'training_consent' => 'boolean',
        ];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SubmissionItem::class);
    }
}
