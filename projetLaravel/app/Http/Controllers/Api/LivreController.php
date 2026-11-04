<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LivreRequest;
use App\Http\Resources\LivreResource;
use App\Models\Livre;
use Illuminate\Http\Request;

class LivreController extends Controller
{
    public function index(Request $request)
    {
        $livres = Livre::with(['auteur', 'categorie'])
            ->when($request->filled('categorie'), fn ($q) => $q->parCategorieSlug($request->string('categorie')->toString()))
            ->when($request->has('disponible'), fn ($q) => $q->where('disponible', $request->boolean('disponible')))
            ->paginate(15);

        return LivreResource::collection($livres);
    }

    public function show(Livre $livre)
    {
        return new LivreResource($livre->load(['auteur', 'categorie']));
    }

    public function store(LivreRequest $request)
    {
        return (new LivreResource(Livre::create($request->validated())->load(['auteur', 'categorie'])))->response()->setStatusCode(201);
    }
}
