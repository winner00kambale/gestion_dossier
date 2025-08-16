@extends('dashBoard.master.master')
@section('contenu')
    <div class="app-hero-header mb-4">
        <div class="d-flex align-items-center mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <i class="bi bi-house lh-1"></i>
                    <a href="{{ route('dashBoard.index') }}" class="text-decoration-none">Acceuil</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">Prevenus</li>
            </ol>
        </div>
    </div>
    <div class="app-body">
        <div class="row gx-3">
            <div class="col-xxl-12">
                <div class="card mb-3">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <!-- Bouton Ajouter -->
                            <a href="{{ route('new.prevenu') }}" class="btn btn-outline-primary btn-lg">
                                <i class="bi bi-person"></i> Ajouter
                            </a>
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('prevenu.rapport') }}" class="btn btn-success" target="_blank"><i
                                        class="bi bi-printer"></i></a>
                                <form id="search-form" action="{{ route('prevenu.index') }}" method="GET" class="d-flex">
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
                                        <th scope="col">Photo</th>
                                        <th scope="col">Nom</th>
                                        <th scope="col">PostNom</th>
                                        <th scope="col">Prénom</th>
                                        <th scope="col">Genre</th>
                                        <th scope="col">Nationalité</th>
                                        <th scope="col">Adresse</th>
                                        <th scope="col">Téléphone</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($prevenus->isNotEmpty())
                                        @foreach ($prevenus as $prevenu)
                                            <tr class="grd-primary-light">
                                                <th scope="row">{{ $loop->index + 1 }}</th>
                                                <td>
                                                    @if ($prevenu->photo)
                                                        <img class="rounded-circle img-3x me-2"
                                                            src="{{ asset('storage/' . $prevenu->photo) }}"
                                                            alt="Photo du prévenu">
                                                    @else
                                                        <img class="rounded-circle img-3x me-2"
                                                            src="assets/images/aucune.jpg" alt="Pas de photo">
                                                    @endif
                                                </td>
                                                <td>{{ $prevenu->nom }}</td>
                                                <td>{{ $prevenu->post_nom }}</td>
                                                <td>{{ $prevenu->prenom }}</td>
                                                <td>{{ $prevenu->sexe }}</td>
                                                <td>{{ $prevenu->nationalite }}</td>
                                                <td>{{ $prevenu->adresse }}</td>
                                                <td>{{ $prevenu->telephone }}</td>
                                                <td>
                                                    <a class="btn btn-info btn-sm"
                                                        href="{{ route('prevenu.edit', ['prevenu' => $prevenu->num_prev]) }}">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <a href="{{ route('Oneprevenu.rapport',['id' => $prevenu->num_prev]) }}" class="btn btn-success btn-sm"
                                                        target="_blank"><i class="bi bi-printer"></i></a>
                                                    <button type="button" class="btn btn-danger btn-sm"
                                                        data-bs-toggle="modal" data-bs-target="#confirmDeleteModal">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <div class="modal fade" id="confirmDeleteModal" tabindex="-1"
                                                aria-labelledby="confirmDeleteLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="confirmDeleteLabel">Confirmer la
                                                                suppression</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Fermer"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            Êtes-vous sûr de vouloir supprimer ce prévenu ?
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Annuler</button>
                                                            <form
                                                                action="{{ route('prevenu.destroy', ['id' => $prevenu->num_prev]) }}"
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
                                            <td colspan="7" class="text-center">Aucun prévenu trouvé.</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                            @if ($prevenus->lastPage() > 1)
                                <nav aria-label="Page Navigation">
                                    <ul class="pagination">
                                        <!-- Lien "Previous" -->
                                        <li class="page-item {{ $prevenus->currentPage() == 1 ? 'disabled' : '' }}">
                                            <a class="page-link" href="{{ $prevenus->previousPageUrl() }}"
                                                aria-label="Previous">
                                                <span aria-hidden="true">
                                                    <i class="bi bi-arrow-left"></i>
                                                </span>
                                            </a>
                                        </li>

                                        <!-- Liens numériques des pages -->
                                        @for ($i = 1; $i <= $prevenus->lastPage(); $i++)
                                            <li class="page-item {{ $prevenus->currentPage() == $i ? 'active' : '' }}">
                                                <a class="page-link" href="{{ $prevenus->url($i) }}">
                                                    {{ $i }}
                                                </a>
                                            </li>
                                        @endfor

                                        <!-- Lien "Next" -->
                                        <li
                                            class="page-item {{ $prevenus->currentPage() == $prevenus->lastPage() ? 'disabled' : '' }}">
                                            <a class="page-link" href="{{ $prevenus->nextPageUrl() }}"
                                                aria-label="Next">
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
