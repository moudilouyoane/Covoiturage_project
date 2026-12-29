<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'nom' => fake()->lastName(),
            'prenom' => fake()->firstName(),
            'date_naissance' => fake()->dateTimeBetween('-60 years', '-18 years')->format('Y-m-d'),
            'sexe' => fake()->randomElement(['homme', 'femme']),
            'telephone' => '+22177'.fake()->unique()->numerify('#######'),
            'adresse' => 'Thiès',
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'voyageur',
            'remember_token' => Str::random(10),
        ];
    }

    /** Voyageur complet : compte, profil et wallet. */
    public function voyageur(): static
    {
        return $this->state(['role' => 'voyageur'])
            ->afterCreating(function (User $user) {
                $user->profilVoyageur()->create();
                $user->wallet()->create();
            });
    }

    /** Convoyeur complet : compte, profil, véhicule et wallet. */
    public function convoyeur(): static
    {
        return $this->state(['role' => 'convoyeur'])
            ->afterCreating(function (User $user) {
                $user->profilConvoyeur()->create(['lieu_depart' => 'Thiès']);
                $user->vehicules()->create([
                    'marque' => 'Toyota',
                    'nb_places_max' => 4,
                    'climatisation' => true,
                ]);
                $user->wallet()->create();
            });
    }
}
