@extends('layouts.app', ['title' => 'Gestion des livres'])
@section('content')
<div class="container"><h1>Gestion des livres</h1><a class="btn btn-primary mb-3" href="{{ route('gestion.livres.create') }}">Ajouter</a><table class="table"><tbody>@foreach($livres as $livre)<tr><td><a href="{{ route('gestion.livres.show', $livre) }}">{{ $livre->titre }}</a></td><td>{{ $livre->auteur?->nom_complet }}</td><td><a href="{{ route('gestion.livres.edit', $livre) }}">Modifier</a><form class="d-inline" method="POST" action="{{ route('gestion.livres.destroy', $livre) }}">@csrf @method('DELETE')<button>Supprimer</button></form></td></tr>@endforeach</tbody></table>{{ $livres->links() }}</div>
@endsection
