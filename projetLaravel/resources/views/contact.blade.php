@extends('layouts.app', ['title' => 'Contact'])

@section('content')
<style>
    .contact-page {
        --contact-ink: #172554;
        --contact-muted: #64748b;
        --contact-blue: #2563eb;
        --contact-soft: #eff6ff;
    }

    .contact-hero {
        background:
            radial-gradient(circle at 88% 18%, rgba(147, 197, 253, .38), transparent 28%),
            linear-gradient(120deg, #172554 0%, #1d4ed8 58%, #2563eb 100%);
        border-radius: 1.5rem;
        overflow: hidden;
        position: relative;
    }

    .contact-hero::after {
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 50%;
        content: "";
        height: 20rem;
        position: absolute;
        right: -5rem;
        top: -8rem;
        width: 20rem;
    }

    .contact-kicker {
        color: #bfdbfe;
        font-size: .78rem;
        font-weight: 700;
        letter-spacing: .14em;
        text-transform: uppercase;
    }

    .contact-hero h1 {
        font-size: clamp(2.2rem, 5vw, 4rem);
        letter-spacing: -.04em;
    }

    .contact-hero-art {
        align-items: center;
        background: rgba(255, 255, 255, .12);
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 1.25rem;
        display: flex;
        height: 13rem;
        justify-content: center;
        position: relative;
        transform: rotate(4deg);
        width: 13rem;
        z-index: 1;
    }

    .contact-hero-art i {
        color: #dbeafe;
        font-size: 5rem;
        transform: rotate(-4deg);
    }

    .contact-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        height: 100%;
        padding: 1.5rem;
        transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
    }

    .contact-card:hover {
        border-color: #bfdbfe;
        box-shadow: 0 1rem 2rem rgba(30, 64, 175, .1);
        transform: translateY(-4px);
    }

    .contact-icon {
        align-items: center;
        background: var(--contact-soft);
        border-radius: .75rem;
        color: var(--contact-blue);
        display: inline-flex;
        height: 2.75rem;
        justify-content: center;
        margin-bottom: 1rem;
        width: 2.75rem;
    }

    .contact-card h2,
    .contact-section-title {
        color: var(--contact-ink);
    }

    .contact-card p,
    .contact-card address,
    .contact-faq p {
        color: var(--contact-muted);
    }

    .contact-hours {
        border-collapse: separate;
        border-spacing: 0 .45rem;
        margin-bottom: 0;
        width: 100%;
    }

    .contact-hours td {
        background: #f8fafc;
        padding: .75rem 1rem;
    }

    .contact-hours td:first-child {
        border-radius: .5rem 0 0 .5rem;
        color: #334155;
        font-weight: 600;
    }

    .contact-hours td:last-child {
        border-radius: 0 .5rem .5rem 0;
        color: var(--contact-muted);
        text-align: right;
    }

    .contact-hours .is-open td {
        background: #ecfdf5;
        color: #047857;
    }

    .contact-faq {
        border-bottom: 1px solid #e2e8f0;
        padding: 1rem 0;
    }

    .contact-faq:last-child {
        border-bottom: 0;
    }

    .contact-faq h3 {
        color: #334155;
        font-size: 1rem;
        font-weight: 700;
    }
</style>

