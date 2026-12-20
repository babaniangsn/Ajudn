<form action="{{ $action }}" method="POST" class="card border-0 shadow-sm">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif
    <div class="card-body p-3 p-lg-4">
        <div class="alert alert-info py-2" role="status">
            <i class="bi bi-wallet2 me-1"></i>
            Solde disponible pour cette dépense : <strong>{{ number_format($soldeDisponible, 0, ',', ' ') }} FCFA</strong>.
        </div>
        <div class="row g-3">
            <div class="col-md-8">
                <label for="libelle" class="form-label fw-semibold">Libellé <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('libelle') is-invalid @enderror" id="libelle" name="libelle" maxlength="150" required value="{{ old('libelle', $depense?->libelle) }}" placeholder="Ex. Achat de fournitures">
                @error('libelle')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="montant" class="form-label fw-semibold">Montant (FCFA) <span class="text-danger">*</span></label>
                <input type="number" class="form-control @error('montant') is-invalid @enderror" id="montant" name="montant" min="0.01" step="0.01" required value="{{ old('montant', $depense?->montant) }}">
                @error('montant')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="date_depense" class="form-label fw-semibold">Date de la dépense <span class="text-danger">*</span></label>
                <input type="date" class="form-control @error('date_depense') is-invalid @enderror" id="date_depense" name="date_depense" required value="{{ old('date_depense', $depense?->date_depense?->format('Y-m-d') ?? now()->format('Y-m-d')) }}">
                @error('date_depense')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label for="details" class="form-label fw-semibold">Détails <span class="text-muted fw-normal">(facultatif)</span></label>
                <textarea class="form-control @error('details') is-invalid @enderror" id="details" name="details" rows="4" maxlength="2000" placeholder="Précision ou référence de la dépense">{{ old('details', $depense?->details) }}</textarea>
                @error('details')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
    <div class="card-footer bg-white d-flex justify-content-end gap-2">
        <a href="{{ route('depenses.index') }}" class="btn btn-outline-secondary">Annuler</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle me-1"></i>{{ $submitLabel }}</button>
    </div>
</form>
