@extends('layouts.app')

@section('titre', 'Modifier le membre')

@section('contenu')
    <div class="page-heading">
        <div>
            <h1><i class="bi bi-pencil-square me-2 text-primary"></i>Modifier le membre</h1>
            <p>{{ $membre->nom_complet }} · Mettez à jour ses coordonnées et son adhésion.</p>
        </div>
        <a href="{{ route('membres.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Retour à la liste</a>
    </div>

    <div class="card">
        <div class="card-header"><i class="bi bi-person-lines-fill me-2 text-primary"></i>Informations du membre</div>
        <div class="card-body">
            <form method="POST" action="{{ route('membres.update', $membre) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('membres._form', ['membre' => $membre])
            </form>
        </div>
    </div>
@endsection
