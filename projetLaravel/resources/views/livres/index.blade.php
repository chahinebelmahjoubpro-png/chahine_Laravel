@extends('layouts.app', [
    'title' => 'Catalogue',
    'breadcrumbs' => [['label' => 'Catalogue', 'url' => null]],
])

@section('content')
<div class="container-xl">
    <div class="page-heading d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
            <p class="text-uppercase small fw-bold mb-2" style="color:var(--bibliotech-sage);letter-spacing:.12em;">Collection complète</p>
            <h1 class="display-5 mb-2">Catalogue</h1>
            <p class="text-secondary mb-0">
                {{ $stats['totalLivres'] }} livres · {{ $stats['livresDisponibles'] }} disponibles ·
                {{ $stats['totalCategories'] }} catégories
            </p>
        </div>
        <a href="{{ route('livres.search') }}" class="btn btn-outline-primary">
            <i class="fas fa-search"></i> Rechercher
        </a>
    </div>

    <div class="row">
        @forelse($livres as $livre)
            <div class="col-md-6 col-lg-4 mb-4"><x-livre-card :livre="$livre" /></div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">Aucun livre pour le moment.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection
