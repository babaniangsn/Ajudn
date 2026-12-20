@extends('layouts.app')

@section('titre', 'Nouvelle cotisation')

@php
    $moisNoms = [
        1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
        5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
        9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre',
    ];
@endphp

@section('contenu')
    <div class="page-heading">
        <div>
            <h1><i class="bi bi-cash-coin me-2 text-primary"></i>Enregistrer un paiement</h1>
        </div>
        <a href="{{ route('cotisations.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Retour aux cotisations</a>
    </div>

    <div class="card">
        <div class="card-header"><i class="bi bi-receipt me-2 text-primary"></i>Informations du paiement</div>
        <div class="card-body">
            <form method="POST" action="{{ route('cotisations.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label for="membre_id" class="form-label">Membre <span class="text-danger">*</span></label>
                        <select id="membre_id" name="membre_id" class="form-select @error('membre_id') is-invalid @enderror" required>
                            <option value="">Sélectionner un membre</option>
                            @foreach ($membres as $membre)
                                <option value="{{ $membre->id }}" @selected(old('membre_id', $membreSelectionne) == $membre->id)>{{ $membre->nom_complet }}</option>
                            @endforeach
                        </select>
                        @error('membre_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="montant" class="form-label">Montant <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input id="montant" type="number" step="0.01" min="1" name="montant" value="{{ old('montant') }}" class="form-control @error('montant') is-invalid @enderror" inputmode="decimal" required>
                            <span class="input-group-text">FCFA</span>
                        </div>
                        @error('montant') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="mois" class="form-label">Mois de la période <span class="text-danger">*</span></label>
                        <select id="mois" name="mois" class="form-select @error('mois') is-invalid @enderror" required>
                            @foreach ($moisNoms as $numero => $nom)
                                <option value="{{ $numero }}" @selected(old('mois', $moisSelectionne) == $numero)>{{ $nom }}</option>
                            @endforeach
                        </select>
                        @error('mois') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="annee" class="form-label">Année de la période <span class="text-danger">*</span></label>
                        <input id="annee" type="number" name="annee" value="{{ old('annee', $anneeSelectionnee) }}" class="form-control @error('annee') is-invalid @enderror" min="2000" max="2100" inputmode="numeric" required>
                        @error('annee') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="date_paiement" class="form-label">Date du paiement <span class="text-danger">*</span></label>
                        <input id="date_paiement" type="date" name="date_paiement" value="{{ old('date_paiement', now()->format('Y-m-d')) }}" class="form-control @error('date_paiement') is-invalid @enderror" required>
                        @error('date_paiement') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="d-grid d-sm-flex justify-content-sm-end gap-2 mt-4">
                    <a href="{{ route('cotisations.index') }}" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i>Enregistrer le paiement</button>
                </div>
            </form>
        </div>
    </div>
@endsection
