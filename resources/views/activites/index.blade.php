@extends('layouts.app')

@section('titre', 'Activités AJUDN')

@section('contenu')
<div class="page-heading">
    <div>
        <h1><i class="bi bi-stars me-2" style="color:#176b4b"></i>Activités AJUDN</h1>
    </div>
    <div class="page-actions">
        <a href="{{ route('activites.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Ajouter une activité</a>
    </div>
</div>

<section class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center gap-2">
        <h2 class="section-title mb-0"><i class="bi bi-calendar-event me-2"></i>Activités enregistrées</h2>
        <span class="badge text-bg-light">{{ $activites->total() }} activité(s)</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Activité</th><th>Date / heure</th><th>Lieu</th><th>Statut</th><th>Description</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @forelse ($activites as $activite)
                    @php
                        $statuts = ['planifiee' => 'Planifiée', 'en_cours' => 'En cours', 'terminee' => 'Terminée', 'annulee' => 'Annulée'];
                        $couleursStatut = ['planifiee' => 'primary', 'en_cours' => 'warning', 'terminee' => 'success', 'annulee' => 'secondary'];
                    @endphp
                    <tr>
                        <td class="fw-semibold">{{ $activite->titre }}</td>
                        <td class="text-nowrap">{{ $activite->date_activite->format('d/m/Y') }}<br><span class="small text-muted">{{ $activite->heure ? substr($activite->heure, 0, 5) : 'Heure à préciser' }}</span></td>
                        <td>{{ $activite->lieu ?: '—' }}</td>
                        <td><span class="badge text-bg-{{ $couleursStatut[$activite->statut] ?? 'secondary' }}">{{ $statuts[$activite->statut] ?? $activite->statut }}</span></td>
                        <td class="text-muted">{{ $activite->description ? \Illuminate\Support\Str::limit($activite->description, 90) : '—' }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('activites.edit', $activite) }}" class="btn btn-sm btn-outline-primary" aria-label="Modifier {{ $activite->titre }}" title="Modifier"><i class="bi bi-pencil-square"></i></a>
                            <form action="{{ route('activites.destroy', $activite) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette activité ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Supprimer {{ $activite->titre }}" title="Supprimer"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-5"><i class="bi bi-stars fs-2 d-block mb-2"></i>Aucune activité enregistrée. Ajoutez une initiative pour commencer.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($activites->hasPages())<div class="card-footer bg-white">{{ $activites->links() }}</div>@endif
</section>
@endsection
