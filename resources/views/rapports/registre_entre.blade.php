<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Registre</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid black;
            padding: 6px;
            text-align: left;
        }
    </style>
</head>

<body>
    <h2 style="text-align:center;">Le registre d’entrée</h2>

    <table>
        <thead>
            <tr>
                <th>Num dossier</th>
                <th>Date Entree</th>
                <th>Motif</th>
                <th>Concerne</th>
                <th>Observation</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($ress as $p)
                <tr>
                    <td>RE/00{{ $p->num_dossier }}/{{ \Carbon\Carbon::parse($p->date_entree)->format('Y') }}</td>
                    <td>{{ $p->date_entree }}</td>
                    <td>{{ $p->motif }} </td>
                    <td>{{ $p->concerne }}</td>
                    <td>{{ $p->observation }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
