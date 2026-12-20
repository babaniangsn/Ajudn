<form action="{{ $action }}" method="POST" class="card border-0 shadow-sm">
    @csrf
    @if ($method !== 'POST')@method($method)@endif
    <div class="card-body p-3 p-lg-4">
        <div class="row g-3">
            <div class="col-md-8">
                <label for="motif" class="form-label fw-semibold">Motif de la réunion <span class="text-danger">*</span></label>
                <input id="motif" name="motif" type="text" maxlength="180" required class="form-control @error('motif') is-invalid @enderror" value="{{ old('motif', $reunion?->motif) }}" placeholder="Ex. Préparation de la prochaine activité">
                @error('motif')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="lieu" class="form-label fw-semibold">Lieu <span class="text-muted fw-normal">(facultatif)</span></label>
                <input id="lieu" name="lieu" type="text" maxlength="180" class="form-control @error('lieu') is-invalid @enderror" value="{{ old('lieu', $reunion?->lieu) }}" placeholder="Lieu de la réunion">
                @error('lieu')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label for="date_reunion" class="form-label fw-semibold">Date <span class="text-danger">*</span></label>
                <input id="date_reunion" name="date_reunion" type="date" required class="form-control @error('date_reunion') is-invalid @enderror" value="{{ old('date_reunion', $reunion?->date_reunion?->format('Y-m-d')) }}">
                @error('date_reunion')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label for="heure_reunion" class="form-label fw-semibold">Heure <span class="text-danger">*</span></label>
                <input id="heure_reunion" name="heure_reunion" type="time" required class="form-control @error('heure_reunion') is-invalid @enderror" value="{{ old('heure_reunion', $reunion?->heure_reunion ? substr($reunion->heure_reunion, 0, 5) : '') }}">
                @error('heure_reunion')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label for="points_a_parler" class="form-label fw-semibold">Points à aborder <span class="text-danger">*</span></label>
                <textarea id="points_a_parler" name="points_a_parler" rows="7" maxlength="8000" required class="form-control @error('points_a_parler') is-invalid @enderror" placeholder="Un point par ligne&#10;Ex. Bilan des activités&#10;Préparation du prochain projet">{{ old('points_a_parler', $reunion?->points_a_parler) }}</textarea>
                <div class="form-text">Écrivez un point par ligne. Ces éléments apparaîtront sur l’affiche PNG.</div>
                @error('points_a_parler')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
    <div class="card-footer bg-white d-flex justify-content-end gap-2">
        <a href="{{ route('reunions.index') }}" class="btn btn-outline-secondary">Annuler</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle me-1"></i>{{ $submitLabel }}</button>
    </div>
</form>
