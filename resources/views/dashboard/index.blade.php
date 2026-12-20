@extends('layouts.app')

@section('titre', 'Tableau de bord')

@section('contenu')

<div class="page-heading">
    <div>
        <h1><i class="bi bi-grid-1x2-fill me-2" style="color:#176b4b"></i>Tableau de bord</h1>
    </div>

</div>

{{-- Filtre mensuel et situation financière cumulée --}}
<section class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3 p-lg-4">
        <form method="GET" action="{{ route('dashboard') }}" class="row g-3 align-items-end mb-4">
            <div class="col-sm-5 col-lg-3">
                <!-- <label for="mois" class="form-label fw-semibold">Mois des cotisations</label> -->
                <select class="form-select" id="mois" name="mois">
                    @foreach ([1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril', 5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août', 9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre'] as $numeroMois => $nomMois)
                        <option value="{{ $numeroMois }}" @selected($moisSelectionne === $numeroMois)>{{ $nomMois }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-4 col-lg-2">
                <!-- <label for="annee" class="form-label fw-semibold">Année</label> -->
                <input class="form-control" type="number" id="annee" name="annee" min="2000" max="{{ now()->year + 1 }}" value="{{ $anneeSelectionnee }}">
            </div>
            <div class="col-sm-3 col-lg-auto">
                <button class="btn btn-outline-primary w-100" type="submit"><i class="bi bi-funnel me-1"></i>Filtrer</button>
            </div>
            <div class="col-lg text-lg-end text-muted small pb-2">
                Période sélectionnée : <strong>{{ \Illuminate\Support\Carbon::create($anneeSelectionnee, $moisSelectionne, 1)->locale('fr')->translatedFormat('F Y') }}</strong>
            </div>
        </form>

        <div class="row g-3">
            <div class="col-sm-6 col-xl-3">
                <div class="finance-summary finance-monthly h-100">
                    <span class="text-black"><b>Cotisations du mois</b></span>
                    <strong>{{ number_format($cotisationsMois, 0, ',', ' ') }} <small>FCFA</small></strong>
                    <span class="small">{{ \Illuminate\Support\Carbon::create($anneeSelectionnee, $moisSelectionne, 1)->locale('fr')->translatedFormat('F Y') }}</span>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="finance-summary h-100">
                    <span class="text-black"><b>Total des cotisations</b></span>
                    <strong>{{ number_format($totalCotisations, 0, ',', ' ') }} <small>FCFA</small></strong>
                    <span class="small">Somme de tous les paiements enregistrés</span>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="finance-summary finance-expenses h-100">
                    <span class="text-black"><b>Dépenses cumulées</b></span>
                    <strong>{{ number_format($totalDepenses, 0, ',', ' ') }} <small>FCFA</small></strong>
                    <a href="{{ route('depenses.index') }}">Consulter les dépenses <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="finance-summary finance-balance h-100">
                    <span class="text-black"><b>Solde de l’association</b></span>
                    <strong>{{ number_format($soldeAssociation, 0, ',', ' ') }} <small>FCFA</small></strong>
                    <span class="small">Cotisations cumulées moins dépenses</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Statistiques des membres --}}
<div class="row g-4 mb-4">

    <div class="col-md-6 col-xl-4">
        <div class="stat-card bg-grad-blue">
            <i class="bi bi-people-fill stat-icon"></i>

            <div class="stat-label">
                Total des membres
            </div>

            <div class="stat-valeur">
                {{ number_format($totalMembres) }}
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="stat-card bg-grad-green">
            <i class="bi bi-check-circle-fill stat-icon"></i>

            <div class="stat-label">
                Membres à jour
            </div>

            <div class="stat-valeur">
                {{ number_format($membresAJour) }}
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="stat-card bg-grad-orange">
            <i class="bi bi-exclamation-triangle-fill stat-icon"></i>

            <div class="stat-label">
                En retard
            </div>

            <div class="stat-valeur">
                {{ number_format($membresEnRetard) }}
            </div>
        </div>
    </div>

</div>

{{-- Derniers paiements --}}
<div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-white d-flex justify-content-between align-items-center">

        <h5 class="mb-0 font-bold">
            <i class="bi bi-clock-history me-2"></i>
            Derniers paiements
        </h5>

        <a href="{{ route('cotisations.index') }}"
            class="btn btn-sm btn-primary">

            <i class="bi bi-list-ul me-1"></i>
            Voir tout

        </a>

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">

                <tr>
                    <th>Membre</th>
                    <th>Période</th>
                    <th>Montant</th>
                    <th>Date</th>
                </tr>

            </thead>

            <tbody>

                @forelse($dernieresCotisations as $cotisation)

                <tr>

                    <td>
                        {{ $cotisation->membre?->nom_complet ?? '-' }}
                    </td>

                    <td>
                        {{ $cotisation->periode_libelle }}
                    </td>

                    <td class="fw-semibold text-success">
                        {{ number_format($cotisation->montant,0,',',' ') }} FCFA
                    </td>

                    <td>
                        {{ optional($cotisation->date_paiement)->format('d/m/Y') }}
                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="4" class="text-center text-muted py-5">

                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>

                        Aucun paiement enregistré.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
