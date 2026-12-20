<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des membres — AJUDN</title>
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
        th, td { border: 1px solid #d8e2d8; padding: 6px 7px; text-align: left; }
        th { background: #e8f3e9; color: #104d38; font-size: 9px; text-transform: uppercase; }
        tbody tr:nth-child(even) { background: #f7faf6; }
        .center { text-align: center; }
        .badge-actif { color: #216743; font-weight: bold; }
        .badge-inactif { color: #a43631; font-weight: bold; }
        .footer { margin-top: 16px; padding-top: 7px; border-top: 1px solid #d8e2d8; color: #64746c; text-align: right; font-size: 9px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>AJUDN</h1>
        <h2>Association des Jeunes Unis pour le Développement de Nianghène</h2>
        <p><strong>Liste officielle des membres</strong></p>
        <p>Générée le {{ now()->format('d/m/Y à H:i') }} · {{ $membres->count() }} membre(s)</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="center" width="5%">N°</th>
                <th width="14%">Prénom</th>
                <th width="14%">Nom</th>
                <th width="18%">Profession</th>
                <th width="15%">Téléphone</th>
                <th class="center" width="11%">Adhésion</th>
                <th class="center" width="11%">Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($membres as $membre)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $membre->prenom }}</td>
                    <td>{{ $membre->nom }}</td>
                    <td>{{ $membre->profession ?: '—' }}</td>
                    <td>{{ $membre->telephone ?: '—' }}</td>
                    <td class="center">{{ $membre->date_adhesion?->format('d/m/Y') ?? '—' }}</td>
                    <td class="center"><span class="{{ $membre->statut === 'actif' ? 'badge-actif' : 'badge-inactif' }}">{{ strtoupper($membre->statut) }}</span></td>
                </tr>
            @empty
                <tr><td colspan="8" class="center">Aucun membre enregistré.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">AJUDN · Application de gestion · {{ now()->year }}</div>
</body>
</html>
