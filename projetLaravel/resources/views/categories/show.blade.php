@extends('layouts.app', ['title' => $categorie->nom])
@section('content')
<div class="container-xl">
    <header class="page-heading d-flex align-items-center gap-3">
        <span class="d-inline-flex align-items-center justify-content-center rounded-circle fs-3" style="background:{{ $categorie->couleur }}20;color:{{ $categorie->couleur }};width:68px;height:68px;">
            <i class="{{ $categorie->icone ?: 'fas fa-book' }}"></i>
        </span>
        <div>
            <p class="text-uppercase small fw-bold mb-1" style="color:var(--bibliotech-sage);letter-spacing:.12em;">Catégorie</p>
            <h1 class="display-5 mb-1">{{ $categorie->nom }}</h1>
            @if($categorie->description)
                <p class="text-secondary mb-0">{{ $categorie->description }}</p>
            @endif
        </div>
    </header>
    <div class="row g-4">
        @forelse($categorie->livres as $livre)
            <div class="col-md-6 col-lg-4"><x-livre-card :livre="$livre" /></div>
        @empty
            <div class="col-12"><div class="alert alert-info">Aucun livre dans cette catégorie.</div></div>
        @endforelse
    </div>
</div>
@endsection
