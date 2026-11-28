@extends('layouts.app', ['title' => 'Catégories'])
@section('content')
<style>
    .category-grid-card {
        min-height: 170px;
        overflow: hidden;
        padding: 1.5rem;
        position: relative;
    }
    .category-grid-card::after {
        background: var(--category-color, #2f6690);
        border-radius: 50%;
        content: "";
        height: 130px;
        opacity: .09;
        position: absolute;
        right: -55px;
        top: -55px;
        width: 130px;
    }
    .category-grid-card h2 {
        font-family: Georgia, "Times New Roman", serif;
        color: var(--bibliotech-ink);
    }
</style>
<div class="container-xl">
    <header class="page-heading">
        <p class="text-uppercase small fw-bold mb-2" style="color:var(--bibliotech-sage);letter-spacing:.12em;">Explorez</p>
        <h1 class="display-5 mb-2">Toutes les catégories</h1>
        <p class="text-secondary mb-0">Choisissez un univers et découvrez ses ouvrages.</p>
    </header>
    <div class="row g-4">
        @foreach($categories as $categorie)
            <div class="col-md-6 col-lg-4">
                <a class="card category-grid-card text-decoration-none h-100" href="{{ route('categories.show', $categorie->slug) }}" style="--category-color: {{ $categorie->couleur }};">
                    <div class="d-flex flex-column h-100">
                        <span class="mb-3 fs-3" style="color:{{ $categorie->couleur }};">
                            <i class="{{ $categorie->icone ?: 'fas fa-book' }}"></i>
                        </span>
                        <h2 class="h4 mb-2">{{ $categorie->nom }}</h2>
                        <p class="text-secondary mb-3">{{ $categorie->livres_count }} livre(s)</p>
                        <span class="mt-auto small fw-bold" style="color:{{ $categorie->couleur }};">
                            Parcourir <i class="fas fa-arrow-right ms-1"></i>
                        </span>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</div>
@endsection
