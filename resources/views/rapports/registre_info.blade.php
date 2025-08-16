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
    <h2 style="text-align:center;">Registre d'Information</h2>

    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>Num RMP</th>
                <th>Date d'Insc.</th>
                <th>Libellé</th>
                <th>Provenance</th>
                <th>Suite donnée</th>
                <th>Observation</th>
            </tr>
        </thead>riss
        <tbody>
            @foreach($riss as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>RMP/{{ $p->num_rmp }}/{{ \Carbon\Carbon::parse($p->date_inscription)->format('Y') }}</td>
                    <td>{{ $p->date_inscription }}</td>
                    <td>{{ $p->libelle }} </td>
                    <td>{{ $p->provenance }}</td>
                    <td>{{ $p->suite_donnee}} </td>
                    <td>{{ $p->observation }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
