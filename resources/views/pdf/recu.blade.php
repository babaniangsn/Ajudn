<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu de cotisation {{ $cotisation->reference }}</title>
    <style>
        @page { size: A4 portrait; margin: 15mm; }
        body { font-family: DejaVu Sans, sans-serif; color: #18352a; font-size: 12px; }
        .header { text-align: center; border-bottom: 3px solid #176b4b; padding-bottom: 12px; margin-bottom: 24px; }
        .header h1 { margin: 0; color: #176b4b; font-size: 24px; }
        .header p { margin: 4px 0; color: #53665a; }
        .title { margin: 24px 0; padding: 12px; color: #104d38; background: #e8f3e9; text-align: center; font-size: 17px; font-weight: bold; }
        .reference { margin-bottom: 18px; color: #53665a; text-align: right; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 11px 8px; border-bottom: 1px solid #dfe8df; vertical-align: top; }
        td:first-child { width: 34%; color: #53665a; font-weight: bold; }
        .amount { margin-top: 24px; padding: 18px; border: 1px solid #cfe2d1; border-radius: 6px; color: #145b3e; background: #f1f8f1; text-align: center; }
        .amount span { display: block; margin-bottom: 6px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
        .amount strong { font-size: 24px; }
        .signature { margin-top: 64px; text-align: right; }
        .signature span { display: inline-block; width: 210px; padding-top: 8px; border-top: 1px solid #87948a; text-align: center; }
        .footer { position: fixed; right: 0; bottom: -5mm; left: 0; padding-top: 8px; border-top: 1px solid #dfe8df; color: #748078; font-size: 9px; text-align: center; }
    </style>
</head>
<body>
    <header class="header">
        <h1>AJUDN</h1>
        <p>Association des Jeunes Unis pour le Développement de Nianghène</p>
        <p>Gestion des cotisations de l’association</p>
    </header>

    <div class="title">REÇU DE COTISATION</div>
    <div class="reference">Référence : {{ $cotisation->reference }}</div>

    <table>
        <tr><td>Membre</td><td>{{ $cotisation->membre?->nom_complet ?? 'Membre supprimé' }}</td></tr>
        <tr><td>Téléphone</td><td>{{ $cotisation->membre?->telephone ?: 'Non renseigné' }}</td></tr>
        <tr><td>Période</td><td>{{ $cotisation->periode_libelle }}</td></tr>
        <tr><td>Date du paiement</td><td>{{ $cotisation->date_paiement?->format('d/m/Y') ?? '—' }}</td></tr>
    </table>

    <div class="amount">
        <span>Montant reçu</span>
        <strong>{{ number_format((float) $cotisation->montant, 0, ',', ' ') }} FCFA</strong>
    </div>

    <div class="signature"><span>Signature du trésorier</span></div>
    <div class="footer">AJUDN · Reçu généré le {{ now()->format('d/m/Y à H:i') }}</div>
</body>
</html>
