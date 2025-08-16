@extends('dashBoard.master.master')
@section('contenu')
    <div class="app-hero-header mb-4">
        <div class="d-flex align-items-center mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <i class="bi bi-house lh-1"></i>
                    <a href="{{ route('dashBoard.index') }}" class="text-decoration-none">Acceuil</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">Officiers</li>
            </ol>
        </div>
    </div>
    <div class="app-body">
        <div class="row gx-3">
            <div class="col-xxl-12">
                <div class="card mb-3">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('new.omp') }}" class="btn btn-outline-primary btn-lg">
                                <i class="bi bi-person"></i> Ajouter
                            </a>
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('omp.rapport') }}" class="btn btn-success" target="_blank"><i
                                        class="bi bi-printer"></i></a>

                                <form id="search-form" action="{{ route('omp.index') }}" method="GET" class="d-flex">
                                    <input type="text" id="search-input" name="search" class="form-control"
                                        placeholder="Rechercher un prévenu..." value="{{ request('search') }}">
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <div id="loader" class="text-center my-4" style="display:none;">
                                <div class="spinner-border" role="status">
                                    <span class="visually-hidden">Chargement...</span>
                                </div>
                            </div>
                            <table class="table align-middle table-hover m-0">
                                <thead>
                                    <tr>
                                        <th scope="col">Id</th>
                                        <th scope="col">Nom</th>
                                        <th scope="col">PostNom</th>
                                        <th scope="col">Prénom</th>
                                        <th scope="col">Genre</th>
                                        <th scope="col">Téléphone</th>
                                        <th scope="col">Grade</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- On s'assure que $omps est le bon nom de variable pour la collection --}}
                                    @if ($omps->isNotEmpty())
                                        @foreach ($omps as $omp)
                                            <tr class="grd-primary-light">
                                                <th scope="row">{{ $loop->index + 1 }}</th>
                                                <td>{{ $omp->nom }}</td>
                                                <td>{{ $omp->post_nom }}</td>
                                                <td>{{ $omp->prenom }}</td>
                                                <td>{{ $omp->sexe }}</td>
                                                <td>{{ $omp->telephone }}</td>
                                                <td>{{ $omp->description }}</td>
                                                <td>
                                                    <a class="btn btn-info btn-sm"
                                                        href="{{ route('omp.edit', ['omp' => $omp->matricule]) }}">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>

                                                    <button type="button" class="btn btn-danger btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#confirmDeleteModal-{{ $omp->matricule }}">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>

                                            <div class="modal fade" id="confirmDeleteModal-{{ $omp->matricule }}"
                                                tabindex="-1" aria-labelledby="confirmDeleteLabel-{{ $omp->matricule }}"
                                                aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"
                                                                id="confirmDeleteLabel-{{ $omp->matricule }}">Confirmer la
                                                                suppression</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Fermer"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            Êtes-vous sûr de vouloir supprimer l'OMP **{{ $omp->nom }}
                                                            {{ $omp->post_nom }}** ?
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Annuler</button>
                                                            <form
                                                                action="{{ route('omp.destroy', ['id' => $omp->matricule]) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="btn btn-danger">Confirmer</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="8" class="text-center">Aucun officier trouvé.</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                            @if ($omps->lastPage() > 1)
                                <nav aria-label="Page Navigation">
                                    <ul class="pagination">
                                        <!-- Lien "Previous" -->
                                        <li class="page-item {{ $omps->currentPage() == 1 ? 'disabled' : '' }}">
                                            <a class="page-link" href="{{ $omps->previousPageUrl() }}"
                                                aria-label="Previous">
                                                <span aria-hidden="true">
                                                    <i class="bi bi-arrow-left"></i>
                                                </span>
                                            </a>
                                        </li>

                                        @for ($i = 1; $i <= $omps->lastPage(); $i++)
                                            <li class="page-item {{ $omps->currentPage() == $i ? 'active' : '' }}">
                                                <a class="page-link" href="{{ $omps->url($i) }}">
                                                    {{ $i }}
                                                </a>
                                            </li>
                                        @endfor

                                        <!-- Lien "Next" -->
                                        <li
                                            class="page-item {{ $omps->currentPage() == $omps->lastPage() ? 'disabled' : '' }}">
                                            <a class="page-link" href="{{ $omps->nextPageUrl() }}" aria-label="Next">
                                                <span aria-hidden="true">
                                                    <i class="bi bi-arrow-right"></i>
                                                </span>
                                            </a>
                                        </li>
                                    </ul>
                                </nav>
                            @endif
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
