@extends('layouts.app')

@section('titre', 'Ajouter une activité')

@section('contenu')
<div class="page-heading"><div><h1><i class="bi bi-stars me-2 text-primary"></i>Ajouter une activité</h1></div></div>
@include('activites._form', ['action' => route('activites.store'), 'method' => 'POST', 'submitLabel' => 'Enregistrer l’activité', 'activite' => null])
@endsection
