@extends('dashBoard.master.master')
@section('contenu')
    <div class="app-hero-header mb-4">
        <div class="d-flex align-items-center mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <i class="bi bi-house lh-1"></i>
                    <a href="{{ route('dashBoard.index') }}" class="text-decoration-none">Acceuil</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">Attributions</li>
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
                            <a href="{{ route('attribution.createForm') }}" class="btn btn-outline-primary btn-lg">
                                <i class="bi bi-person"></i> Ajouter
                            </a>
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('attribution.rapport') }}" class="btn btn-success" target="_blank"><i
                                        class="bi bi-printer"></i></a>

                                <form id="search-form" action="{{ route('attribution.index') }}" method="GET"
                                    class="d-flex">
                                    <input type="text" id="search-input" name="search" class="form-control"
                                        placeholder="Rechercher une attribution..." value="{{ request('search') }}">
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
                                        <th scope="col">Noms du prévenu</th>
                                        <th scope="col">Noms de l'OMP</th>
                                        <th scope="col">Date d'attribution</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($attributions->isNotEmpty())
                                        @foreach ($attributions as $attribution)
                                            <tr class="grd-primary-light">
                                                <th scope="row">{{ $loop->index + 1 }}</th>
                                                <td>{{ $attribution->nom_prevenu }} {{ $attribution->postnom_prevenu }}
                                                    {{ $attribution->prenom_prevenu }}</td>
                                                <td>{{ $attribution->nom_omp }} {{ $attribution->postnom_omp }}
                                                    {{ $attribution->prenom_omp }}</td>
                                                <td>{{ $attribution->created_at }}</td>
                                                <td>
                                                    <a class="btn btn-info btn-sm"
                                                        href="{{ route('attribution.edit', ['id' => $attribution->id_attrib]) }}">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>

                                                    <button type="button" class="btn btn-danger btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#confirmDeleteModal-{{ $attribution->id_attrib }}">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>

                                            <div class="modal fade" id="confirmDeleteModal-{{ $attribution->id_attrib }}"
                                                tabindex="-1"
                                                aria-labelledby="confirmDeleteLabel-{{ $attribution->id_attrib }}"
                                                aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"
                                                                id="confirmDeleteLabel-{{ $attribution->id_attrib }}">
                                                                Confirmer la suppression</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Fermer"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            Êtes-vous sûr de vouloir supprimer cette attribution ?
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Annuler</button>
                                                            <form
                                                                action="{{ route('attribution.destroy', ['id' => $attribution->id_attrib]) }}"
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
                                            <td colspan="5" class="text-center">Aucune attribution trouvée.</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                            @if ($attributions->lastPage() > 1)
                                <nav aria-label="Page Navigation">
                                    <ul class="pagination">
                                        <!-- Lien "Previous" -->
                                        <li class="page-item {{ $attributions->currentPage() == 1 ? 'disabled' : '' }}">
                                            <a class="page-link" href="{{ $attributions->previousPageUrl() }}"
                                                aria-label="Previous">
                                                <span aria-hidden="true">
                                                    <i class="bi bi-arrow-left"></i>
                                                </span>
                                            </a>
                                        </li>

                                        @for ($i = 1; $i <= $attributions->lastPage(); $i++)
                                            <li class="page-item {{ $attributions->currentPage() == $i ? 'active' : '' }}">
                                                <a class="page-link" href="{{ $attributions->url($i) }}">
                                                    {{ $i }}
                                                </a>
                                            </li>
                                        @endfor

                                        <!-- Lien "Next" -->
                                        <li
                                            class="page-item {{ $attributions->currentPage() == $attributions->lastPage() ? 'disabled' : '' }}">
                                            <a class="page-link" href="{{ $attributions->nextPageUrl() }}"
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
