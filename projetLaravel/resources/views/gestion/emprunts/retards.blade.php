@extends('layouts.app', ['title' => 'Emprunts en retard'])
@section('content')
<div class="container"><h1>Emprunts en retard</h1><ul>@foreach($emprunts as $emprunt)<li>{{ $emprunt->livre->titre }} — {{ $emprunt->user->name }}</li>@endforeach</ul></div>
@endsection
