@extends('dashBoard.master.master')

@section('contenu')
    <div class="app-hero-header mb-4">
        <div class="d-flex align-items-center mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <i class="bi bi-house lh-1"></i>
                    <a href="{{ route('dashBoard.index') }}" class="text-decoration-none">Accueil</a>
                </li>
                <li class="breadcrumb-item">Registre de détention</li>
            </ol>
        </div>
    </div>

    <div class="app-body">
        <div class="row gx-3">
            <div class="col-xxl-12">
                <div class="card mb-3">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('rds.create') }}" class="btn btn-primary"><i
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
                                        <th>Date de détention</th>
                                        <th>Date MAP</th>
                                        <th>Date ODP</th>
                                        <th>Date OC</th>
                                        <th>Observation</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($rdss as $rds)
                                        <tr>
                                            <th scope="row">{{ $loop->index + 1 }}</th>
                                            <td>RMP N° {{ $rds->num_rmp }}</td>
                                            <td>{{ $rds->date_detention }}</td>
                                            <td>{{ $rds->date_map }}</td>
                                            <td>{{ $rds->date_odp }}</td>
                                            <td>{{ $rds->date_oc }}</td>
                                            <td>{{ $rds->observation }}</td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('rds.edit', $rds->id) }}" class="btn btn-info btn-sm"
                                                        title="Modifier">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form action="{{ route('rds.destroy', $rds->id) }}" method="POST"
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
                timer: 3000
            });
        </script>
    @endif
@endsection
