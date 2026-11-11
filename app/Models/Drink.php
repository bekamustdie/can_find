<?php

namespace App\Models;

use App\Enums\DrinkStatus;
use Database\Factories\DrinkFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'company_id', 'name_ja', 'name_en', 'volume_ml', 'container',
    'category', 'jan_code', 'image_path', 'status', 'created_by',
])]
class Drink extends Model
{
    /** @use HasFactory<DrinkFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'volume_ml' => 'integer',
            'status' => DrinkStatus::class,
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function machineDrinks(): HasMany
    {
        return $this->hasMany(MachineDrink::class);
    }

    public function vendingMachines(): BelongsToMany
    {
        return $this->belongsToMany(VendingMachine::class, 'machine_drinks')
            ->using(MachineDrink::class)
            ->withPivot(['id', 'price_yen', 'temperature', 'is_available', 'last_seen_at'])
            ->withTimestamps();
    }
}
