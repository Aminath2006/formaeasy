<?php

namespace App\Http\Controllers\dashboard;

use App\Models\ValidationUeEtudiant;

class SessionDeRaTrapageController extends Controller
{
    public function index()
    {
        $etudiant = ValidationUeEtudiant::where('etat','non valider')->get();

    }
}
