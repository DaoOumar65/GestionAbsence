<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Demandes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DemandeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $demandes = Demandes::with('user')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        return view('demande', compact('demandes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'motif' => 'nullable|string',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'justificatif' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $justificatifPath = null;
        if ($request->hasFile('justificatif')) {
            $justificatifPath = $request->file('justificatif')->store('justificatifs', 'public');
        }

        Demandes::create([
            'user_id' => Auth::id(),
            'type' => $validated['type'],
            'motif' => $validated['motif'] ?? null,
            'date_debut' => $validated['date_debut'],
            'date_fin' => $validated['date_fin'],
            'etat' => 'en attente',
            'justificatif' => $justificatifPath,
        ]);

        return redirect()->route('absence')->with('success', 'Demande créée avec succès.');
    }

    public function update(Request $request, $id)
    {
        $demande = Demandes::where('user_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'motif' => 'nullable|string',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'justificatif' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('justificatif')) {
            if ($demande->justificatif) {
                Storage::disk('public')->delete($demande->justificatif);
            }
            $validated['justificatif'] = $request->file('justificatif')->store('justificatifs', 'public');
        }

        $demande->update($validated);

        return redirect()->route('absence')->with('success', 'Demande mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $demande = Demandes::where('user_id', Auth::id())->findOrFail($id);

        if ($demande->justificatif) {
            Storage::disk('public')->delete($demande->justificatif);
        }

        $demande->delete();

        return redirect()->route('absence')->with('success', 'Demande supprimée avec succès.');
    }
}
