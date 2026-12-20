@php
    $membre = $membre ?? null;
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="prenom" class="form-label">Prénom <span class="text-danger">*</span></label>
        <input id="prenom" type="text" name="prenom" value="{{ old('prenom', $membre?->prenom ?? '') }}" class="form-control @error('prenom') is-invalid @enderror" autocomplete="given-name" maxlength="100" required>
        @error('prenom') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
        <input id="nom" type="text" name="nom" value="{{ old('nom', $membre?->nom ?? '') }}" class="form-control @error('nom') is-invalid @enderror" autocomplete="family-name" maxlength="100" required>
        @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="telephone" class="form-label">Téléphone</label>
        <input id="telephone" type="tel" name="telephone" value="{{ old('telephone', $membre?->telephone ?? '') }}" class="form-control @error('telephone') is-invalid @enderror" autocomplete="tel" maxlength="30" placeholder="77 123 45 67">
        @error('telephone') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="profession" class="form-label">Profession</label>
        <input id="profession" type="text" name="profession" value="{{ old('profession', $membre?->profession ?? '') }}" class="form-control @error('profession') is-invalid @enderror" maxlength="100" placeholder="Ex. enseignant, commerçant…">
        @error('profession') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="date_adhesion" class="form-label">Date d’adhésion <span class="text-danger">*</span></label>
        <input id="date_adhesion" type="date" name="date_adhesion" value="{{ old('date_adhesion', $membre?->date_adhesion?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="form-control @error('date_adhesion') is-invalid @enderror" required>
        @error('date_adhesion') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="statut" class="form-label">Statut <span class="text-danger">*</span></label>
        <select id="statut" name="statut" class="form-select @error('statut') is-invalid @enderror" required>
            <option value="actif" @selected(old('statut', $membre?->statut ?? 'actif') === 'actif')>Actif</option>
            <option value="inactif" @selected(old('statut', $membre?->statut ?? '') === 'inactif')>Inactif</option>
        </select>
        @error('statut') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="role" class="form-label">Rôle au bureau</label>
        <select id="role" name="role" class="form-select @error('role') is-invalid @enderror">
            <option value="" @selected(old('role', $membre?->role ?? '') === '')>Aucun rôle</option>
            <option value="Président" @selected(old('role', $membre?->role ?? '') === 'Président')>Président</option>
            <option value="Vice-président" @selected(old('role', $membre?->role ?? '') === 'Vice-président')>Vice-président</option>
            <option value="Secrétaire" @selected(old('role', $membre?->role ?? '') === 'Secrétaire')>Secrétaire</option>
            <option value="Trésorier" @selected(old('role', $membre?->role ?? '') === 'Trésorier')>Trésorier</option>
            <option value="Trésorière" @selected(old('role', $membre?->role ?? '') === 'Trésorière')>Trésorière</option>
            <option value="Membre" @selected(old('role', $membre?->role ?? '') === 'Membre')>Membre</option>
        </select>
        @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="carte" class="form-label">Carte de membre <span class="text-danger">*</span></label>
        <select id="carte" name="carte" class="form-select @error('carte') is-invalid @enderror" required>
            <option value="1" @selected(old('carte', $membre?->carte ?? true) == 1)>Avec carte</option>
            <option value="0" @selected(old('carte', $membre?->carte ?? true) == 0)>Sans carte</option>
        </select>
        @error('carte') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="photo" class="form-label">Photo du membre</label>
        @if ($membre?->photo)
            <div class="mb-2">
                <img src="{{ route('membres.photo', $membre) }}" alt="Photo actuelle de {{ $membre->nom_complet }}" class="member-form-photo">
            </div>
            <div class="form-text mb-2">Laissez vide pour conserver la photo actuelle.</div>
        @endif
        <input id="photo" type="file" name="photo" accept="image/jpeg,image/png" class="form-control @error('photo') is-invalid @enderror">
        <div class="form-text">JPG ou PNG, 2 Mo maximum.</div>
        @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="d-grid d-sm-flex justify-content-sm-end gap-2 mt-4">
    <a href="{{ route('membres.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-circle me-1"></i>Annuler</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i>{{ $membre ? 'Mettre à jour le membre' : 'Enregistrer le membre' }}</button>
</div>
