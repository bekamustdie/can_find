<?php

namespace Database\Factories;

use App\Enums\DrinkStatus;
use App\Models\Company;
use App\Models\Drink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Drink>
 */
class DrinkFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'name_ja' => fake()->unique()->words(2, true),
            'name_en' => null,
            'volume_ml' => fake()->randomElement([185, 280, 350, 500, 525, 600]),
            'container' => fake()->randomElement(['can', 'pet', 'bottle']),
            'category' => fake()->randomElement(['tea', 'coffee', 'water', 'soda', 'juice', 'sports']),
            'jan_code' => null,
            'image_path' => null,
            'status' => DrinkStatus::Approved,
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => ['status' => DrinkStatus::Pending]);
    }
}
