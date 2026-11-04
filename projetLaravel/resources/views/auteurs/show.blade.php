@extends('layouts.app', ['title' => $auteur->nom_complet])
@section('content')
<div class="container"><h1>{{ $auteur->nom_complet }}</h1><div class="row">@foreach($auteur->livres as $livre)<div class="col-md-4"><x-livre-card :livre="$livre" /></div>@endforeach</div></div>
@endsection
