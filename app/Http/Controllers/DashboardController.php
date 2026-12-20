<?php

namespace App\Http\Controllers;

use App\Models\Cotisation;
use App\Models\Depense;
use App\Models\Membre;
use Illuminate\View\View;

/**
 * Affiche le tableau de bord avec les statistiques clés de l'association.
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        $mois = max(1, min(12, (int) request()->query('mois', now()->month)));
        $annee = max(2000, min(now()->year + 1, (int) request()->query('annee', now()->year)));

        $totalMembres = Membre::count();

        $membresAJour = Membre::actifs()
            ->whereHas('cotisations', function ($q) use ($mois, $annee) {
                $q->where('mois', $mois)->where('annee', $annee);
            })->count();

        $membresActifs = Membre::actifs()->count();
        $membresEnRetard = max($membresActifs - $membresAJour, 0);

        $totalCotisations = (float) Cotisation::sum('montant');
        $cotisationsMois = (float) Cotisation::query()
            ->where('mois', $mois)
            ->where('annee', $annee)
            ->sum('montant');
        $totalDepenses = (float) Depense::sum('montant');

        $dernieresCotisations = Cotisation::with('membre')
            ->latest('date_paiement')
            ->take(8)
            ->get();

        return view('dashboard.index', [
            'totalMembres' => $totalMembres,
            'membresAJour' => $membresAJour,
            'membresEnRetard' => $membresEnRetard,
            'totalCotisations' => $totalCotisations,
            'cotisationsMois' => $cotisationsMois,
            'totalDepenses' => $totalDepenses,
            'soldeAssociation' => $totalCotisations - $totalDepenses,
            'moisSelectionne' => $mois,
            'anneeSelectionnee' => $annee,
            'dernieresCotisations' => $dernieresCotisations,
        ]);
    }
}
