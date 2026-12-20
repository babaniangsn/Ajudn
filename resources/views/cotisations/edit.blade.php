@extends('layouts.app')

@section('titre', 'Modifier une cotisation')

@section('contenu')
    <div class="page-heading">
        <div>
            <h1><i class="bi bi-pencil-square me-2 text-primary"></i>Modifier le paiement</h1>
        </div>
        <a href="{{ route('cotisations.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Retour aux cotisations</a>
    </div>

    <div class="card">
        <div class="card-header"><i class="bi bi-receipt me-2 text-primary"></i>Détails du paiement</div>
        <div class="card-body">
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label" for="membre-nom">Membre</label>
                    <input id="membre-nom" type="text" class="form-control bg-light" value="{{ $cotisation->membre?->nom_complet ?? '—' }}" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="periode">Période</label>
                    <input id="periode" type="text" class="form-control bg-light" value="{{ $cotisation->periode_libelle }}" readonly>
                </div>
            </div>

            <form method="POST" action="{{ route('cotisations.update', $cotisation) }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="montant" class="form-label">Montant (FCFA) <span class="text-danger">*</span></label>
                        <input id="montant" type="number" step="0.01" min="1" name="montant" value="{{ old('montant', $cotisation->montant) }}" class="form-control @error('montant') is-invalid @enderror" inputmode="decimal" required>
                        @error('montant') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="date_paiement" class="form-label">Date du paiement <span class="text-danger">*</span></label>
                        <input id="date_paiement" type="date" name="date_paiement" value="{{ old('date_paiement', $cotisation->date_paiement?->format('Y-m-d')) }}" class="form-control @error('date_paiement') is-invalid @enderror" required>
                        @error('date_paiement') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="d-grid d-sm-flex justify-content-sm-end gap-2 mt-4">
                    <a href="{{ route('cotisations.index') }}" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i>Enregistrer les modifications</button>
                </div>
            </form>
        </div>
    </div>
@endsection
