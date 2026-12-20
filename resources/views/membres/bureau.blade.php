@extends('layouts.app')

@section('titre', 'Bureau de l\'association')

@section('contenu')

<div class="page-heading">
    <div>
        <h1><i class="bi bi-person-badge-fill me-2 text-primary"></i>Bureau de l’association</h1>
    </div>
    <div class="page-actions">
        <a href="{{ route('membres.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Retour
        </a>

        <a href="{{ route('exports.bureau.pdf') }}" target="_blank" rel="noopener" class="btn btn-outline-danger">
            <i class="bi bi-file-earmark-pdf me-1"></i>
            Imprimer PDF
        </a>
    </div>
</div>

<section class="card" aria-label="Membres du bureau">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h2 class="h5 mb-0">Responsables</h2>
        <span class="badge bg-light text-dark border">{{ $membres->count() }} membre(s)</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nom</th>
                        <th>Rôle</th>
                        <th>Téléphone</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($membres as $membre)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $membre->nom_complet }}</div>
                            </td>
                            <td>
                                <span class="badge bg-primary rounded-pill">{{ $membre->role }}</span>
                            </td>
                            <td>{{ $membre->telephone ?: '—' }}</td>
                            <td>
                                @if($membre->statut == 'actif')
                                    <span class="badge bg-success">Actif</span>
                                @else
                                    <span class="badge bg-danger">Inactif</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">
                                Aucun membre n'a encore un rôle de bureau.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

@endsection
