<?php

namespace App\Http\Controllers;

use App\Models\Membre;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * CRUD complet de gestion des membres de l'association.
 */
class MembreController extends Controller
{
    public function index(Request $request): View
    {
        $membres = Membre::query()
            ->recherche($request->query('q'))
            ->when($request->filled('statut'), fn ($q) => $q->where('statut', $request->query('statut')))
            ->orderBy('nom')
            ->orderBy('prenom')
            ->paginate(10)
            ->withQueryString();

        return view('membres.index', [
            'membres' => $membres,
            'q' => $request->query('q'),
            'statut' => $request->query('statut'),
        ]);
    }

    public function create(): View
    {
        return view('membres.create', [
            'matricule' => Membre::genererMatricule(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $donnees = $this->validerDonnees($request);
        unset($donnees['photo']);
        if ($request->hasFile('photo')) {
            $donnees['photo'] = $request->file('photo')->store('membres', 'local');
        }
        $donnees['matricule'] = Membre::genererMatricule();

        Membre::create($donnees);

        return redirect()->route('membres.index')
            ->with('success', 'Le membre a été ajouté avec succès.');
    }

    public function show(Membre $membre): View
    {
        $membre->load(['cotisations' => fn ($q) => $q->orderByDesc('date_paiement')]);

        return view('membres.show', [
            'membre' => $membre,
            'estAJour' => $membre->estAJour(),
            'totalPaye' => $membre->cotisations->sum('montant'),
        ]);
    }

    public function carte(Request $request): View
    {
        $filtre = $request->query('filtre', 'tous');

        $membres = Membre::query()
            ->when($filtre === 'avec', fn ($q) => $q->where('carte', true))
            ->when($filtre === 'sans', fn ($q) => $q->where('carte', false))
            ->orderBy('nom')
<<<<<<< HEAD
=======
            ->orderBy('prenom')
>>>>>>> 16715c28c5c0a41c9a3702ff2f0ffdc7a5d19a52
            ->get();

        return view('membres.carte', [
            'membres' => $membres,
            'filtre' => $filtre,
        ]);
    }

<<<<<<< HEAD
    public function cartes(): View
    {
        $membres = Membre::query()->orderBy('nom')->orderBy('prenom')->get();

        return view('membres.cartes', compact('membres'));
    }

    public function photo(Membre $membre): BinaryFileResponse
    {
        abort_unless($membre->photo && Storage::disk('local')->exists($membre->photo), 404);

        return response()->file(Storage::disk('local')->path($membre->photo));
=======
    public function bureau(): View
    {
        $membres = Membre::query()
            ->whereNotNull('role')
            ->where('role', '!=', '')
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        return view('membres.bureau', [
            'membres' => $membres,
        ]);
>>>>>>> 16715c28c5c0a41c9a3702ff2f0ffdc7a5d19a52
    }

    public function edit(Membre $membre): View
    {
        return view('membres.edit', compact('membre'));
    }

    public function update(Request $request, Membre $membre): RedirectResponse
    {
        $donnees = $this->validerDonnees($request, $membre->id);
        unset($donnees['photo']);

        if ($request->hasFile('photo')) {
            $anciennePhoto = $membre->photo;
            $donnees['photo'] = $request->file('photo')->store('membres', 'local');
            $membre->update($donnees);

            if ($anciennePhoto) {
                Storage::disk('local')->delete($anciennePhoto);
            }
        } else {
            $membre->update($donnees);
        }

        return redirect()->route('membres.index')
            ->with('success', 'Les informations du membre ont été mises à jour.');
    }

    public function destroy(Membre $membre): RedirectResponse
    {
        if ($membre->photo) {
            Storage::disk('local')->delete($membre->photo);
        }

        $membre->delete();

        return redirect()->route('membres.index')
            ->with('success', 'Le membre a été supprimé.');
    }

    private function validerDonnees(Request $request, ?int $membreId = null): array
    {
        return $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'telephone' => ['nullable', 'string', 'max:30'],
            'profession' => ['nullable', 'string', 'max:100'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'date_adhesion' => ['required', 'date'],
            'statut' => ['required', 'in:actif,inactif'],
<<<<<<< HEAD
=======
            'role' => ['nullable', 'string', 'max:100'],
>>>>>>> 16715c28c5c0a41c9a3702ff2f0ffdc7a5d19a52
            'carte' => ['required', 'boolean'],
        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'prenom.required' => 'Le prénom est obligatoire.',
            'date_adhesion.required' => "La date d'adhésion est obligatoire.",
            'statut.required' => 'Le statut est obligatoire.',
<<<<<<< HEAD
=======
            'role.max' => 'Le rôle est trop long.',
>>>>>>> 16715c28c5c0a41c9a3702ff2f0ffdc7a5d19a52
            'carte.required' => 'Le statut de la carte est obligatoire.',
            'carte.boolean' => 'Le statut de la carte est invalide.',
        ]);
    }
}
