@extends('layouts.app')

@section('titre', 'Historique des cotisations')

@section('contenu')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1"><i class="bi bi-clock-history text-primary me-2"></i>Historique des cotisations</h2>
            <p class="text-muted mb-0">Créations, corrections et suppressions de paiements.</p>
        </div>
        <a href="{{ route('cotisations.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Retour aux cotisations
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        @if ($historiques->isEmpty())
            <div class="card-body text-center text-muted py-5">
                <i class="bi bi-journal-check fs-2 d-block mb-2"></i>
                Aucun changement de cotisation enregistré.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Action</th>
                            <th>Membre</th>
                            <th>Administrateur</th>
                            <th>Motif</th>
                            <th>Détails</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($historiques as $historique)
                            @php
                                $instantane = $historique->donnees_apres ?? $historique->donnees_avant ?? [];
                                $badge = match ($historique->action) {
                                    'création' => 'success',
                                    'modification' => 'warning',
                                    'suppression' => 'danger',
                                    default => 'secondary',
                                };
                            @endphp
                            <tr>
                                <td class="text-nowrap">{{ $historique->created_at->format('d/m/Y à H:i') }}</td>
                                <td><span class="badge bg-{{ $badge }}">{{ ucfirst($historique->action) }}</span></td>
                                <td>{{ $historique->membre?->nom_complet ?? ($instantane['membre'] ?? 'Membre supprimé') }}</td>
                                <td>{{ $historique->admin?->name ?? 'Administrateur supprimé' }}</td>
                                <td>{{ $historique->motif ?: '—' }}</td>
                                <td>
                                    <details>
                                        <summary>Afficher</summary>
                                        <div class="small mt-2">
                                            <div><strong>Référence :</strong> {{ $instantane['reference'] ?? '—' }}</div>
                                            @if ($historique->donnees_avant)
                                                <div class="mt-2"><strong>Avant :</strong>
                                                    {{ number_format((float) ($historique->donnees_avant['montant'] ?? 0), 0, ',', ' ') }} FCFA,
                                                    {{ $historique->donnees_avant['date_paiement'] ?? 'date inconnue' }}
                                                </div>
                                            @endif
                                            @if ($historique->donnees_apres)
                                                <div class="mt-1"><strong>Après :</strong>
                                                    {{ number_format((float) ($historique->donnees_apres['montant'] ?? 0), 0, ',', ' ') }} FCFA,
                                                    {{ $historique->donnees_apres['date_paiement'] ?? 'date inconnue' }}
                                                </div>
                                            @endif
                                        </div>
                                    </details>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-body border-top">{{ $historiques->links() }}</div>
        @endif
    </div>
@endsection
