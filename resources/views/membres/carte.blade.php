@extends('layouts.app')

@section('titre', 'Carte')

@section('contenu')
    <div class="page-heading no-print">
        <div><h1><i class="bi bi-credit-card me-2 text-primary"></i>Suivi des cartes</h1></div>
        <div class="page-actions">
            <a href="{{ route('membres.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Retour
            </a>
            <a href="{{ route('membres.cartes') }}" class="btn btn-outline-success"><i class="bi bi-file-earmark-pdf me-1"></i>Imprimer les cartes</a>
            <button type="button" class="btn btn-primary" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Imprimer
            </button>
        </div>
    </div>

    <div class="card mb-3 no-print">
        <div class="card-body">
            <div class="form-label mb-2">Filtrer la liste</div>
            <div class="btn-group flex-wrap" role="group" aria-label="Filtrer les membres selon leur carte">
                <a href="{{ route('membres.carte', ['filtre' => 'tous']) }}" class="btn {{ $filtre === 'tous' ? 'btn-primary' : 'btn-outline-primary' }}">Tous</a>
                <a href="{{ route('membres.carte', ['filtre' => 'avec']) }}" class="btn {{ $filtre === 'avec' ? 'btn-primary' : 'btn-outline-primary' }}">Avec carte</a>
                <a href="{{ route('membres.carte', ['filtre' => 'sans']) }}" class="btn {{ $filtre === 'sans' ? 'btn-primary' : 'btn-outline-primary' }}">Sans carte</a>
            </div>
        </div>
    </div>

    <div class="d-none d-print-block mb-3 print-title">
        <h4 class="fw-bold mb-0 text-uppercase">Liste des membres et de leurs cartes</h4>
    </div>

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h2 class="h5 mb-0">Membres</h2>
            <span class="badge bg-light text-dark border">{{ $membres->count() }} résultat(s)</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Prénom &amp; Nom</th>
                        <th>Téléphone</th>
                        <th>Statut</th>
                        <th>Carte</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($membres as $membre)
                        <tr>
                            <td>{{ $membre->nom_complet }}</td>
                            <td>{{ $membre->telephone ?: '—' }}</td>
                            <td>
                                <span class="badge {{ $membre->statut === 'actif' ? 'badge-statut-actif' : 'badge-statut-inactif' }}">
                                    {{ ucfirst($membre->statut) }}
                                </span>
                            </td>
                            <td>
                                @if ($membre->carte)
                                    <span class="badge bg-success-subtle text-success-emphasis">Oui</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">Non</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Aucun membre trouvé pour ce filtre.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
