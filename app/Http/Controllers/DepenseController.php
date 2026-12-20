<?php

namespace App\Http\Controllers;

use App\Models\Depense;
use App\Models\Cotisation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DepenseController extends Controller
{
    public function index(): View
    {
        return view('depenses.index', [
            'depenses' => Depense::query()
                ->orderByDesc('date_depense')
                ->orderByDesc('id')
                ->paginate(15),
            'totalDepenses' => (float) Depense::sum('montant'),
        ]);
    }

    public function create(): View
    {
        return view('depenses.create', [
            'soldeDisponible' => $this->soldeDisponible(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $donnees = $this->validatedData($request);
        $this->verifierSoldeDisponible($donnees['montant'], $this->soldeDisponible());

        Depense::create($donnees);

        return redirect()->route('depenses.index')->with('success', 'La dépense a été enregistrée.');
    }

    public function edit(Depense $depense): View
    {
        return view('depenses.edit', [
            'depense' => $depense,
            'soldeDisponible' => $this->soldeDisponible($depense),
        ]);
    }

    public function update(Request $request, Depense $depense): RedirectResponse
    {
        $donnees = $this->validatedData($request);
        $this->verifierSoldeDisponible($donnees['montant'], $this->soldeDisponible($depense));

        $depense->update($donnees);

        return redirect()->route('depenses.index')->with('success', 'La dépense a été mise à jour.');
    }

    public function destroy(Depense $depense): RedirectResponse
    {
        $depense->delete();

        return redirect()->route('depenses.index')->with('success', 'La dépense a été supprimée.');
    }

    public function recu(Depense $depense): Response
    {
        $pdf = Pdf::loadView('pdf.recu_depense', compact('depense'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('recu-depense-'.$depense->id.'-'.now()->format('Y-m-d').'.pdf');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'libelle' => ['required', 'string', 'max:150'],
            'montant' => ['required', 'numeric', 'gt:0', 'max:999999999999.99'],
            'date_depense' => ['required', 'date'],
            'details' => ['nullable', 'string', 'max:2000'],
        ], [
            'libelle.required' => 'Le libellé est obligatoire.',
            'montant.required' => 'Le montant est obligatoire.',
            'montant.gt' => 'Le montant doit être supérieur à zéro.',
            'date_depense.required' => 'La date de la dépense est obligatoire.',
        ]);
    }

    private function soldeDisponible(?Depense $depenseEnCours = null): float
    {
        $depenses = Depense::query();

        if ($depenseEnCours) {
            $depenses->where('id', '!=', $depenseEnCours->getKey());
        }

        $solde = (float) Cotisation::sum('montant') - (float) $depenses->sum('montant');

        return round(max(0, $solde), 2);
    }

    private function verifierSoldeDisponible(float|string $montant, float $soldeDisponible): void
    {
        $montantDemande = round((float) $montant, 2);

        if ($montantDemande > $soldeDisponible) {
            throw ValidationException::withMessages([
                'montant' => 'Le montant dépasse le solde disponible de '.number_format($soldeDisponible, 0, ',', ' ').' FCFA.',
            ]);
        }
    }
}
