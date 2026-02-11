<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Request as RequestModel;

class RequestSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            // Créer quelques demandes pour chaque utilisateur
            RequestModel::create([
                'user_id' => $user->id,
                'type' => 'conge',
                'category' => 'Congé Annuel',
                'start_date' => now()->addDays(10),
                'end_date' => now()->addDays(15),
                'reason' => 'Vacances d\'été',
                'status' => 'pending',
                'days_count' => 6,
            ]);

            RequestModel::create([
                'user_id' => $user->id,
                'type' => 'absence',
                'category' => 'Absence Maladie',
                'start_date' => now()->subDays(5),
                'end_date' => now()->subDays(3),
                'reason' => 'Grippe',
                'status' => 'approved',
                'approved_by' => User::where('role', 'manager')->first()->id ?? null,
                'decision_date' => now()->subDays(4),
                'days_count' => 3,
            ]);
        }
    }
}
