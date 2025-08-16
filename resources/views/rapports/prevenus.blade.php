<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rapport des Prévenus</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid black;
            padding: 6px;
            text-align: left;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Liste des Prévenus</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom complet</th>
                <th>Sexe</th>
                <th>Téléphone</th>
                <th>Adresse</th>
                <th>Profession</th>
                <th>Nationalité</th>
                <th>État Civil</th>
                <th>Lieu Naiss.</th>
                <th>Date Naiss.</th>
            </tr>
        </thead>
        <tbody>
            @foreach($prev as $p)
                <tr>
                    <td>0 {{ $p->num_prev }}</td>
                    <td>{{ $p->nom }} {{ $p->post_nom }} {{ $p->prenom }}</td>
                    <td>{{ $p->sexe }}</td>
                    <td>{{ $p->telephone ? $p->telephone : '-'}} </td>
                    <td>{{ $p->adresse }}</td>
                    <td>{{ $p->profession ? $p->profession : '-'}} </td>
                    <td>{{ $p->nationalite }}</td>
                    <td>{{ $p->etat_civil }}</td>
                    <td>{{ $p->lieu_naiss }}</td>
                    <td>{{ $p->date_naiss ? $p->date_naiss : '-'}} </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
