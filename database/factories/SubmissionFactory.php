<?php

namespace Database\Factories;

use App\Enums\SubmissionStatus;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Submission>
 */
class SubmissionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'vending_machine_id' => null,
            'location' => VendingMachineFactory::randomPointNear(
                VendingMachineFactory::UMEDA_LAT,
                VendingMachineFactory::UMEDA_LNG,
                1000,
            ),
            'gps_accuracy_m' => fake()->randomFloat(1, 3, 25),
            'status' => SubmissionStatus::Pending,
            'recognizer' => null,
            'ai_result' => null,
            'ai_confidence' => null,
            'final_result' => null,
        ];
    }

    public function status(SubmissionStatus $status): static
    {
        return $this->state(fn (array $attributes) => ['status' => $status]);
    }
}
