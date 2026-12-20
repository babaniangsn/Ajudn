@extends('layouts.app')

@section('titre', 'Sauvegardes')

@section('contenu')
    <div class="page-heading">
        <div>
            <h1><i class="bi bi-database-fill-down me-2 text-primary"></i>Sauvegardes</h1>
            <p>Créez et téléchargez une copie de la base de données.</p>
        </div>
        <form method="POST" action="{{ route('backup.creer') }}" class="page-actions">
            @csrf
            <button type="submit" class="btn btn-primary"><i class="bi bi-cloud-arrow-down me-1"></i>Créer une sauvegarde</button>
        </form>
    </div>

    <div class="alert alert-info" role="note">
        <i class="bi bi-info-circle me-1"></i>
        La création d’une sauvegarde nécessite <code>mysqldump</code>, fourni avec la plupart des installations MySQL, XAMPP, WAMP et Laragon.
    </div>

    <section class="card" aria-label="Sauvegardes disponibles">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
            <h2 class="h5 mb-0">Fichiers de sauvegarde</h2>
            <span class="badge bg-light text-dark border">{{ count($sauvegardes) }} fichier(s)</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Fichier</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                    @forelse ($sauvegardes as $fichier)
                        <tr>
                            <td class="fw-semibold text-break"><i class="bi bi-file-earmark-zip me-2 text-primary"></i>{{ basename($fichier) }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('backup.telecharger', basename($fichier)) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-download me-1"></i>Télécharger</a>
                                <form action="{{ route('backup.supprimer', basename($fichier)) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette sauvegarde ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Supprimer {{ basename($fichier) }}" title="Supprimer"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center py-5">
                                <i class="bi bi-database fs-2 text-primary d-block mb-2" aria-hidden="true"></i>
                                <strong>Aucune sauvegarde disponible</strong>
                                <div class="text-muted mt-1">Créez une première copie pour pouvoir la télécharger ici.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
