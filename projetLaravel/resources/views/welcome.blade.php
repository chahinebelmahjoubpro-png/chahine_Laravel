@extends('layouts.app', ['title' => 'Accueil'])

@section('content')
<style>
    .home-hero {
        background:
            linear-gradient(90deg, rgba(23, 50, 77, .98) 0%, rgba(23, 50, 77, .88) 52%, rgba(47, 102, 144, .62) 100%),
            linear-gradient(135deg, #c8d7df 0%, #557b91 100%);
        border-radius: 1.35rem;
        min-height: 390px;
        overflow: hidden;
        position: relative;
    }
    .home-hero::after {
        background: radial-gradient(circle, rgba(255,255,255,.16) 1px, transparent 1.5px);
        background-size: 18px 18px;
        content: "";
        inset: 0 0 0 55%;
        mask-image: linear-gradient(to left, #000, transparent);
        position: absolute;
    }
    .home-hero-content { position: relative; z-index: 1; }
    .home-hero h1 {
        font-family: Georgia, "Times New Roman", serif;
        font-size: clamp(2.5rem, 6vw, 4.6rem);
        letter-spacing: -.04em;
        line-height: 1;
        max-width: 700px;
    }
    .home-stat {
        border: 0;
        border-radius: 1rem;
        padding: 1.2rem;
    }
    .home-stat strong {
        display: block;
        font-family: Georgia, "Times New Roman", serif;
        font-size: 2rem;
    }
</style>
<div class="container-xl">
    <section class="home-hero d-flex align-items-center mb-5 p-4 p-md-5 text-white">
        <div class="home-hero-content col-lg-8">
            <p class="text-uppercase fw-semibold small mb-3" style="letter-spacing:.16em;color:#c5d7e5;">Votre médiathèque de proximité</p>
            <h1 class="mb-4">Chaque histoire trouve sa place.</h1>
            <p class="lead mb-4 text-white-75" style="max-width:560px;">
                Explorez le catalogue, découvrez nos auteurs et profitez de vos lectures où vous êtes.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('livres.index') }}" class="btn btn-light btn-lg px-4">
                    Explorer le catalogue <i class="fas fa-arrow-right ms-2"></i>
                </a>
                <a href="{{ route('categories.index') }}" class="btn btn-outline-light btn-lg">
                    Parcourir les catégories
                </a>
            </div>
        </div>
    </section>

    <div class="row mb-5 g-3 text-center">
        <div class="col-md-4 mb-3">
            <div class="card home-stat h-100"><div class="card-body">
                <i class="fas fa-book fa-lg mb-3" style="color:var(--bibliotech-blue);"></i>
                <strong>{{ $stats['totalLivres'] }}</strong>
                <p class="card-text text-secondary mb-0">Livres au catalogue</p>
            </div></div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card home-stat h-100"><div class="card-body">
                <i class="fas fa-check-circle fa-lg mb-3 text-success"></i>
                <strong>{{ $stats['livresDisponibles'] }}</strong>
                <p class="card-text text-secondary mb-0">Disponibles</p>
            </div></div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card home-stat h-100"><div class="card-body">
                <i class="fas fa-tags fa-lg mb-3" style="color:var(--bibliotech-sage);"></i>
                <strong>{{ $stats['totalCategories'] }}</strong>
                <p class="card-text text-secondary mb-0">Catégories</p>
            </div></div>
        </div>
    </div>

    <div class="d-flex align-items-end justify-content-between mb-4">
        <div>
            <p class="text-uppercase small fw-bold mb-1" style="color:var(--bibliotech-sage);letter-spacing:.12em;">À découvrir</p>
            <h2 class="h1 mb-0" style="font-family:Georgia,'Times New Roman',serif;">Nos nouveautés</h2>
        </div>
        <a class="btn btn-outline-secondary" href="{{ route('livres.index') }}">Tout voir</a>
    </div>
    <div class="row g-4">
        @forelse($livresEnVedette as $livre)
            <div class="col-md-4 mb-4"><x-livre-card :livre="$livre" /></div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    Le catalogue est vide. Lancez <code>php artisan migrate:fresh --seed</code> pour le remplir.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
