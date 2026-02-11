<?php

namespace App\Policies;

use App\Models\Demandes;
use App\Models\User;

class DemandesPolicy
{
    public function view(User $user, Demandes $demande)
    {
        return $user->id === $demande->user_id;
    }

    public function update(User $user, Demandes $demande)
    {
        return $user->id === $demande->user_id && $demande->etat === 'en attente';
    }

    public function delete(User $user, Demandes $demande)
    {
        return $user->id === $demande->user_id && $demande->etat === 'en attente';
    }
}
