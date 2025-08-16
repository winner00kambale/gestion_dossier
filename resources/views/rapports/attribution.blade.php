<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Liste</title>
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
    <h2 style="text-align:center;">Attribution de l'Officier au Prevenu</h2>

    <table>
        <thead>
            <tr>
                <th>Num Att.</th>
                <th>Noms du prévenu</th>
                <th>Noms de l'OMP</th>
                <th>Date d'attribution</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $p)
                <tr>
                    <td>ATT/00{{ $p->id_attrib }}</td>
                    <td>{{ $p->nom_prevenu }} {{ $p->postnom_prevenu }} {{ $p->prenom_prevenu }}</td>
                    <td>{{ $p->nom_omp }} {{ $p->postnom_omp }} {{ $p->prenom_omp }}</td>
                    <td>{{ $p->created_at }} </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
