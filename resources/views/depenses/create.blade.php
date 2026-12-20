@extends('layouts.app')

@section('titre', 'Ajouter une dépense')

@section('contenu')
<div class="page-heading">
    <div>
        <h1><i class="bi bi-plus-circle me-2" style="color:#176b4b"></i>Ajouter une dépense</h1>
    </div>
</div>
@include('depenses._form', ['action' => route('depenses.store'), 'method' => 'POST', 'submitLabel' => 'Enregistrer', 'depense' => null])
@endsection
