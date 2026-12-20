@extends('layouts.app')

@section('titre', 'Modifier une activité')

@section('contenu')
<div class="page-heading"><div><h1><i class="bi bi-pencil-square me-2 text-primary"></i>Modifier l’activité</h1><p>{{ $activite->titre }}</p></div></div>
@include('activites._form', ['action' => route('activites.update', $activite), 'method' => 'PUT', 'submitLabel' => 'Enregistrer les changements', 'activite' => $activite])
@endsection
