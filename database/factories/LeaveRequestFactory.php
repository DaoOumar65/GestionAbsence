<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LeaveRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'leave_type' => $this->faker->randomElement(['Congé Annuel', 'Congé Maladie', 'Congé Exceptionnel']),
            'start_date' => $this->faker->dateTimeBetween('now', '+1 month'),
            'start_time' => null,
            'end_date' => $this->faker->dateTimeBetween('+1 month', '+2 months'),
            'end_time' => null,
            'comment' => $this->faker->sentence(),
            'status' => $this->faker->randomElement(['pending', 'approved', 'rejected']),
            'approved_by' => null,
            'decision_date' => null,
            'rejection_reason' => null,
            'attachment' => null,
            'priority_level' => $this->faker->numberBetween(0, 5),
            'updated_by' => null,
        ];
    }
}
