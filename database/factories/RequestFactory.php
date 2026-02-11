<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RequestFactory extends Factory
{
    protected $model = \App\Models\Request::class;

    public function definition(): array
    {
        $type = $this->faker->randomElement(['conge', 'absence']);
        $categories = [
            'conge' => ['Congé Annuel', 'Congé Maladie', 'Congé Exceptionnel'],
            'absence' => ['Absence Maladie', 'Absence Urgence', 'Absence Personnelle']
        ];

        return [
            'user_id' => User::factory(),
            'type' => $type,
            'category' => $this->faker->randomElement($categories[$type]),
            'start_date' => $this->faker->dateTimeBetween('now', '+1 month'),
            'end_date' => $this->faker->dateTimeBetween('+1 month', '+2 months'),
            'start_time' => null,
            'end_time' => null,
            'reason' => $this->faker->sentence(),
            'status' => $this->faker->randomElement(['pending', 'approved', 'rejected']),
            'approved_by' => null,
            'decision_date' => null,
            'rejection_reason' => null,
            'attachment' => null,
            'days_count' => $this->faker->numberBetween(1, 15),
        ];
    }
}
