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
    <h2 style="text-align:center;">Le registre de détention préventive</h2>

    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>Num RMP</th>
                <th>Date detention</th>
                <th>Date map</th>
                <th>Date odp</th>
                <th>Date oc</th>
                <th>Observation</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rdss as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>RMP/{{ $p->num_rmp }}/{{ \Carbon\Carbon::parse($p->date_detention)->format('Y') }}</td>
                    <td>{{ $p->date_detention }}</td>
                    <td>{{ $p->date_map }} </td>
                    <td>{{ $p->date_odp }}</td>
                    <td>{{ $p->date_oc}} </td>
                    <td>{{ $p->observation }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
