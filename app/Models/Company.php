<?php

namespace App\Models;

use Database\Factories\CompanyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A drink manufacturer and/or vending machine operator (Suntory, Coca-Cola, DyDo...).
 */
#[Fillable(['slug', 'name_en', 'name_ja', 'logo_path'])]
class Company extends Model
{
    /** @use HasFactory<CompanyFactory> */
    use HasFactory;

    public function drinks(): HasMany
    {
        return $this->hasMany(Drink::class);
    }

    public function vendingMachines(): HasMany
    {
        return $this->hasMany(VendingMachine::class);
    }
}