<div class="contact-page">
    <div class="container">
        <section class="contact-hero mb-5 p-4 p-lg-5 text-white">
            <div class="row align-items-center g-4 position-relative" style="z-index: 1;">
                <div class="col-lg-8">
                    <p class="contact-kicker mb-3">BiblioTech · À votre écoute</p>
                    <h1 class="display-4 fw-bold mb-3">Parlons livres,<br>parlons projets.</h1>
                    <p class="lead mb-4 text-white-50">
                        Une question sur le catalogue, un emprunt ou la vie de la médiathèque ?
                        Notre équipe vous répond avec plaisir.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="mailto:contact@bibliotech.test" class="btn btn-light btn-lg">
                            <i class="fas fa-envelope me-2"></i>Nous écrire
                        </a>
                        <a href="{{ route('livres.index') }}" class="btn btn-outline-light btn-lg">
                            Explorer le catalogue <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 d-none d-lg-flex justify-content-center">
                    <div class="contact-hero-art" aria-hidden="true">
                        <i class="fas fa-comments"></i>
                    </div>
                </div>
            </div>
        </section>

        <section class="mb-5" aria-labelledby="contact-options-title">
            <div class="mb-4">
                <p class="contact-kicker text-primary mb-2">Besoin d'aide ?</p>
                <h2 id="contact-options-title" class="contact-section-title h2 fw-bold mb-2">Un moyen simple de nous joindre</h2>
                <p class="text-secondary mb-0">Choisissez le canal qui vous convient le mieux.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <article class="contact-card">
                        <span class="contact-icon"><i class="fas fa-envelope"></i></span>
                        <h2 class="h5 fw-bold">Par e-mail</h2>
                        <p class="mb-3">Pour toute question générale ou demande de renseignement.</p>
                        <a class="fw-semibold text-decoration-none" href="mailto:contact@bibliotech.test">
                            contact@bibliotech.test <i class="fas fa-arrow-up-right-from-square ms-1 small"></i>
                        </a>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="contact-card">
                        <span class="contact-icon"><i class="fas fa-phone"></i></span>
                        <h2 class="h5 fw-bold">Par téléphone</h2>
                        <p class="mb-3">Un échange direct avec l'équipe de la médiathèque.</p>
                        <a class="fw-semibold text-decoration-none" href="tel:+33145801234">
                            01 45 80 12 34 <i class="fas fa-phone ms-1 small"></i>
                        </a>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="contact-card">
                        <span class="contact-icon"><i class="fas fa-location-dot"></i></span>
                        <h2 class="h5 fw-bold">Sur place</h2>
                        <p class="mb-3">Venez nous rencontrer et profiter de nos espaces de lecture.</p>
                        <address class="mb-0 fw-semibold">12 rue des Savoirs<br>75000 Paris</address>
                    </article>
                </div>
            </div>
        </section>

        <section class="row g-4 mb-5" aria-labelledby="practical-info-title">
            <div class="col-lg-7">
                <div class="contact-card">
                    <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                        <div>
                            <p class="contact-kicker text-primary mb-2">Venez nous voir</p>
                            <h2 id="practical-info-title" class="contact-section-title h3 fw-bold mb-1">Horaires d'ouverture</h2>
                            <p class="mb-0">La médiathèque est ouverte du mardi au samedi.</p>
                        </div>
                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">
                            <i class="fas fa-circle small me-1"></i> Ouvert aujourd'hui
                        </span>
                    </div>
                    <table class="contact-hours">
                        <tbody>
                            <tr><td>Mardi — vendredi</td><td>9 h — 18 h</td></tr>
                            <tr class="is-open"><td>Samedi</td><td>9 h — 18 h</td></tr>
                            <tr><td>Dimanche — lundi</td><td>Fermé</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="contact-card bg-primary text-white border-0">
                    <span class="contact-icon bg-white text-primary"><i class="fas fa-circle-question"></i></span>
                    <h2 class="h4 fw-bold">Une question sur un emprunt ?</h2>
                    <p class="text-white-50">Connectez-vous pour suivre vos emprunts et retrouver toutes les informations de votre compte.</p>
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-light mt-2">Accéder à mon compte</a>
                    @else
                        <a href="{{ route('emprunts.mes') }}" class="btn btn-light mt-2">Voir mes emprunts</a>
                    @endguest
                </div>
            </div>
        </section>

        <section class="row justify-content-center mb-3" aria-labelledby="faq-title">
            <div class="col-lg-8">
                <div class="text-center mb-3">
                    <p class="contact-kicker text-primary mb-2">Questions fréquentes</p>
                    <h2 id="faq-title" class="contact-section-title h3 fw-bold">Avant de nous écrire</h2>
                </div>
                <div class="contact-card contact-faq-list">
                    <div class="contact-faq">
                        <h3 class="mb-2"><i class="fas fa-book-open text-primary me-2"></i>Comment rechercher un livre ?</h3>
                        <p class="mb-0">Utilisez la recherche en haut de page ou parcourez directement notre catalogue.</p>
                    </div>
                    <div class="contact-faq">
                        <h3 class="mb-2"><i class="fas fa-rotate-left text-primary me-2"></i>Comment prolonger un emprunt ?</h3>
                        <p class="mb-0">Contactez-nous avant la date de retour afin que nous vérifiions la disponibilité du livre.</p>
                    </div>
                    <div class="contact-faq">
                        <h3 class="mb-2"><i class="fas fa-user-plus text-primary me-2"></i>Faut-il un compte pour emprunter ?</h3>
                        <p class="mb-0">Oui, la connexion permet de suivre vos emprunts et de sécuriser votre espace personnel.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
