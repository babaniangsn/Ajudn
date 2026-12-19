@extends('layouts.app')

@section('titre', 'Cartes de membre')

@push('styles')
<style>
    .card-selection-toolbar{display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;padding:14px 18px;margin-bottom:18px;border:1px solid #dce5dc;border-radius:14px;background:#fff}
    .card-selection-summary{display:flex;flex-direction:column;gap:2px}.card-selection-summary strong{font-size:15px;color:#23372b}.card-selection-summary span{font-size:13px;color:#66756b}
    .card-selection-options{display:flex;align-items:center;gap:18px;flex-wrap:wrap}.card-select-all,.card-select-control{display:inline-flex;align-items:center;gap:8px;margin:0;color:#34483b;font-size:13px;font-weight:650;cursor:pointer}
    .card-select-all input,.card-select-control input{width:18px;height:18px;margin:0;accent-color:#176b4b}
    .member-card-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,360px),1fr));gap:20px}
    .member-card-selectable{min-width:0}.card-select-control{margin:0 0 8px 3px}
    .member-card-selectable.is-selected .member-card-preview{box-shadow:0 0 0 3px rgba(23,107,75,.4),0 8px 22px rgba(55,43,28,.12)}
    .member-card-preview{position:relative;width:100%;aspect-ratio:1.5;overflow:hidden;border:4px solid #a67b55;border-radius:3px;background:linear-gradient(140deg,#f5eddf 0%,#fffdf5 18%,#fbfaf2 72%,#e8e5d7 100%);color:#191b16;box-shadow:0 8px 22px rgba(55,43,28,.1)}
    .member-card-frame{position:absolute;inset:5px;border:2px solid #536b32;box-shadow:inset 0 0 0 2px #cbb58a;pointer-events:none}
    .member-card-association{position:absolute;z-index:1;top:4%;left:5%;right:5%;height:12%;display:flex;align-items:center;justify-content:center;padding:0 3%;overflow:hidden;color:#5d7135;text-align:center;text-transform:uppercase;font-size:clamp(7px,.7vw,10px);font-weight:800;line-height:1.05;letter-spacing:.3px}
    .member-card-title{position:absolute;z-index:1;top:17%;left:5%;right:5%;margin:0;color:#171914;text-align:center;font-size:clamp(16px,1.8vw,24px);font-weight:800;line-height:1.1;white-space:nowrap;overflow:hidden}
    .member-card-fields{position:absolute;z-index:1;left:5%;top:34%;width:66%;height:56%;display:flex;flex-direction:column;overflow:hidden}
    .member-card-field{display:flex;align-items:center;gap:4px;flex:1;min-width:0;min-height:0;padding:3px 0;border-bottom:1px dotted #61733d;font-size:clamp(9px,.9vw,13px);line-height:1.1;white-space:nowrap;overflow:hidden}
    .member-card-field strong{flex:0 0 34%;max-width:34%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:#25291e;font-weight:800}
    .member-card-field span{flex:1 1 0;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:#171914;font-family:Algerian,Georgia,serif;font-weight:700}
    .member-card-side{position:absolute;z-index:1;right:6%;top:29%;width:22%;height:60%;display:flex;flex-direction:column;align-items:center;gap:3%;overflow:hidden}
    .member-card-logo{width:58%;height:31%;display:grid;place-items:center;overflow:hidden}.member-card-logo img{width:100%;height:100%;object-fit:contain}
    .member-card-photo{width:100%;aspect-ratio:1;border:2px solid #748947;border-radius:50%;overflow:hidden;background:#eee;display:grid;place-items:center;color:#555;font-size:20px;font-weight:800}
    .member-card-photo img{width:100%;height:100%;object-fit:cover}
    @media(max-width:520px){.member-card-association{font-size:7px;letter-spacing:0}.member-card-title{font-size:15px}.member-card-fields{top:37%;height:52%}.member-card-field{font-size:9px}.member-card-side{top:30%;height:58%;right:5%;width:22%;gap:1%}}
</style>
@endpush

@section('contenu')
    <div class="page-heading no-print">
        <div>
            <h1><i class="bi bi-credit-card-2-front me-2 text-primary"></i>Cartes des membres</h1>
            <p class="text-muted mb-0">Sélectionnez les cartes à réunir dans le PDF d’impression.</p>
        </div>
        <div class="page-actions d-flex gap-2">
            <a href="{{ route('membres.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Retour</a>
            <a href="{{ route('membres.cartes.historique') }}" class="btn btn-outline-secondary"><i class="bi bi-clock-history me-1"></i>Historique</a>
        </div>
    </div>

    <form id="selection-cartes" method="POST" action="{{ route('membres.cartes.pdf') }}">
        @csrf
        <div class="card-selection-toolbar">
            <div class="card-selection-summary">
                <strong>Choisissez les cartes à imprimer</strong>
                <span id="nombre-cartes-selectionnees">0 carte sélectionnée</span>
            </div>
            <div class="card-selection-options">
                <label class="card-select-all" for="tout-selectionner-cartes">
                    <input id="tout-selectionner-cartes" type="checkbox">
                    <span>Tout sélectionner ({{ $membres->count() }})</span>
                </label>
                <button id="imprimer-cartes-selectionnees" type="submit" class="btn btn-primary" disabled>
                    <i class="bi bi-file-earmark-pdf me-1"></i>Générer le PDF
                </button>
            </div>
        </div>

        <div class="member-card-grid">
            @forelse ($membres as $membre)
                <div class="member-card-selectable">
                    <label class="card-select-control" for="carte-membre-{{ $membre->id }}">
                        <input class="carte-membre-a-imprimer" id="carte-membre-{{ $membre->id }}"
                            type="checkbox" name="membres[]" value="{{ $membre->id }}"
                            @checked(in_array($membre->id, (array) old('membres', [])))>
                        <span>Sélectionner {{ $membre->prenom }} {{ $membre->nom }}</span>
                    </label>
                    <article class="member-card-preview">
                        <div class="member-card-frame"></div>
                        <div class="member-card-association">AJUDN · Association des Jeunes Unis pour le Développement de Nianghène</div>
                        <h2 class="member-card-title">Carte de Membre</h2>
                        <div class="member-card-fields">
                            <div class="member-card-field"><strong>Prénom :</strong><span>{{ $membre->prenom ?: '—' }}</span></div>
                            <div class="member-card-field"><strong>Nom :</strong><span>{{ $membre->nom ?: '—' }}</span></div>
                            <div class="member-card-field"><strong>Tél :</strong><span>{{ $membre->telephone ?: '—' }}</span></div>
                            <div class="member-card-field"><strong>Prof :</strong><span>{{ $membre->profession ?: '—' }}</span></div>
                        </div>
                        <div class="member-card-side">
                            <div class="member-card-logo"><img src="{{ asset('img/logo.png') }}" alt="Logo AJUDN"></div>
                            <div class="member-card-photo">
                                @if ($membre->photo)
                                    <img src="{{ route('membres.photo', $membre) }}" alt="Photo de {{ $membre->nom_complet }}">
                                @else
                                    {{ mb_strtoupper(mb_substr($membre->prenom, 0, 1).mb_substr($membre->nom, 0, 1)) }}
                                @endif
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="alert alert-info text-center">Aucun membre avec carte à imprimer.</div>
            @endforelse
        </div>
    </form>
@endsection

@push('scripts')
<script>
    (() => {
        const form = document.getElementById('selection-cartes');
        if (!form) return;

        const cartes = [...form.querySelectorAll('.carte-membre-a-imprimer')];
        const toutSelectionner = document.getElementById('tout-selectionner-cartes');
        const compteur = document.getElementById('nombre-cartes-selectionnees');
        const bouton = document.getElementById('imprimer-cartes-selectionnees');

        const actualiserSelection = () => {
            const nombre = cartes.filter((carte) => carte.checked).length;
            compteur.textContent = nombre + ' carte' + (nombre > 1 ? 's' : '') + ' sélectionnée' + (nombre > 1 ? 's' : '');
            toutSelectionner.checked = cartes.length > 0 && nombre === cartes.length;
            toutSelectionner.indeterminate = nombre > 0 && nombre < cartes.length;
            bouton.disabled = nombre === 0;
            cartes.forEach((carte) => carte.closest('.member-card-selectable')?.classList.toggle('is-selected', carte.checked));
        };

        toutSelectionner.addEventListener('change', () => {
            cartes.forEach((carte) => { carte.checked = toutSelectionner.checked; });
            actualiserSelection();
        });
        cartes.forEach((carte) => carte.addEventListener('change', actualiserSelection));
        actualiserSelection();
    })();
</script>
@endpush
