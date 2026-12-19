<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique des cotisations</title>

    <style>
<<<<<<< HEAD
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #18352a; }
        h2 { text-align: center; color: #176b4b; margin-bottom: 4px; }
        p.sous-titre { text-align: center; color: #6b7280; margin-top: 0; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d1d5db; padding: 6px 8px; text-align: left; }
        th { background: #e8f3e9; color: #104d38; }
        tr:nth-child(even) { background: #f9fafb; }
        tfoot td { font-weight: bold; background: #e4f4e8; }
=======
        @page {
            margin: 15mm;
        }

        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:12px;
            color:#2c3e50;
        }

        .header{
            text-align:center;
            border-bottom:2px solid #0d6efd;
            padding-bottom:12px;
            margin-bottom:20px;
        }

        .header h2{
            margin:0;
            color:#0d6efd;
            font-size:24px;
        }

        .header p{
            margin:4px 0;
            color:#6c757d;
            font-size:12px;
        }

        .info{
            margin-bottom:15px;
        }

        .info table{
            width:100%;
            border:none;
        }

        .info td{
            border:none;
            padding:2px 0;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        thead{
            background:#0d6efd;
            color:#fff;
        }

        th{
            padding:10px;
            border:1px solid #d9d9d9;
            text-align:left;
            font-size:12px;
        }

        td{
            padding:8px;
            border:1px solid #d9d9d9;
        }

        tbody tr:nth-child(even){
            background:#f8f9fa;
        }

        tfoot td{
            background:#d1e7dd;
            font-weight:bold;
            font-size:13px;
        }

        .text-right{
            text-align:right;
        }

        .footer{
            position:fixed;
            bottom:-10px;
            left:0;
            right:0;
            text-align:center;
            color:#6c757d;
            font-size:11px;
            border-top:1px solid #ddd;
            padding-top:6px;
        }
>>>>>>> 16715c28c5c0a41c9a3702ff2f0ffdc7a5d19a52
    </style>

</head>
<body>

<div class="header">
    <h2>AJUDN</h2>

    <p>
        Association des Jeunes Unis pour le Développement de Nianghène
    </p>

    <p>
        Historique des cotisations
    </p>
</div>

<div class="info">
    <table>
        <tr>

            <td class="text-right">
                <strong>Nombre de paiements :</strong>
                {{ $cotisations->count() }}
            </td>
        </tr>
    </table>
</div>

<table>

    <thead>
        <tr>
            <th>#</th>
            <th>Membre</th>
            <th>Période</th>
            <th>Montant</th>
        </tr>
    </thead>

    <tbody>

    @foreach($cotisations as $cotisation)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td><strong>{{ $cotisation->membre->nom_complet }}</strong></td>

            <td>{{ $cotisation->periode_libelle }}</td>

            <td class="text-right">
                <strong>{{ number_format($cotisation->montant,0,',',' ') }} FCFA
            </strong></td>

        </tr>

    @endforeach

    </tbody>

    <tfoot>

        <tr>

            <td colspan="3">
                TOTAL GÉNÉRAL
            </td>

            <td class="text-right">
                {{ number_format($cotisations->sum('montant'),0,',',' ') }} FCFA
            </td>

            <td></td>

        </tr>

    </tfoot>

</table>

<div class="footer">


</div>

</body>
</html>