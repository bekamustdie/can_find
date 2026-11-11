<?php

namespace Database\Factories;

use App\Enums\MachineStatus;
use App\Models\Company;
use App\Models\VendingMachine;
use App\ValueObjects\Point;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VendingMachine>
 */
class VendingMachineFactory extends Factory
{
    /** Umeda, Osaka: the default area for demo data. */
    public const UMEDA_LAT = 34.7038;

    public const UMEDA_LNG = 135.4970;

    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'location' => self::randomPointNear(self::UMEDA_LAT, self::UMEDA_LNG, 1000),
            'address' => null,
            'landmark' => null,
            'payment_methods' => fake()->randomElement([
                ['cash'],
                ['cash', 'ic'],
                ['cash', 'ic', 'qr'],
            ]),
            'is_indoor' => fake()->boolean(25),
            'status' => MachineStatus::Active,
            'last_verified_at' => fake()->dateTimeBetween('-60 days'),
        ];
    }

    /**
     * Place the machine at a random spot within $radius meters of a point.
     */
    public function near(float $lat, float $lng, int $radius = 1000): static
    {
        return $this->state(fn (array $attributes) => [
            'location' => self::randomPointNear($lat, $lng, $radius),
        ]);
    }

    public function unconfirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => MachineStatus::Unconfirmed,
            'last_verified_at' => null,
        ]);
    }

    /**
     * Uniformly random point inside a circle (meters), good enough for small radii.
     */
    public static function randomPointNear(float $lat, float $lng, int $radius): Point
    {
        $distance = $radius * sqrt(mt_rand() / mt_getrandmax());
        $angle = deg2rad(mt_rand(0, 359));

        $metersPerDegreeLat = 111_320;
        $metersPerDegreeLng = 111_320 * cos(deg2rad($lat));

        return new Point(
            lat: $lat + ($distance * cos($angle)) / $metersPerDegreeLat,
            lng: $lng + ($distance * sin($angle)) / $metersPerDegreeLng,
        );
    }
}
