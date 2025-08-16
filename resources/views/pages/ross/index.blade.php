@extends('dashBoard.master.master')

@section('contenu')
    <div class="app-hero-header mb-4">
        <div class="d-flex align-items-center mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <i class="bi bi-house lh-1"></i>
                    <a href="{{ route('dashBoard.index') }}" class="text-decoration-none">Accueil</a>
                </li>
                <li class="breadcrumb-item">Registre objets saisis</li>
            </ol>
        </div>
    </div>

    <div class="app-body">
        <div class="row gx-3">
            <div class="col-xxl-12">
                <div class="card mb-3">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('ross.create') }}" class="btn btn-primary"><i
                                    class="bi bi-plus-circle me-2"></i>Ajouter</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-middle table-hover m-0">
                                <thead>
                                    <tr>
                                        <th>N° Enregistrement</th>
                                        <th>N° RMP</th>
                                        <th>Objet Saisi</th>
                                        <th>Quantité</th>
                                        <th>Nom du propriétaire</th>
                                        <th>Date d'entrée</th>
                                        <th>Lieu de garde</th>
                                        <th>Destinataire</th>
                                        <th>Observation</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($rosses as $ross)
                                        <tr>
                                            <th scope="row">{{ $loop->index + 1 }}</th>
                                            <td>RMP N°{{ $ross->num_rmp }}</td>
                                            <td>{{ $ross->objetSaisi->nature }}</td>
                                            <td>{{ $ross->quantite }}</td>
                                            <td>{{ $ross->nom_proprietaire }}</td>
                                            <td>{{ $ross->date_entree }}</td>
                                            <td>{{ $ross->lieu_de_garde }}</td>
                                            <td>{{ $ross->destinataire }}</td>
                                            <td>{{ $ross->observation }}</td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('ross.edit', $ross->id) }}"
                                                        class="btn btn-primary btn-sm" title="Modifier">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form action="{{ route('ross.destroy', $ross->id) }}" method="POST"
                                                        onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet enregistrement ?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm"
                                                            title="Supprimer">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Succès !',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 3000 // La boîte se ferme après 3 secondes
            });
        </script>
    @endif
@endsection
