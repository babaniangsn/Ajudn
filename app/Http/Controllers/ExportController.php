<?php

namespace App\Http\Controllers;

use App\Models\Cotisation;
use App\Models\HistoriqueImpressionCarte;
use App\Models\Membre;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

/**
 * Centralise les exports PDF pour les membres et les cotisations.
 */
class ExportController extends Controller
{
    public function membresPdf(): Response
    {
        $membres = Membre::orderBy('nom')->orderBy('prenom')->get();

        $pdf = Pdf::loadView('exports.membres_pdf', compact('membres'))->setPaper('a4', 'landscape');

        return $pdf->stream('membres-'.now()->format('Y-m-d').'.pdf');
    }

    public function bureauPdf(): Response
    {
        $membres = Membre::query()
            ->whereNotNull('role')
            ->where('role', '!=', '')
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        $pdf = Pdf::loadView('exports.bureau_pdf', compact('membres'))->setPaper('a4', 'landscape');

        return $pdf->stream('bureau-'.now()->format('Y-m-d').'.pdf');
    }

    public function cotisationsPdf(): Response
    {
        $cotisations = Cotisation::with('membre')->orderByDesc('date_paiement')->get();

        $pdf = Pdf::loadView('exports.cotisations_pdf', compact('cotisations'))->setPaper('a4', 'landscape');

        return $pdf->stream('cotisations-'.now()->format('Y-m-d').'.pdf');
    }

    public function cartesMembresPdf(Request $request): Response
    {
        $donnees = $request->validate([
            'membres' => ['required', 'array', 'min:1'],
            'membres.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('membres', 'id')->where('carte', true),
            ],
        ], [
            'membres.required' => 'Sélectionnez au moins une carte à imprimer.',
            'membres.min' => 'Sélectionnez au moins une carte à imprimer.',
        ]);

        $membres = Membre::query()
            ->where('carte', true)
            ->whereKey($donnees['membres'])
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        $windowsDirectory = getenv('WINDIR') ?: 'C:\\Windows';
        $algerianFontPath = rtrim($windowsDirectory, "\\/").DIRECTORY_SEPARATOR.'Fonts'.DIRECTORY_SEPARATOR.'ALGER.TTF';
        $algerianFontUri = is_file($algerianFontPath)
            ? 'file:///'.str_replace('\\', '/', $algerianFontPath)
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
}
