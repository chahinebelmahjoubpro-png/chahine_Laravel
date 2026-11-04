<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategorieController extends Controller
{
    public function index()
    {
        return view('categories.index', ['categories' => Categorie::actives()->withCount('livres')->orderBy('nom')->get()]);
    }

    public function show(string $slug)
    {
        $categorie = Categorie::actives()->where('slug', $slug)->with('livres.auteur')->firstOrFail();

        return view('categories.show', compact('categorie'));
    }

    public function gestion()
    {
        return view('gestion.categories.index', ['categories' => Categorie::withCount('livres')->orderBy('nom')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['nom' => ['required', 'unique:categories,nom'], 'couleur' => ['nullable', 'string'], 'description' => ['nullable', 'string']]);
        $data['slug'] = Str::slug($data['nom']);
        Categorie::create($data + ['active' => true]);

        return redirect()->route('gestion.categories.index')->with('success', 'Catégorie créée.');
    }

    public function update(Request $request, Categorie $categorie)
    {
        $data = $request->validate(['nom' => ['required', 'unique:categories,nom,'.$categorie->id], 'couleur' => ['nullable', 'string'], 'description' => ['nullable', 'string']]);
        $categorie->update($data + ['slug' => Str::slug($data['nom'])]);

        return redirect()->route('gestion.categories.index')->with('success', 'Catégorie modifiée.');
    }

    public function destroy(Categorie $categorie)
    {
        if ($categorie->livres()->exists()) {
            return redirect()->route('gestion.categories.index')->with('error', 'Cette catégorie contient encore des livres.');
        }
        $categorie->delete();

        return redirect()->route('gestion.categories.index')->with('success', 'Catégorie supprimée.');
    }
}
