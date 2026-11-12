<?php

namespace App\Models;

use App\Casts\GeographyPoint;
use App\Enums\MachineStatus;
use Database\Factories\VendingMachineFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Arr;

#[Fillable([
    'company_id', 'location', 'address', 'landmark', 'payment_methods',
    'is_indoor', 'status', 'last_verified_at', 'created_by',
])]
class VendingMachine extends Model
{
    /** @use HasFactory<VendingMachineFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'location' => GeographyPoint::class,
            'payment_methods' => 'array',
            'is_indoor' => 'boolean',
            'status' => MachineStatus::class,
            'last_verified_at' => 'datetime',
        ];
    }

    /**
     * Machines within $radius meters of a point, nearest first.
     * Adds a "distance_m" column to each result.
     */
    

    #[Scope]
    protected function nearby(Builder $query, float $lat, float $lng, int $radius = 1000, ): void
    {
        $query
            ->select('vending_machines.*')
            ->selectRaw('round(ST_Distance(location, ST_MakePoint(?, ?)::geography)) as distance_m', [$lng, $lat])
            ->whereRaw('ST_DWithin(location, ST_MakePoint(?, ?)::geography, ?)', [$lng, $lat, $radius])
            ->orderBy('distance_m');
    }

    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('status', MachineStatus::Active);
    }
    
    #[Scope]
    protected function sells(Builder $query, int|array $drinkIds ): void
    {
        $drinkIds = Arr::wrap($drinkIds);
        $query->whereHas('machineDrinks', function (Builder $q) use ($drinkIds) {
            $q->whereIn('drink_id', $drinkIds);
        });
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

    public function drinks(): BelongsToMany
    {
        return $this->belongsToMany(Drink::class, 'machine_drinks')
            ->using(MachineDrink::class)
            ->withPivot(['id', 'price_yen', 'temperature', 'is_available', 'last_seen_at'])
            ->withTimestamps();
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }
}
