<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Fiche du Prévenu</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
        }

        .container {
            width: 100%;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .photo {
            text-align: right;
            margin-bottom: 5%
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 8px;
            border: 1px solid black;
        }

        .label {
            font-weight: bold;
            width: 30%;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h2>Fiche individuelle du Prévenu</h2>
        </div>

        <div class="photo">
            @if ($prev->photo && file_exists(public_path('storage/' . $prev->photo)))
                <img src="{{ public_path('storage/' . $prev->photo) }}" width="120" height="120">
            @else
                <img src="{{ public_path('assets/images/aucune.jpg') }}" width="120" height="120">
            @endif

        </div>

        <table>
            <tr>
                <td class="label">Numéro</td>
                <td>P00{{ $prev->num_prev }}</td>
            </tr>
            <tr>
                <td class="label">Nom complet</td>
                <td>{{ $prev->nom }} {{ $prev->post_nom }} {{ $prev->prenom }}</td>
            </tr>
            <tr>
                <td class="label">Sexe</td>
                <td>{{ $prev->sexe }}</td>
            </tr>
            <tr>
                <td class="label">Téléphone</td>
                <td>{{ $prev->telephone ? $prev->telephone : '-' }}</td>

            </tr>
            <tr>
                <td class="label">Adresse</td>
                <td>{{ $prev->adresse }}</td>
            </tr>
            <tr>
                <td class="label">Profession</td>
                <td>{{ $prev->profession ? $prev->profession : '-' }}</td>

            </tr>
            <tr>
                <td class="label">Nationalité</td>
                <td>{{ $prev->nationalite }}</td>
            </tr>
            <tr>
                <td class="label">État Civil</td>
                <td>{{ $prev->etat_civil }}</td>
            </tr>
            <tr>
                <td class="label">Conjoint</td>
                <td>{{ $prev->conjoint ? $prev->conjoint : '-' }}</td>

            </tr>
            <tr>
                <td class="label">Nombre d’enfants</td>
                <td>{{ $prev->nbr_enfants ? $prev->nbr_enfants : '-' }}</td>
            </tr>
            <tr>
                <td class="label">Lieu de Naissance</td>
                <td>{{ $prev->lieu_naiss ? $prev->lieu_naiss : '-' }}</td>
            </tr>
            <tr>
                <td class="label">Date de Naissance</td>
                <td>{{ \Carbon\Carbon::parse($prev->date_naiss ? $prev->date_naiss : '-')->format('d/m/Y') }}</td>
            </tr>
        </table>
    </div>
</body>

</html>
