@extends('layouts.app')

@section('titre', 'Modifier une dépense')

@section('contenu')
<div class="page-heading">
    <div>
        <h1><i class="bi bi-pencil-square me-2" style="color:#176b4b"></i>Modifier une dépense</h1>
    </div>
</div>
@include('depenses._form', ['action' => route('depenses.update', $depense), 'method' => 'PUT', 'submitLabel' => 'Enregistrer les changements', 'depense' => $depense])
@endsection
