@extends('layouts.app', ['title' => 'Connexion'])
@section('content')
<div class="container"><h1>Connexion</h1>@if(!empty($throttle))<div class="alert alert-danger">Trop de tentatives. Réessayez plus tard.</div>@endif
<form method="POST" action="{{ route('login.store') }}">@csrf
<input class="form-control mb-2" name="email" type="email" value="{{ old('email') }}" required><input class="form-control mb-2" name="password" type="password" required><button class="btn btn-primary">Se connecter</button></form></div>
@endsection
