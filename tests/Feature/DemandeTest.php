<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Demandes;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DemandeTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_demande()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/demande', [
            'type' => 'Absence Maladie',
            'motif' => 'Grippe',
            'date_debut' => now()->addDay()->format('Y-m-d'),
            'date_fin' => now()->addDays(3)->format('Y-m-d'),
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('demandes', [
            'user_id' => $user->id,
            'type' => 'Absence Maladie',
        ]);
    }

    public function test_user_can_view_their_demandes()
    {
        $user = User::factory()->create();
        Demandes::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get('/absence');

        $response->assertStatus(200);
    }

    public function test_user_cannot_view_other_users_demandes()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        
        $demande = Demandes::factory()->create(['user_id' => $user2->id]);

        $response = $this->actingAs($user1)->get('/absence');

        $response->assertStatus(200);
        $response->assertDontSee($demande->type);
    }
}
