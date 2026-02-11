<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DemandesFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => $this->faker->randomElement(['Absence Maladie', 'Absence Urgence', 'Absence Personnelle']),
            'motif' => $this->faker->sentence(),
            'date_debut' => $this->faker->dateTimeBetween('now', '+1 month'),
            'date_fin' => $this->faker->dateTimeBetween('+1 month', '+2 months'),
            'etat' => $this->faker->randomElement(['en attente', 'acceptée', 'refusée']),
            'justificatif' => null,
        ];
    }
}
