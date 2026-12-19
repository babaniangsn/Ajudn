@extends('layouts.app')

@section('titre', 'Cartes de membre')

<<<<<<< HEAD
@push('styles')
<style>
    .card-preview{position:relative;display:block;width:100%;aspect-ratio:1.5;min-height:0;padding:0;overflow:hidden;border:4px solid #a67b55;border-radius:2px;background:linear-gradient(140deg,#f5eddf 0%,#fffdf5 18%,#fbfaf2 72%,#e8e5d7 100%);color:#191b16;box-shadow:0 8px 22px rgba(55,43,28,.12)}
    .card-preview:before,.card-preview:after{content:'';position:absolute;top:43%;width:2.5%;height:10%;background:#728844;z-index:1}
    .card-preview:before{left:0}.card-preview:after{right:0}
    .card-preview-inner-frame{position:absolute;inset:5px;border:2px solid #536b32;box-shadow:inset 0 0 0 2px #cbb58a;pointer-events:none;z-index:0}
    .card-preview-association{position:absolute;z-index:1;top:4%;left:5%;right:5%;height:11%;display:flex;align-items:center;justify-content:center;padding:0 3%;overflow:hidden;color:#5d7135;text-align:center;text-transform:uppercase;font-size:clamp(7px,.65vw,8.5px);font-weight:800;line-height:1.05;letter-spacing:.35px}
    .card-preview-title{position:absolute;z-index:1;top:17%;left:5%;right:5%;margin:0;color:#171914;text-align:center;font-size:clamp(16px,1.9vw,24px);font-weight:800;line-height:1.1;white-space:nowrap;overflow:hidden}
    .card-preview-fields{position:absolute;z-index:1;left:5%;top:35%;width:65%;height:54%;display:flex;flex-direction:column;overflow:hidden}
    .card-preview-field{display:flex;align-items:center;gap:4px;flex:1;min-width:0;min-height:0;padding:3px 0;border-bottom:1px dotted #61733d;font-size:clamp(9px,.9vw,12px);line-height:1.1;white-space:nowrap;overflow:hidden}
    .card-preview-field strong{flex:0 0 auto;max-width:40%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:#25291e;font-weight:800}.card-preview-field span{flex:1 1 0;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:#171914;font-family:Algerian,serif;font-weight:700}
    .card-preview-side{position:absolute;z-index:1;right:6%;top:27.5%;width:22%;height:60%;display:flex;flex-direction:column;align-items:center;justify-content:flex-start;gap:2mm}
    .card-preview-logo{width:58%;height:28%;display:grid;place-items:center}.card-preview-logo img{width:100%;height:100%;object-fit:contain}
    .card-preview-photo{width:100%;aspect-ratio:1;border:2px solid #748947;border-radius:50%;overflow:hidden;background:#eee;display:grid;place-items:center;color:#555;font-size:20px;font-weight:800}
    .card-preview-photo img{width:100%;height:100%;object-fit:cover}
    .card-selection-toolbar{display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;padding:14px 18px;margin-bottom:18px;border:1px solid #dce5dc;border-radius:14px;background:#fff;box-shadow:0 5px 18px rgba(20,50,30,.06)}
    .card-selection-summary{display:flex;flex-direction:column;gap:2px}.card-selection-summary strong{font-size:15px;color:#23372b}.card-selection-summary span{font-size:13px;color:#66756b}
    .card-selection-options{display:flex;align-items:center;gap:18px;flex-wrap:wrap}.card-select-all,.card-select-control{display:inline-flex;align-items:center;gap:8px;margin:0;color:#34483b;font-size:13px;font-weight:650;cursor:pointer}
    .card-select-all input,.card-select-control input{width:18px;height:18px;margin:0;accent-color:#176b4b}
    .member-card-selectable{min-width:0}.member-card-selectable.is-selected .card-preview{box-shadow:0 0 0 3px rgba(23,107,75,.42),0 8px 22px rgba(20,20,20,.08)}.card-select-control{margin:0 0 8px 3px}
    @media(max-width:520px){.card-preview-association{font-size:7px;letter-spacing:0}.card-preview-title{top:17%;font-size:15px}.card-preview-fields{top:37%;height:52%}.card-preview-field{font-size:9px}.card-preview-side{top:29%;height:59%;right:5%;width:22%;gap:1mm}}
</style>
@endpush

@section('contenu')
    <div class="page-heading no-print">
        <div>
            <h1><i class="bi bi-credit-card-2-front me-2" style="color:#176b4b"></i>Cartes de membre</h1>        </div>
        <div class="page-actions">
            <a href="{{ route('membres.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Retour</a>
            <a href="{{ route('membres.cartes.historique') }}" class="btn btn-outline-secondary"><i class="bi bi-clock-history me-1"></i>Historique</a>
            <a href="#selection-cartes" class="btn btn-primary"><i class="bi bi-check2-square me-1"></i>Sélectionner les cartes</a>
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
                <button id="imprimer-cartes-selectionnees" type="submit" class="btn btn-primary">
                    <i class="bi bi-file-earmark-pdf me-1"></i>Générer le PDF
                </button>
            </div>
        </div>

        <div class="member-card-grid">
        @forelse ($membres as $membre)
            <div class="member-card-selectable">
            <label class="card-select-control" for="carte-membre-{{ $membre->id }}">
                <input class="carte-membre-a-imprimer" id="carte-membre-{{ $membre->id }}" type="checkbox" name="membres[]" value="{{ $membre->id }}" @checked(in_array($membre->id, (array) old('membres', [])))>
                <span>Sélectionner {{ $membre->prenom }} {{ $membre->nom }}</span>
            </label>
            <article class="card-preview">
                <div class="card-preview-inner-frame"></div>
                <div class="card-preview-association">AJUDN · Association des Jeunes Unis pour le Développement de Nianghène</div>
                <h2 class="card-preview-title">Carte de Membre</h2>
                <div class="card-preview-fields">
                    <div class="card-preview-field"><strong>Prénom :</strong><span>{{ $membre->prenom ?: '—' }}</span></div>
                    <div class="card-preview-field"><strong>Nom :</strong><span>{{ $membre->nom ?: '—' }}</span></div>
                    <div class="card-preview-field"><strong>Tél :</strong><span>{{ $membre->telephone ?: '—' }}</span></div>
                    <div class="card-preview-field"><strong>Prof :</strong><span>{{ $membre->profession ?: '—' }}</span></div>
                </div>
                <div class="card-preview-side">
                    <div class="card-preview-logo"><img src="{{ asset('images/ajudn-logo.png') }}" alt="Logo AJUDN"></div>
                    <div class="card-preview-photo">
                        @if ($membre->photo)
                            <img src="{{ route('membres.photo', $membre) }}" alt="Photo de {{ $membre->prenom }} {{ $membre->nom }}">
                        @else
                            {{ mb_strtoupper(mb_substr($membre->prenom, 0, 1).mb_substr($membre->nom, 0, 1)) }}
                        @endif
                    </div>
                </div>
            </article>
            </div>
        @empty
            <div class="card p-4 text-center text-muted">Aucun membre disponible pour générer une carte.</div>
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
            cartes.forEach((carte) => {
                const apercu = carte.closest('.member-card-selectable');
                if (apercu) apercu.classList.toggle('is-selected', carte.checked);
            });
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
=======
@section('contenu')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 no-print">
    <div>
        <h2 class="fw-bold mb-1">
            <i class="bi bi-credit-card-2-front-fill text-primary me-2"></i>
            Cartes des membres
        </h2>
        <p class="text-muted mb-0">
            Cartes officielles des adhérents AJUDN
        </p>
    </div>

    <div class="mt-3 mt-md-0">
        <a href="{{ route('membres.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>

        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer"></i> Imprimer
        </button>
    </div>
</div>

<div class="row g-4">

@forelse($membres->where('carte',1) as $membre)

<div class="col-lg-4 col-md-6">

<div class="member-card">

    <div class="member-card-header">

        <div>
            <small>ASSOCIATION</small>
            <h5>AJUDN</h5>
        </div>

        <div class="logo-circle">
            <i class="bi bi-people-fill"></i>
        </div>

    </div>

    <div class="member-card-body">

        <div class="text-center mb-3">

            <div class="avatar">
                <i class="bi bi-person-fill"></i>
            </div>

            <h4 class="mt-2 mb-0">
                {{ strtoupper($membre->prenom.' '.$membre->nom) }}
            </h4>

            <small class="text-light">
                Carte de membre
            </small>

        </div>

        <table class="table table-borderless table-sm text-white mb-0">
            <tr>
                <td><strong>Matricule</strong></td>
                <td>{{ $membre->matricule }}</td>
            </tr>

            <tr>
                <td><strong>Téléphone</strong></td>
                <td>{{ $membre->telephone ?: '---' }}</td>
            </tr>

            <tr>
                <td><strong>Statut</strong></td>
                <td>{{ ucfirst($membre->statut) }}</td>
            </tr>

            <tr>
                <td><strong>Adhésion</strong></td>
                <td>{{ $membre->date_adhesion?->format('d/m/Y') }}</td>
            </tr>
        </table>

    </div>

    <div class="member-card-footer">

        <span>N° {{ $membre->matricule }}</span>

        <span>
            <i class="bi bi-patch-check-fill"></i>
            VALIDE
        </span>

    </div>

</div>

</div>

@empty

<div class="col-12">
    <div class="alert alert-info text-center">
        Aucun membre avec carte.
    </div>
</div>

@endforelse

</div>

<style>

.member-card{
    border-radius:20px;
    overflow:hidden;
    background:linear-gradient(135deg,#0d6efd,#1e3a8a);
    color:white;
    box-shadow:0 12px 25px rgba(0,0,0,.25);
    transition:.3s;
}

.member-card:hover{
    transform:translateY(-6px);
}

.member-card-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px 22px;
}

.member-card-header small{
    letter-spacing:2px;
    opacity:.8;
}

.member-card-header h5{
    margin:0;
    font-weight:700;
}

.logo-circle{
    width:60px;
    height:60px;
    border-radius:50%;
    background:rgba(255,255,255,.2);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
}

.member-card-body{
    padding:20px;
}

.avatar{
    width:90px;
    height:90px;
    margin:auto;
    border-radius:50%;
    background:white;
    color:#0d6efd;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:48px;
}

.member-card-footer{
    background:rgba(0,0,0,.18);
    display:flex;
    justify-content:space-between;
    padding:15px 20px;
    font-weight:600;
}

.table td{
    color:white;
    padding:3px 0;
}

@media print{

.no-print{
    display:none!important;
}

body{
    background:white;
}

.member-card{
    box-shadow:none;
    page-break-inside:avoid;
}

}

</style>

@endsection
>>>>>>> 16715c28c5c0a41c9a3702ff2f0ffdc7a5d19a52
