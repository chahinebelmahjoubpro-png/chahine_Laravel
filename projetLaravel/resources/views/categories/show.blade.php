@extends('layouts.app', ['title' => $categorie->nom])
@section('content')
<div class="container"><h1>{{ $categorie->nom }}</h1><div class="row">@forelse($categorie->livres as $livre)<div class="col-md-4 mb-3"><x-livre-card :livre="$livre" /></div>@empty<p>Aucun livre.</p>@endforelse</div></div>
@endsection
