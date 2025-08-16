<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Liste des Ifficiers</title>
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
    <h2 style="text-align:center;">Liste des Officiers</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom complet</th>
                <th>Sexe</th>
                <th>Téléphone</th>
                <th>Grade</th>
            </tr>
        </thead>
        <tbody>
            @foreach($off as $p)
                <tr>
                    <td>0 {{ $p->matricule }}</td>
                    <td>{{ $p->nom }} {{ $p->post_nom }} {{ $p->prenom }}</td>
                    <td>{{ $p->sexe }}</td>
                    <td>{{ $p->telephone ? $p->telephone : '-'}} </td>
                    <td>{{ $p->grade }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
