<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absence; // Modèle des absences (à créer si nécessaire)

class AbsenceController extends Controller
{
    public function index()
    {
        
        $absences = Absence::all();
        return view('absence', compact('absences'));
    }
}
