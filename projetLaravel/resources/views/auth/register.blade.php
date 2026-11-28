@extends('layouts.app', ['title' => 'Inscription'])
@section('content')
<div class="container-xl">
    <div class="auth-shell mx-auto">
        <div class="auth-card">
            <span class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="background:#edf4f8;color:var(--bibliotech-blue);width:52px;height:52px;">
                <i class="fas fa-user-plus fs-5"></i>
            </span>
            <h1 class="h2 mb-2">Créer un compte</h1>
            <p class="text-secondary mb-4">Rejoignez BiblioTech et suivez vos emprunts.</p>
            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <label class="form-label" for="name">Nom</label>
                <input id="name" class="form-control mb-3" name="name" required>
                <label class="form-label" for="email">Adresse e-mail</label>
                <input id="email" class="form-control mb-3" name="email" type="email" required>
                <label class="form-label" for="password">Mot de passe</label>
                <input id="password" class="form-control mb-3" name="password" type="password" required>
                <label class="form-label" for="password_confirmation">Confirmation du mot de passe</label>
                <input id="password_confirmation" class="form-control mb-4" name="password_confirmation" type="password" required>
                <button class="btn btn-primary w-100">Créer mon compte</button>
            </form>
            <p class="text-center text-secondary small mb-0 mt-4">
                Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a>
            </p>
        </div>
    </div>
</div>
@endsection
