<?php

namespace App\Http\Controllers;

use App\Models\Reunion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReunionController extends Controller
{
    public function index(): View
    {
        return view('reunions.index', [
            'reunions' => Reunion::query()
                ->orderByDesc('date_reunion')
                ->orderByDesc('heure_reunion')
                ->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('reunions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Reunion::create($this->validatedData($request));

        return redirect()->route('reunions.index')->with('success', 'La réunion a été programmée.');
    }

    public function edit(Reunion $reunion): View
    {
        return view('reunions.edit', compact('reunion'));
    }

    public function update(Request $request, Reunion $reunion): RedirectResponse
    {
        $reunion->update($this->validatedData($request));

        return redirect()->route('reunions.index')->with('success', 'La réunion a été mise à jour.');
    }

    public function destroy(Reunion $reunion): RedirectResponse
    {
        $reunion->delete();

        return redirect()->route('reunions.index')->with('success', 'La réunion a été supprimée.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'date_reunion' => ['required', 'date'],
            'heure_reunion' => ['required', 'date_format:H:i'],
            'motif' => ['required', 'string', 'max:180'],
            'points_a_parler' => ['required', 'string', 'max:8000'],
            'lieu' => ['nullable', 'string', 'max:180'],
        ], [
            'date_reunion.required' => 'La date de la réunion est obligatoire.',
            'heure_reunion.required' => 'L’heure de la réunion est obligatoire.',
            'motif.required' => 'Le motif de la réunion est obligatoire.',
            'points_a_parler.required' => 'Ajoutez les points à discuter pendant la réunion.',
        ]);
    }
}
