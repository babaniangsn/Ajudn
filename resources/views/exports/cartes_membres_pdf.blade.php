<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Cartes de membre AJUDN</title>
    @if($algerianFontUri)
    <style>
        @font-face { font-family: Algerian; src: url("{{ $algerianFontUri }}") format("truetype"); font-style: normal; font-weight: normal; }
    </style>
    @endif
    <style>
        @page { size: A4 portrait; margin: 10mm; }
        * { box-sizing: border-box; }
        body { margin: 0; color: #111; font-family: DejaVu Sans, sans-serif; }
        .sheet { width: 190mm; page-break-inside: avoid; }
        table { width: 190mm; table-layout: fixed; border-collapse: separate; border-spacing: 0 2mm; }
        td { width: 95mm; height: 62mm; padding: 0; vertical-align: middle; }
        tr { page-break-inside: avoid; }
        .member-card { position: relative; width: 90mm; height: 60mm; margin: 0 auto; overflow: hidden;border-radius: 5px; border: 1mm solid #a67b55; background: #fbfaf3; background: linear-gradient(140deg,#f5eddf 0%,#fffdf5 18%,#fbfaf2 72%,#e8e5d7 100%); color: #191b16; }
        .inner-frame { position: absolute; z-index: 0; top: 1.3mm; right: 1.3mm; bottom: 1.3mm; left: 1.3mm; border: .6mm solid #536b32; }
        .inner-accent { position: absolute; z-index: 0; top: 2.4mm; right: 2.4mm; bottom: 2.4mm; left: 2.4mm; border: .25mm solid #cbb58a; }
        .side-tab { position: absolute; z-index: 0; top: 23mm; width: 3.5mm; height: 4mm; background: #728844; }
        .side-tab-left { left: 0; }
        .side-tab-right { right: 0; }
        .association { position: absolute; z-index: 2; top: 3mm; left: 4mm; right: 4mm; height: 8mm; color: blue; text-align: center; text-transform: uppercase; font-size: 8.4pt; font-weight: bold; line-height: 1; white-space: normal; overflow: hidden; }
        .title { position: absolute; z-index: 2; top: 12mm; left: 4mm; right: 4mm; color: #171914; text-align: center; font-size: 12pt; font-weight: bold; line-height: 1; white-space: nowrap; overflow: hidden; }
        .fields { position: absolute; z-index: 2; left: 4.5mm; top: 20mm; width: 58.5mm; overflow: hidden; }
        .field { display: block; height: 4mm; margin-top: 2mm; padding: .8mm 0 .2mm; border-bottom: .3mm dotted #61733d; line-height: 1; white-space: normal; overflow: hidden; }
        .field-label { display: inline-block; width: 17mm; vertical-align: middle; white-space: nowrap; font-size: 7.2pt; font-weight: bold; color: #25291e; }
        .field-value { display: inline-block; width: 40.5mm; max-height: 5.8mm; margin: 0; vertical-align: middle; overflow: hidden; word-wrap: break-word; white-space: normal; line-height: 1; color: #171914; font-family: Algerian, DejaVu Sans, sans-serif; font-size: 7.5pt; font-weight: bold; }
        .logo { position: absolute; z-index: 2; right: 10mm; top: 16.5mm; width: 10mm; height: 10mm; object-fit: contain; }
        .portrait-frame { position: absolute; z-index: 2; right: 5mm; top: 29mm; width: 20mm; height: 20mm; overflow: hidden; border: .6mm solid #748947; border-radius: 50%; background: #eee; text-align: center; }
        .portrait { display: block; width: 100%; height: 100%; border-radius: 50%; object-fit: cover; }
        .portrait-fallback { color: #555; font-size: 10pt; font-weight: bold; line-height: 19mm; }
        .empty { padding: 20mm; color: #555; text-align: center; font-size: 12pt; }
    </style>
</head>
<body>
@if ($membres->isEmpty())
    <div class="empty">Aucun membre à inclure dans le document.</div>
@else
    @foreach ($membres->chunk(8, false) as $lot)
        <div class="sheet" @if (! $loop->last) style="page-break-after: always;" @endif>
            <table>
                <tbody>
                @for ($ligne = 0; $ligne < 4; $ligne++)
                    <tr>
                    @for ($colonne = 0; $colonne < 2; $colonne++)
                        @php
                            $membre = $lot->get($ligne * 2 + $colonne);
                            $photoPath = $membre && $membre->photo ? storage_path('app/private/'.$membre->photo) : null;
                        @endphp
                        <td>
                        @if ($membre)
                            <div class="member-card">
                                <div class="side-tab side-tab-left"></div><div class="side-tab side-tab-right"></div>
                                <div class="inner-frame"></div><div class="inner-accent"></div>
                                <div class="portrait-frame">
                                    @if ($photoPath && is_file($photoPath))
                                        <img class="portrait" src="{{ $photoPath }}" alt="">
                                    @else
                                        <div class="portrait-fallback">{{ mb_strtoupper(mb_substr($membre->prenom, 0, 1).mb_substr($membre->nom, 0, 1)) }}</div>
                                    @endif
                                </div>
                                <div class="association">AJUDN (Association des Jeunes Unis pour <br> le Développement de Nianghène)</div>
                                <div class="title"><u>Carte de Membre</u></div>
                                <div class="fields">
                                    <div class="field"><span class="field-label">Prénom :</span><span class="field-value">{{ $membre->prenom ?: '—' }}</span></div>
                                    <div class="field"><span class="field-label">Nom :</span><span class="field-value">{{ $membre->nom ?: '—' }}</span></div>
                                    <div class="field"><span class="field-label">Tél :</span><span class="field-value">{{ $membre->telephone ?: '—' }}</span></div>
                                    <div class="field"><span class="field-label">Prof :</span><span class="field-value">{{ $membre->profession ?: '—' }}</span></div>
                                </div>
                                <img class="logo" src="{{ public_path('images/ajudn-logo.png') }}" alt="AJUDN">
                            </div>
                        @endif
                        </td>
                    @endfor
                    </tr>
                @endfor
                </tbody>
            </table>
        </div>
    @endforeach
@endif
</body>
</html>
