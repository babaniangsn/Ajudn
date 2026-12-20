@extends('layouts.app')

@section('titre', 'Modifier une réunion')

@section('contenu')
<div class="page-heading"><div><h1><i class="bi bi-pencil-square me-2 text-primary"></i>Modifier la réunion</h1><p>{{ $reunion->motif }}</p></div></div>
@include('reunions._form', ['action' => route('reunions.update', $reunion), 'method' => 'PUT', 'submitLabel' => 'Enregistrer les changements', 'reunion' => $reunion])
@endsection
