<?php

namespace App\Http\Controllers;

use App\Models\Activite;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActiviteController extends Controller
{
    public function index(): View
    {
        return view('activites.index', [
            'activites' => Activite::query()
                ->orderByDesc('date_activite')
                ->orderByDesc('id')
                ->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('activites.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Activite::create($this->validatedData($request));

        return redirect()->route('activites.index')->with('success', 'L’activité a été enregistrée.');
    }

    public function edit(Activite $activite): View
    {
        return view('activites.edit', compact('activite'));
    }

    public function update(Request $request, Activite $activite): RedirectResponse
    {
        $activite->update($this->validatedData($request));

        return redirect()->route('activites.index')->with('success', 'L’activité a été mise à jour.');
    }

    public function destroy(Activite $activite): RedirectResponse
    {
        $activite->delete();

        return redirect()->route('activites.index')->with('success', 'L’activité a été supprimée.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'titre' => ['required', 'string', 'max:180'],
            'date_activite' => ['required', 'date'],
            'heure' => ['nullable', 'date_format:H:i'],
            'lieu' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:5000'],
            'statut' => ['required', 'in:planifiee,en_cours,terminee,annulee'],
        ], [
            'titre.required' => 'Le titre de l’activité est obligatoire.',
            'date_activite.required' => 'La date de l’activité est obligatoire.',
            'statut.required' => 'Veuillez choisir le statut de l’activité.',
        ]);
    }
}
