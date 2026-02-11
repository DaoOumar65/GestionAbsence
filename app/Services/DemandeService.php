<?php

namespace App\Services;

use App\Models\Demandes;
use App\Models\LeaveRequest;
use Illuminate\Support\Facades\Auth;

class DemandeService
{
    public function getStatistics()
    {
        $userId = Auth::id();
        
        return [
            'conges_en_cours' => LeaveRequest::where('user_id', $userId)
                ->where('status', 'pending')
                ->count(),
            'absences_en_cours' => Demandes::where('user_id', $userId)
                ->where('etat', 'en attente')
                ->count(),
            'total_demandes' => Demandes::where('user_id', $userId)->count() + 
                LeaveRequest::where('user_id', $userId)->count(),
        ];
    }

    public function getRecentDemandes($limit = 5)
    {
        return Demandes::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->take($limit)
            ->get();
    }
}
