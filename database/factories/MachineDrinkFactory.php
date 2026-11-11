<?php

namespace Database\Factories;

use App\Enums\Temperature;
use App\Models\Drink;
use App\Models\MachineDrink;
use App\Models\VendingMachine;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MachineDrink>
 */
class MachineDrinkFactory extends Factory
{
    public function definition(): array
    {
        return [
            'vending_machine_id' => VendingMachine::factory(),
            'drink_id' => Drink::factory(),
            'price_yen' => fake()->randomElement([110, 120, 130, 140, 150, 160, 170, 180]),
            'temperature' => Temperature::Cold,
            'is_available' => true,
            'last_seen_at' => fake()->dateTimeBetween('-30 days'),
        ];
    }

    public function hot(): static
    {
        return $this->state(fn (array $attributes) => ['temperature' => Temperature::Hot]);
    }

    public function soldOut(): static
    {
        return $this->state(fn (array $attributes) => ['is_available' => false]);
    }
}
