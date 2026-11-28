<?php

namespace App\Http\Controllers;

use App\Models\Auteur;

class AuteurController extends Controller
{
    public function show(Auteur $auteur)
    {
        return view('auteurs.show', ['auteur' => $auteur->load('livres.auteur')]);
    }
}
