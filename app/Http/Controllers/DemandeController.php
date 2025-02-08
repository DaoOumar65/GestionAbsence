<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Demandes;

class DemandeController extends Controller
{
    public function index()
    {
        $demandes = Demandes::all(); // Récupère toutes les demandes
        return view('demande', compact('demandes'));
    }

    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'leave_type' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string',
            'justificatif' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);
    }
}
