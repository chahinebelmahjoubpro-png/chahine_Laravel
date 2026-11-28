@extends('layouts.app', [
    'title' => 'Recherche',
    'breadcrumbs' => [
        ['label' => 'Catalogue', 'url' => route('livres.index')],
        ['label' => 'Recherche', 'url' => null],
    ],
])

@section('content')
<div class="container-xl">
    <header class="page-heading">
        <h1 class="display-5 mb-2">Rechercher un livre</h1>
        <p class="text-secondary mb-0">Recherchez par titre ou par nom d'auteur.</p>
    </header>
    <div class="search-panel mb-4 p-3 p-md-4">
            <form action="{{ route('livres.search') }}" method="GET" class="mt-3">
                <div class="input-group">
                    <input type="text" name="q" class="form-control form-control-lg" aria-label="Titre ou auteur"
                           placeholder="Titre ou auteur…" value="{{ $query }}">
                    <button class="btn btn-primary" type="submit">Rechercher</button>
                </div>
            </form>
    </div>

    @if ($query !== '')
        <h2 class="h4 mb-3">
            Résultats pour « {{ $query }} »
            <span class="badge bg-secondary">{{ $total }}</span>
        </h2>
    @endif

    <div class="row">
        @forelse ($livres as $livre)
            <div class="col-md-6 col-lg-4 mb-4"><x-livre-card :livre="$livre" /></div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning">Aucun livre ne correspond à « {{ $query }} ».</div>
            </div>
        @endforelse
    </div>
</div>
@endsection
