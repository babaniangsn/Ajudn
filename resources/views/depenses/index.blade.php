@extends('layouts.app')

@section('titre', 'Dépenses')

@section('contenu')
<div class="page-heading">
    <div>
        <h1><i class="bi bi-receipt-cutoff me-2" style="color:#176b4b"></i>Dépenses de l’association</h1>
    </div>
    <div class="page-actions">
        <a href="{{ route('depenses.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Ajouter une dépense</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-4">
        <div class="finance-summary finance-expenses h-100">
            <span class="finance-summary-label font-bold">Dépenses cumulées</span>
            <strong>{{ number_format($totalDepenses, 0, ',', ' ') }} <small>FCFA</small></strong>
            <span class="small">Total de toutes les dépenses enregistrées</span>
        </div>
    </div>
</div>

<section class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex align-items-center justify-content-between gap-2">
        <h2 class="section-title mb-0"><i class="bi bi-list-ul me-2"></i>Historique des dépenses</h2>
        <span class="badge text-bg-light">{{ $depenses->total() }} enregistrement(s)</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Libellé</th>
                    <th>Détails</th>
                    <th class="text-end">Montant</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($depenses as $depense)
                    <tr>
                        <td class="text-nowrap">{{ $depense->date_depense->format('d/m/Y') }}</td>
                        <td class="fw-semibold">{{ $depense->libelle }}</td>
                        <td class="text-muted">{{ $depense->details ?: '—' }}</td>
                        <td class="text-end text-nowrap fw-bold text-danger">{{ number_format($depense->montant, 0, ',', ' ') }} FCFA</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('depenses.recu', $depense) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-danger" aria-label="Reçu PDF de {{ $depense->libelle }}" title="Reçu PDF"><i class="bi bi-file-earmark-pdf"></i></a>
                            <a href="{{ route('depenses.edit', $depense) }}" class="btn btn-sm btn-outline-primary" aria-label="Modifier {{ $depense->libelle }}"><i class="bi bi-pencil-square"></i></a>
                            <form action="{{ route('depenses.destroy', $depense) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette dépense ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Supprimer {{ $depense->libelle }}"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-5"><i class="bi bi-inbox fs-2 d-block mb-2"></i>Aucune dépense enregistrée pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($depenses->hasPages())
        <div class="card-footer bg-white">{{ $depenses->links() }}</div>
    @endif
</section>
@endsection
