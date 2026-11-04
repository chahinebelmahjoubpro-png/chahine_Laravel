@extends('layouts.app', ['title' => 'Mes emprunts'])
@section('content')<div class="container"><h1>Mes emprunts</h1><ul>@foreach($emprunts as $emprunt)<li>{{ $emprunt->livre->titre }} — retour prévu le {{ $emprunt->retour_prevu_le->format('d/m/Y') }}</li>@endforeach</ul></div>@endsection
