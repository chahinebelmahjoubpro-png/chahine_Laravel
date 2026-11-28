@extends('layouts.app', ['title' => 'Connexion'])
@section('content')
<div class="container-xl">
    <div class="auth-shell mx-auto">
        <div class="auth-card">
            <span class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="background:#edf4f8;color:var(--bibliotech-blue);width:52px;height:52px;">
                <i class="fas fa-user fs-5"></i>
            </span>
            <h1 class="h2 mb-2">Connexion</h1>
            <p class="text-secondary mb-4">Accédez à votre espace personnel BiblioTech.</p>
            @if(!empty($throttle))<div class="alert alert-danger">Trop de tentatives. Réessayez plus tard.</div>@endif
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <label class="form-label" for="email">Adresse e-mail</label>
                <input id="email" class="form-control mb-3" name="email" type="email" value="{{ old('email') }}" required>
                <label class="form-label" for="password">Mot de passe</label>
                <input id="password" class="form-control mb-4" name="password" type="password" required>
                <button class="btn btn-primary w-100">Se connecter</button>
            </form>
            <p class="text-center text-secondary small mb-0 mt-4">
                Pas encore de compte ? <a href="{{ route('register') }}">Créer un compte</a>
            </p>
        </div>
    </div>
</div>
@endsection
