@extends('layouts.app', ['title' => 'Catégories'])
@section('content')
<div class="container"><h1>Catégories</h1><div class="row">@foreach($categories as $categorie)<div class="col-md-4 mb-3"><a class="card p-3 text-decoration-none" href="{{ route('categories.show', $categorie->slug) }}"><h2 class="h5">{{ $categorie->nom }}</h2><span>{{ $categorie->livres_count }} livre(s)</span></a></div>@endforeach</div></div>
@endsection
