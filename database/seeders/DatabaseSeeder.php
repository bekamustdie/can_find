<?php

namespace Database\Seeders;

use Database\Seeders\Demo\DemoSubmissionSeeder;
use Database\Seeders\Demo\DemoUserSeeder;
use Database\Seeders\Demo\DemoVendingMachineSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Reference data: needed in every environment, safe to re-run.
        $this->call([
            CompanySeeder::class,
            DrinkSeeder::class,
        ]);

        // Fake demo data around Umeda: never in production.
        if (app()->environment(['local', 'testing'])) {
            $this->call([
                DemoUserSeeder::class,
                DemoVendingMachineSeeder::class,
                DemoSubmissionSeeder::class,
            ]);
        }
    }
}
