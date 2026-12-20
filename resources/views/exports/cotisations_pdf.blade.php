<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique des cotisations — AJUDN</title>
    <style>
        @page { size: A4 landscape; margin: 12mm; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #18352a; }
        .header { text-align: center; border-bottom: 2px solid #176b4b; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { margin: 0; color: #176b4b; font-size: 22px; }
        .header h2 { margin: 4px 0; color: #18352a; font-size: 13px; }
        .header p { margin: 3px 0; color: #64746c; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        th, td { border: 1px solid #d8e2d8; padding: 7px 8px; }
        th { background: #e8f3e9; color: #104d38; text-align: left; font-size: 9px; text-transform: uppercase; }
        tbody tr:nth-child(even) { background: #f7faf6; }
        .center { text-align: center; }
        .right { text-align: right; }
        tfoot td { background: #e8f3e9; color: #104d38; font-weight: bold; }
        .footer { margin-top: 16px; padding-top: 7px; border-top: 1px solid #d8e2d8; color: #64746c; text-align: right; font-size: 9px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>AJUDN</h1>
        <h2>Association des Jeunes Unis pour le Développement de Nianghène</h2>
        <p>Historique des cotisations</p>
        <p>Généré le {{ now()->format('d/m/Y à H:i') }} · {{ $cotisations->count() }} paiement(s)</p>
    </div>

    <table>
        <thead>
            <tr><th class="center" width="6%">N°</th><th width="18%">Référence</th><th width="28%">Membre</th><th width="18%">Période</th><th width="15%">Date</th><th class="right" width="15%">Montant</th></tr>
        </thead>
        <tbody>
            @forelse ($cotisations as $cotisation)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $cotisation->reference }}</td>
                    <td>{{ $cotisation->membre?->nom_complet ?? 'Membre supprimé' }}</td>
                    <td>{{ $cotisation->periode_libelle }}</td>
                    <td>{{ $cotisation->date_paiement?->format('d/m/Y') ?? '—' }}</td>
                    <td class="right">{{ number_format((float) $cotisation->montant, 0, ',', ' ') }} FCFA</td>
                </tr>
            @empty
                <tr><td colspan="6" class="center">Aucun paiement enregistré.</td></tr>
            @endforelse
        </tbody>
        @if ($cotisations->isNotEmpty())
            <tfoot><tr><td colspan="5">TOTAL GÉNÉRAL</td><td class="right">{{ number_format((float) $cotisations->sum('montant'), 0, ',', ' ') }} FCFA</td></tr></tfoot>
        @endif
    </table>

    <div class="footer">AJUDN · Application de gestion · {{ now()->year }}</div>
</body>
</html>
