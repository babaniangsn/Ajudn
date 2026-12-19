@extends('layouts.app')

@section('titre', 'Nouveau membre')

@section('contenu')

    <div class="page-heading"><div><h1>Ajouter un membre</h1><p>Renseignez les informations de l’adhérent.</p></div><a href="{{ route('membres.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Retour à la liste</a></div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('membres.store') }}" enctype="multipart/form-data">
                @csrf
                @include('membres._form', ['matricule' => $matricule])
            </form>
        </div>
    </div>

@endsection
