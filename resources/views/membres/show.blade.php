@extends('layouts.app')

@section('titre', 'Détails du membre')

@section('contenu')
    <div class="page-heading">
        <div>
            <h1><i class="bi bi-person-vcard me-2 text-primary"></i>{{ $membre->nom_complet }}</h1>
            <p>Fiche du membre et historique de ses cotisations.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('membres.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Retour</a>
            <a href="{{ route('membres.edit', $membre) }}" class="btn btn-outline-primary"><i class="bi bi-pencil me-1"></i>Modifier</a>
            <a href="{{ route('cotisations.create', ['membre_id' => $membre->id]) }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Paiement</a>
        </div>
    </div>

    <section class="card mb-4" aria-label="Profil du membre">
        <div class="card-body">
            <div class="row align-items-center g-3">
                <div class="col-auto">
                    @if ($membre->photo)
                        <img src="{{ route('membres.photo', $membre) }}" alt="Photo de {{ $membre->nom_complet }}" class="member-profile-photo">
                    @else
                        <div class="member-profile-placeholder" aria-hidden="true"><i class="bi bi-person-fill"></i></div>
                    @endif
                </div>
                <div class="col">
                    <h2 class="h4 fw-bold mb-2">{{ $membre->nom_complet }}</h2>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge {{ $membre->statut === 'actif' ? 'badge-statut-actif' : 'badge-statut-inactif' }}">{{ ucfirst($membre->statut) }}</span>
                        <span class="badge {{ $estAJour ? 'badge-ajour' : 'badge-retard' }}">{{ $estAJour ? 'Cotisation à jour' : 'Cotisation en retard' }}</span>
                        @if ($membre->role)
                            <span class="badge bg-light text-dark border">{{ $membre->role }}</span>
                        @endif
                    </div>
                </div>
                <div class="col-12 col-lg-auto text-lg-end">
                    <div class="small text-muted">Matricule</div>
                    <div class="fw-bold">{{ $membre->matricule }}</div>
                </div>
            </div>
        </div>
    </section>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-4">
            <div class="card h-100"><div class="card-body">
                <div class="text-muted small">Total versé</div>
                <div class="h3 fw-bold text-success mb-0">{{ number_format((float) $totalPaye, 0, ',', ' ') }} <span class="fs-6">FCFA</span></div>
            </div></div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="card h-100"><div class="card-body">
                <div class="text-muted small">Paiements enregistrés</div>
                <div class="h3 fw-bold mb-0">{{ $membre->cotisations->count() }}</div>
            </div></div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="card h-100"><div class="card-body">
                <div class="text-muted small">Carte de membre</div>
                <div class="h3 fw-bold mb-0">{{ $membre->carte ? 'Disponible' : 'Non attribuée' }}</div>
            </div></div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-person-lines-fill me-2 text-primary"></i>Informations personnelles</div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-4 col-lg-3">Téléphone</dt><dd class="col-sm-8 col-lg-9">{{ $membre->telephone ?: '—' }}</dd>
                <dt class="col-sm-4 col-lg-3">Profession</dt><dd class="col-sm-8 col-lg-9">{{ $membre->profession ?: '—' }}</dd>
                <dt class="col-sm-4 col-lg-3">Date d’adhésion</dt><dd class="col-sm-8 col-lg-9">{{ $membre->date_adhesion?->format('d/m/Y') ?? '—' }}</dd>
            </dl>
        </div>
    </div>

    <section class="card" aria-labelledby="historique-cotisations">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h2 id="historique-cotisations" class="h5 mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Historique des cotisations</h2>
            <span class="badge bg-light text-dark border">{{ $membre->cotisations->count() }} paiement(s)</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Référence</th><th>Période</th><th>Montant</th><th>Date</th><th class="text-center">Actions</th></tr></thead>
                <tbody>
                    @forelse ($membre->cotisations as $cotisation)
                        <tr>
                            <td class="fw-semibold">{{ $cotisation->reference }}</td>
                            <td>{{ $cotisation->periode_libelle }}</td>
                            <td class="fw-semibold text-success text-nowrap">{{ number_format((float) $cotisation->montant, 0, ',', ' ') }} FCFA</td>
                            <td class="text-nowrap">{{ $cotisation->date_paiement?->format('d/m/Y') ?? '—' }}</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group" aria-label="Actions pour le paiement {{ $cotisation->reference }}">
                                    <a href="{{ route('cotisations.recu', $cotisation) }}" target="_blank" rel="noopener" class="btn btn-outline-danger" aria-label="Ouvrir le reçu {{ $cotisation->reference }}"><i class="bi bi-file-earmark-pdf"></i></a>
                                    <a href="{{ route('cotisations.edit', $cotisation) }}" class="btn btn-outline-primary" aria-label="Modifier le paiement {{ $cotisation->reference }}"><i class="bi bi-pencil-square"></i></a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-5"><i class="bi bi-receipt fs-2 d-block mb-2"></i>Aucun paiement n’est encore enregistré pour ce membre.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
