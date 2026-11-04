@extends('layouts.app', ['title' => 'Modifier un livre'])
@section('content')<div class="container"><h1>Modifier un livre</h1><form method="POST" action="{{ route('gestion.livres.update', $livre) }}">@method('PUT')@include('gestion.livres.form')</form></div>@endsection
