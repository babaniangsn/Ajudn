@extends('layouts.app')

@section('titre', 'Nouveau membre')

@section('contenu')
    <div class="page-heading">
        <div>
            <h1><i class="bi bi-person-plus me-2 text-primary"></i>Ajouter un membre</h1>
        </div>
        <a href="{{ route('membres.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Retour à la liste</a>
    </div>

    <div class="card">
        <div class="card-header"><i class="bi bi-person-lines-fill me-2 text-primary"></i>Informations du membre</div>
        <div class="card-body">
            <form method="POST" action="{{ route('membres.store') }}" enctype="multipart/form-data">
                @csrf
                @include('membres._form', ['matricule' => $matricule])
            </form>
        </div>
    </div>
@endsection
