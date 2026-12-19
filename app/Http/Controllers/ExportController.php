<?php

namespace App\Http\Controllers;

use App\Models\Cotisation;
use App\Models\HistoriqueImpressionCarte;
use App\Models\Membre;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

/**
 * Centralise les exports PDF pour les membres et les cotisations.
 */
class ExportController extends Controller
{
    public function membresPdf(): Response
    {
        $membres = Membre::orderBy('nom')->get();

        $pdf = Pdf::loadView('exports.membres_pdf', compact('membres'))->setPaper('a4', 'landscape');

        return $pdf->stream('membres-'.now()->format('Y-m-d').'.pdf');
    }

    public function cartesMembresPdf(Request $request): Response
    {
        $donnees = $request->validate([
            'membres' => ['required', 'array', 'min:1'],
            'membres.*' => ['required', 'integer', 'distinct', 'exists:membres,id'],
        ], [
            'membres.required' => 'Sélectionnez au moins une carte à imprimer.',
            'membres.min' => 'Sélectionnez au moins une carte à imprimer.',
        ]);

        $membres = Membre::query()
            ->whereKey($donnees['membres'])
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();
        $windowsDirectory = getenv('WINDIR') ?: 'C:\\Windows';
        $algerianFontPath = rtrim($windowsDirectory, "\\/") . DIRECTORY_SEPARATOR . 'Fonts' . DIRECTORY_SEPARATOR . 'ALGER.TTF';
        $algerianFontUri = is_file($algerianFontPath)
            ? 'file:///' . str_replace('\\', '/', $algerianFontPath)
            : null;

        $pdf = Pdf::loadView('exports.cartes_membres_pdf', compact('membres', 'algerianFontUri'))
            ->setPaper('a4', 'portrait');

        if ($algerianFontUri) {
            $options = $pdf->getDomPDF()->getOptions();
            $chroot = $options->getChroot();
            $chroot = is_array($chroot) ? $chroot : [$chroot];
            $options->setChroot(array_merge($chroot, [dirname($algerianFontPath)]));
        }

        $nomFichier = 'cartes-membres-'.now()->format('Y-m-d').'.pdf';
        $reponse = $pdf->download($nomFichier);

        HistoriqueImpressionCarte::create([
            'admin_id' => auth()->id(),
            'nombre_cartes' => $membres->count(),
            'membres' => $membres->map(fn (Membre $membre) => [
                'id' => $membre->id,
                'prenom' => $membre->prenom,
                'nom' => $membre->nom,
            ])->values()->all(),
        ]);

        return $reponse;
    }

    public function historiqueCartes(): View
    {
        $impressions = HistoriqueImpressionCarte::with('admin')
            ->latest()
            ->paginate(15);

        return view('membres.historique_cartes', compact('impressions'));
    }

    public function cotisationsPdf(): Response
    {
        $cotisations = Cotisation::with('membre')->orderByDesc('date_paiement')->get();

        $pdf = Pdf::loadView('exports.cotisations_pdf', compact('cotisations'))->setPaper('a4', 'landscape');

        return $pdf->stream('cotisations-'.now()->format('Y-m-d').'.pdf');
    }
}
