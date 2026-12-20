<form action="{{ $action }}" method="POST" class="card border-0 shadow-sm">
    @csrf
    @if ($method !== 'POST')@method($method)@endif
    <div class="card-body p-3 p-lg-4">
        <div class="row g-3">
            <div class="col-md-8">
                <label for="titre" class="form-label fw-semibold">Nom de l’activité <span class="text-danger">*</span></label>
                <input id="titre" name="titre" type="text" maxlength="180" required class="form-control @error('titre') is-invalid @enderror" value="{{ old('titre', $activite?->titre) }}" placeholder="Ex. Journée de reboisement">
                @error('titre')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="statut" class="form-label fw-semibold">Statut <span class="text-danger">*</span></label>
                <select id="statut" name="statut" class="form-select @error('statut') is-invalid @enderror" required>
                    @foreach (['planifiee' => 'Planifiée', 'en_cours' => 'En cours', 'terminee' => 'Terminée', 'annulee' => 'Annulée'] as $valeur => $libelle)
                        <option value="{{ $valeur }}" @selected(old('statut', $activite?->statut ?? 'planifiee') === $valeur)>{{ $libelle }}</option>
                    @endforeach
                </select>
                @error('statut')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="date_activite" class="form-label fw-semibold">Date <span class="text-danger">*</span></label>
                <input id="date_activite" name="date_activite" type="date" required class="form-control @error('date_activite') is-invalid @enderror" value="{{ old('date_activite', $activite?->date_activite?->format('Y-m-d')) }}">
                @error('date_activite')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="heure" class="form-label fw-semibold">Heure <span class="text-muted fw-normal">(facultatif)</span></label>
                <input id="heure" name="heure" type="time" class="form-control @error('heure') is-invalid @enderror" value="{{ old('heure', $activite?->heure ? substr($activite->heure, 0, 5) : '') }}">
                @error('heure')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="lieu" class="form-label fw-semibold">Lieu <span class="text-muted fw-normal">(facultatif)</span></label>
                <input id="lieu" name="lieu" type="text" maxlength="180" class="form-control @error('lieu') is-invalid @enderror" value="{{ old('lieu', $activite?->lieu) }}" placeholder="Nianghène">
                @error('lieu')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label for="description" class="form-label fw-semibold">Description <span class="text-muted fw-normal">(facultatif)</span></label>
                <textarea id="description" name="description" rows="5" maxlength="5000" class="form-control @error('description') is-invalid @enderror" placeholder="Objectif, déroulement et informations utiles">{{ old('description', $activite?->description) }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
    <div class="card-footer bg-white d-flex justify-content-end gap-2">
        <a href="{{ route('activites.index') }}" class="btn btn-outline-secondary">Annuler</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle me-1"></i>{{ $submitLabel }}</button>
    </div>
</form>
