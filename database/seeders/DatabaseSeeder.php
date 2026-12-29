<?php

namespace Database\Seeders;

use App\Models\User;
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
        // User::factory(10)->create();
        // Comptes de démonstration, mot de passe : password
        User::factory()->convoyeur()->create(['telephone' => '+221770000001']);
        User::factory()->voyageur()->create(['telephone' => '+221770000002']);
    }
}
