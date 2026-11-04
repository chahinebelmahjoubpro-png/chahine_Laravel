@extends('layouts.app', ['title' => $livre->titre])
@section('content')<div class="container"><h1>{{ $livre->titre }}</h1><p>{{ $livre->auteur?->nom_complet }}</p><p>{{ $livre->resume }}</p></div>@endsection
