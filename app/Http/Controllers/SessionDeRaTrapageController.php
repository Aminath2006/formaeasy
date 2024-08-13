<?php

namespace App\Http\Controllers;

use App\Models\ValidationUeEtudiant;
use Illuminate\Http\Request;

class SessionDeRaTrapageController extends Controller
{
    public function index()
    {
        $etudiant = ValidationUeEtudiant::where('etat','non valider')->get();

    }
}
