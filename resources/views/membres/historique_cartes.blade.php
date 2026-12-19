@extends('layouts.app')

@section('titre', 'Historique des cartes imprimées')

@section('contenu')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1"><i class="bi bi-clock-history text-primary me-2"></i>Historique des cartes</h2>
            <p class="text-muted mb-0">PDF générés, dates et membres inclus.</p>
        </div>
        <a href="{{ route('membres.cartes') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Retour aux cartes
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        @if ($impressions->isEmpty())
            <div class="card-body text-center text-muted py-5">
                <i class="bi bi-printer fs-2 d-block mb-2"></i>
                Aucun PDF de cartes n’a encore été généré.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Date et heure</th>
                            <th>Administrateur</th>
                            <th>Nombre de cartes</th>
                            <th>Membres inclus</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($impressions as $impression)
                            <tr>
                                <td class="text-nowrap">{{ $impression->created_at->format('d/m/Y à H:i') }}</td>
                                <td>{{ $impression->admin?->name ?? 'Administrateur' }}</td>
                                <td><span class="badge bg-success">{{ $impression->nombre_cartes }}</span></td>
                                <td>
                                    <details>
                                        <summary>{{ $impression->nombre_cartes }} membre(s)</summary>
                                        <ul class="mb-0 mt-2">
                                            @foreach ($impression->membres as $membre)
                                                <li>{{ trim(($membre['prenom'] ?? '').' '.($membre['nom'] ?? '')) }}</li>
                                            @endforeach
                                        </ul>
                                    </details>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-body border-top">{{ $impressions->links() }}</div>
        @endif
    </div>
@endsection
