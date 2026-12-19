@extends('layouts.app')

@section('titre', 'Historique des cartes imprimées')

@section('contenu')
    <div class="page-heading">
        <div>
            <h1><i class="bi bi-clock-history me-2" style="color:#176b4b"></i>Historique des cartes imprimées</h1>
            <p>Consultez les PDF générés, leur date et les membres concernés.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('membres.cartes') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Retour aux cartes
            </a>
        </div>
    </div>

    <div class="card">
        @if ($impressions->isEmpty())
            <div class="card-body text-center text-muted py-5">
                <i class="bi bi-printer fs-2 d-block mb-2"></i>
                Aucun PDF de cartes n’a encore été généré.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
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
            <div class="card-body border-top">
                {{ $impressions->links() }}
            </div>
        @endif
    </div>
@endsection
