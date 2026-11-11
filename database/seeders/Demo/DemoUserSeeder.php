<?php

namespace Database\Seeders\Demo;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Demo accounts for local development. Password for all: "password".
 */
class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->admin()->create(['name' => 'Admin', 'email' => 'admin@example.com', 'reputation' => 100]);
        User::factory()->moderator()->create(['name' => 'Moderator', 'email' => 'moder@example.com', 'reputation' => 50]);
        User::factory()->create(['name' => 'Test User', 'email' => 'user@example.com', 'role' => UserRole::User, 'reputation' => 5]);

        User::factory(5)->create();
    }
}
