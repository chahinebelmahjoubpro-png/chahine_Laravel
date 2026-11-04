@extends('layouts.app', ['title' => 'Page introuvable'])
@section('content')
<div class="container text-center"><h1>Page introuvable</h1><p>Cette page n'existe pas.</p><a href="{{ route('livres.index') }}">Retour au catalogue</a></div>
@endsection
