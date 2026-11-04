@extends('layouts.app', ['title' => 'Inscription'])
@section('content')
<div class="container"><h1>Inscription</h1><form method="POST" action="{{ route('register.store') }}">@csrf
<input class="form-control mb-2" name="name" required><input class="form-control mb-2" name="email" type="email" required><input class="form-control mb-2" name="password" type="password" required><input class="form-control mb-2" name="password_confirmation" type="password" required><button class="btn btn-primary">Créer mon compte</button></form></div>
@endsection
