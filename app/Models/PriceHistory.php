<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table(name: 'price_history', timestamps: false)]
#[Fillable(['machine_drink_id', 'price_yen', 'observed_at', 'submission_id'])]
class PriceHistory extends Model
{
    protected function casts(): array
    {
        return [
            'price_yen' => 'integer',
            'observed_at' => 'datetime',
        ];
    }

    public function machineDrink(): BelongsTo
    {
        return $this->belongsTo(MachineDrink::class);
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }
}
