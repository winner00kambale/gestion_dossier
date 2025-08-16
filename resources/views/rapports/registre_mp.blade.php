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
    <h2 style="text-align:center;">Le registre du Ministère Public</h2>

    <table>
        <thead>
            <tr>
                <th>Num</th>
                <th>Dossier</th>
                <th>DI</th>
                <th>DA</th>
                <th>MAP</th>
                <th>ODP</th>
                <th>OC</th>
                <th>Observation</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rmp as $p)
                <tr>
                    <td>RMP/00{{ $p->num_rmp }}/{{ \Carbon\Carbon::parse($p->created_at)->format('Y') }}</td>
                    <td>{{ $p->dossier_complet }}</td>
                    <td>{{ $p->di }}</td>
                    <td>{{ $p->da }} </td>
                    <td>{{ $p->map }}</td>
                    <td>{{ $p->odp }}</td>
                    <td>{{ $p->oc }}</td>
                    <td>{{ $p->observation}}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
