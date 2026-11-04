<?php

namespace App\Http\Controllers;

use App\Http\Requests\LivreRequest;
use App\Models\Auteur;
use App\Models\Categorie;
use App\Models\Livre;

class GestionLivreController extends Controller
{
    public function index()
    {
        return view('gestion.livres.index', ['livres' => Livre::with(['auteur', 'categorie'])->when(request('categorie'), fn ($q, $categorie) => $q->where('categorie_id', $categorie))->orderBy('titre')->paginate(15)->withQueryString()]);
    }

    public function create()
    {
        return view('gestion.livres.create', ['auteurs' => Auteur::orderBy('nom')->get(), 'categories' => Categorie::actives()->orderBy('nom')->get()]);
    }

    public function store(LivreRequest $request)
    {
        Livre::create($request->validated());

        return redirect()->route('gestion.livres.index')->with('success', 'Livre ajouté.');
    }

    public function show(Livre $livre)
    {
        return view('gestion.livres.show', compact('livre'));
    }

    public function edit(Livre $livre)
    {
        return view('gestion.livres.edit', ['livre' => $livre, 'auteurs' => Auteur::orderBy('nom')->get(), 'categories' => Categorie::actives()->orderBy('nom')->get()]);
    }

    public function update(LivreRequest $request, Livre $livre)
    {
        $livre->update($request->validated());

        return redirect()->route('gestion.livres.index')->with('success', 'Livre modifié.');
    }

    public function destroy(Livre $livre)
    {
        $livre->delete();

        return redirect()->route('gestion.livres.index')->with('success', 'Livre supprimé.');
    }
}
