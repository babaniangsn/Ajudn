@extends('layouts.app')

@section('titre', 'Gestion des cotisations')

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
            <h1><i class="bi bi-cash-coin me-2 text-primary"></i>Cotisations</h1>
        </div>
        <div class="page-actions">
            <a href="{{ route('exports.cotisations.pdf') }}" target="_blank" rel="noopener" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf me-1"></i>Exporter en PDF</a>
            <a href="{{ route('cotisations.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Enregistrer un paiement</a>
        </div>
    </div>

    <section class="card mb-4" aria-label="Filtres des cotisations">
        <div class="card-body">
            <form method="GET" action="{{ route('cotisations.index') }}" class="row g-3 align-items-end">
                <div class="col-md-5 col-lg-4">
                    <select id="filtre-mois" name="mois" class="form-select">
                        <option value="">Tous les mois</option>
                        @foreach ($moisNoms as $numero => $nom)
                            <option value="{{ $numero }}" @selected(($filtres['mois'] ?? '') == $numero)>{{ $nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 col-lg-3">
                    <input id="filtre-annee" type="number" name="annee" value="{{ $filtres['annee'] ?? '' }}" class="form-control" min="2000" max="2100" placeholder="{{ now()->year }}">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-funnel me-1"></i>Filtrer</button>
                    <a href="{{ route('cotisations.index') }}" class="btn btn-outline-secondary" aria-label="Effacer les filtres" title="Effacer les filtres"><i class="bi bi-arrow-counterclockwise"></i></a>
                </div>
            </form>
        </div>
    </section>

    <section class="card mt-4 mb-4" aria-label="Membres sans cotisation">
        <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h5 mb-1"><i class="bi bi-person-x-fill me-2 text-warning"></i>Membres sans cotisation</h2>
                <div class="small text-muted">Période : {{ \Illuminate\Support\Carbon::create($anneeSelectionnee, $moisSelectionne, 1)->locale('fr')->translatedFormat('F Y') }}</div>
            </div>
            <span class="badge bg-warning text-dark fs-6">{{ $membresNonInscrits->count() }}</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Nom complet</th><th>Téléphone</th><th>Statut</th><th class="text-end">Action</th></tr>
                </thead>
                <tbody>
                    @forelse ($membresNonInscrits as $membre)
                        <tr>
                            <td class="fw-semibold">{{ $membre->nom_complet }}</td>
                            <td>{{ $membre->telephone ?: '—' }}</td>
                            <td><span class="badge bg-success">Actif</span></td>
                            <td class="text-end">
                                <a href="{{ route('cotisations.create', ['membre_id' => $membre->id, 'mois' => $moisSelectionne, 'annee' => $anneeSelectionnee]) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-cash-coin me-1"></i>Enregistrer
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center py-5 text-success"><i class="bi bi-check-circle-fill fs-2 d-block mb-2"></i>Tous les membres actifs sont à jour pour cette période.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="card" aria-label="Liste des cotisations">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
            <h2 class="h5 mb-0">Paiements enregistrés</h2>
            <span class="badge bg-light text-dark border">{{ $cotisations->total() }} paiement(s)</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr><th>Membre</th><th>Référence</th><th>Période</th><th>Montant</th><th>Date du paiement</th><th class="text-center">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($cotisations as $cotisation)
                        <tr>
                            <td class="fw-semibold">{{ $cotisation->membre?->nom_complet ?? 'Membre supprimé' }}</td>
                            <td class="text-nowrap">{{ $cotisation->reference }}</td>
                            <td class="text-nowrap">{{ $cotisation->periode_libelle }}</td>
                            <td class="fw-bold text-success text-nowrap">{{ number_format((float) $cotisation->montant, 0, ',', ' ') }} FCFA</td>
                            <td class="text-nowrap">{{ $cotisation->date_paiement?->format('d/m/Y') ?? '—' }}</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('cotisations.recu', $cotisation) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-danger" aria-label="Ouvrir le reçu {{ $cotisation->reference }}" title="Reçu PDF"><i class="bi bi-file-earmark-pdf"></i></a>
                                    <a href="{{ route('cotisations.edit', $cotisation) }}" class="btn btn-sm btn-outline-primary" aria-label="Modifier le paiement {{ $cotisation->reference }}" title="Modifier"><i class="bi bi-pencil-square"></i></a>
                                    <form method="POST" action="{{ route('cotisations.destroy', $cotisation) }}" onsubmit="return confirm('Voulez-vous supprimer ce paiement ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Supprimer le paiement {{ $cotisation->reference }}" title="Supprimer"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-5"><i class="bi bi-cash-coin fs-2 d-block mb-2"></i>Aucune cotisation ne correspond à ces filtres.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($cotisations->hasPages())
            <div class="card-footer bg-white">{{ $cotisations->links() }}</div>
        @endif
    </section>

@endsection
