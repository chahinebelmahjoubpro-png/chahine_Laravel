<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#17324d">

    <title>{{ isset($title) ? $title . ' - ' : '' }}BiblioTech</title>

    {{-- Bootstrap 5 et Font Awesome depuis un CDN : pas de compilation front (npm) nécessaire --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark site-navbar sticky-top">
        <div class="container-xl">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-book-open me-2"></i>BiblioTech
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-label="Ouvrir le menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="fas fa-home"></i> Accueil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('livres.*') ? 'active' : '' }}" href="{{ route('livres.index') }}">
                            <i class="fas fa-book"></i> Catalogue
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                            Catégories
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                            <i class="fas fa-info-circle"></i> À propos
                        </a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>
                </ul>

                <form class="d-flex navbar-search" action="{{ route('livres.search') }}" method="GET" role="search">
                    <input class="form-control" type="search" name="q" aria-label="Rechercher"
                           placeholder="Titre ou auteur…" value="{{ request('q') }}">
                    <button class="btn" type="submit" aria-label="Lancer la recherche">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
                <div class="navbar-account">
                    @auth
                        @if(auth()->user()->isRole('bibliothecaire', 'admin'))
                            <a class="account-link" href="{{ route('gestion.livres.index') }}">
                                <i class="fas fa-table-cells-large"></i><span class="d-none d-xl-inline ms-1">Gestion</span>
                            </a>
                        @else
                            <a class="account-link" href="{{ route('emprunts.mes') }}">
                                <i class="fas fa-bookmark"></i><span class="d-none d-xl-inline ms-1">Mes emprunts</span>
                            </a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn account-button" title="Se déconnecter" aria-label="Se déconnecter">
                                <i class="fas fa-arrow-right-from-bracket"></i>
                            </button>
                        </form>
                    @else
                        <a class="btn account-button" href="{{ route('login') }}">Connexion</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @if(isset($breadcrumbs) && count($breadcrumbs) > 0)
    <nav aria-label="Fil d'Ariane" class="breadcrumbs-bar">
        <div class="container-xl">
            <ol class="breadcrumb py-3 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                @foreach($breadcrumbs as $breadcrumb)
                    @if($loop->last || empty($breadcrumb['url']))
                        <li class="breadcrumb-item active" aria-current="page">{{ $breadcrumb['label'] }}</li>
                    @else
                        <li class="breadcrumb-item"><a href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['label'] }}</a></li>
                    @endif
                @endforeach
            </ol>
        </div>
    </nav>
    @endif

    <main class="py-4">
        {{-- Messages « flash » : déposés en session par un contrôleur, affichés une seule fois --}}
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
            @endif
        </div>

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container-xl py-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <span><i class="fas fa-book-open me-2"></i>BiblioTech — médiathèque</span>
            <small>Laravel {{ app()->version() }} · PHP {{ PHP_VERSION }}</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
