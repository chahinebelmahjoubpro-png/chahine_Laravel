@extends('layouts.app', ['title' => 'Ajouter un livre'])
@section('content')<div class="container"><h1>Ajouter un livre</h1><form method="POST" action="{{ route('gestion.livres.store') }}">@include('gestion.livres.form')</form></div>@endsection
