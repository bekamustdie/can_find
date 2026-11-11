<?php

namespace App\Models;

use App\Enums\Temperature;
use Database\Factories\MachineDrinkFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * A drink in a specific machine, with its current price.
 * It is a pivot between vending_machines and drinks, but also a model of its own.
 */
#[Fillable([
    'vending_machine_id', 'drink_id', 'price_yen', 'temperature',
    'is_available', 'last_seen_at', 'source_submission_id',
])]
class MachineDrink extends Pivot
{
    /** @use HasFactory<MachineDrinkFactory> */
    use HasFactory;

    protected $table = 'machine_drinks';

    public $incrementing = true;

    protected function casts(): array
    {
        return [
            'price_yen' => 'integer',
            'temperature' => Temperature::class,
            'is_available' => 'boolean',
            'last_seen_at' => 'datetime',
        ];
    }

    public function vendingMachine(): BelongsTo
    {
        return $this->belongsTo(VendingMachine::class);
    }

    public function drink(): BelongsTo
    {
        return $this->belongsTo(Drink::class);
    }

    public function sourceSubmission(): BelongsTo
    {
        return $this->belongsTo(Submission::class, 'source_submission_id');
    }

    public function priceHistory(): HasMany
    {
        return $this->hasMany(PriceHistory::class)->orderByDesc('observed_at');
    }
}
