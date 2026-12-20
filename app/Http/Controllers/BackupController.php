<?php

namespace App\Http\Controllers;

use App\Services\DatabaseBackupService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class BackupController extends Controller
{
    public function __construct(private readonly DatabaseBackupService $backups)
    {
    }

    public function index(): View
    {
        $sauvegardes = collect(Storage::disk('backups')->files())
            ->filter(fn (string $file) => preg_match('/^backup-\d{4}-\d{2}-\d{2}_\d{6}\.sql$/', basename($file)) === 1)
            ->sortDesc()
            ->values();

        return view('backup.index', compact('sauvegardes'));
    }

    public function creer(): RedirectResponse
    {
        try {
            $filename = $this->backups->create();
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('backup.index')
                ->with('error', 'Échec de la sauvegarde. Vérifiez la connexion à la base de données.');
        }

        return redirect()->route('backup.index')
            ->with('success', "Sauvegarde {$filename} créée.");
    }

    public function restaurer(string $fichier): RedirectResponse
    {
        $fichier = $this->nomValide($fichier);

        try {
            $sauvegardeAvantRestauration = $this->backups->restore($fichier);
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('backup.index')
                ->with('error', 'La restauration a échoué. Consultez le journal de l’application et vérifiez les sauvegardes disponibles avant de réessayer.');
        }

        return redirect()->route('backup.index')
            ->with('success', "Restauration terminée. La base précédente a été sauvegardée sous {$sauvegardeAvantRestauration}.");
    }

    public function telecharger(string $fichier): BinaryFileResponse
    {
        $fichier = $this->nomValide($fichier);
        $disk = Storage::disk('backups');
        abort_unless($disk->exists($fichier), 404);

        return response()->download($disk->path($fichier));
    }

    public function supprimer(string $fichier): RedirectResponse
    {
        $fichier = $this->nomValide($fichier);
        $disk = Storage::disk('backups');
        abort_unless($disk->exists($fichier), 404);
        $disk->delete($fichier);

        return redirect()->route('backup.index')->with('success', 'Sauvegarde supprimée.');
    }

    private function nomValide(string $fichier): string
    {
        abort_unless(
            basename($fichier) === $fichier
                && preg_match('/^backup-\d{4}-\d{2}-\d{2}_\d{6}\.sql$/', $fichier) === 1,
            404
        );

        return $fichier;
    }
}
