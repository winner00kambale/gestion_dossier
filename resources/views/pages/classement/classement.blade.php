@extends('dashBoard.master.master')
@section('contenu')
    <div class="app-hero-header mb-4">
        <div class="d-flex align-items-center mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <i class="bi bi-house lh-1"></i>
                    <a href="{{ route('dashBoard.index') }}" class="text-decoration-none">Acceuil</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">Classement</li>
            </ol>
        </div>
    </div>
    <div class="row gx-3">
        <div class="col-xxl-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="custom-tabs-container">
                        <ul class="nav nav-tabs" id="customTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link active" id="tab-one" data-bs-toggle="tab" href="#one" role="tab"
                                    aria-controls="one" aria-selected="true">Classement</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="tab-two" data-bs-toggle="tab" href="#two" role="tab"
                                    aria-controls="two" aria-selected="false">Classeur</a>
                            </li>
                        </ul>
                        <div class="tab-content" id="customTabContent">
                            <div class="tab-pane fade show active" id="one" role="tabpanel">
                                <div class="p-2 text-start">
                                    <div class="card mb-3">
                                        <div class="card-header">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <a href="{{ route('classement.create') }}"
                                                    class="btn btn-outline-primary btn-lg">
                                                    <i class="bi bi-person"></i> Ajouter
                                                </a>
                                                <div class="d-flex align-items-center gap-2">
                                                    <button type="button" class="btn btn-success">
                                                        <i class="bi bi-printer"></i>
                                                    </button>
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
                                                            <th scope="col">Num_dossier</th>
                                                            <th scope="col">Dossier</th>
                                                            <th scope="col">Classeur</th>
                                                            <th scope="col">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if ($classements->isNotEmpty())
                                                            @foreach ($classements as $item)
                                                                <tr class="grd-primary-light">
                                                                    <th scope="row">{{ $loop->index + 1 }}</th>
                                                                    <td>{{ $item->num_dossier }}</td>
                                                                    <td>{{ $item->concerne }}</td>
                                                                    <td>{{ $item->nom_classeur }}</td>
                                                                    <td>
                                                                        <div class="d-flex gap-2">
                                                                            <a href="{{ route('classement.edit', $item->id) }}"
                                                                                class="btn btn-primary btn-sm"
                                                                                title="Modifier">
                                                                                <i class="bi bi-pencil"></i>
                                                                            </a>
                                                                            <form
                                                                                action="{{ route('classement.destroy', $item->id) }}"
                                                                                method="POST"
                                                                                onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet enregistrement ?');">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit"
                                                                                    class="btn btn-danger btn-sm"
                                                                                    title="Supprimer">
                                                                                    <i class="bi bi-trash"></i>
                                                                                </button>
                                                                            </form>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        @else
                                                            <tr>
                                                                <td colspan="8" class="text-center">Aucun element
                                                                    trouvé.</td>
                                                            </tr>
                                                        @endif

                                                    </tbody>
                                                </table>
                                                @if ($classements->lastPage() > 1)
                                                    <nav aria-label="Page Navigation">
                                                        <ul class="pagination">
                                                            <!-- Lien "Previous" -->
                                                            <li
                                                                class="page-item {{ $classements->currentPage() == 1 ? 'disabled' : '' }}">
                                                                <a class="page-link"
                                                                    href="{{ $classements->previousPageUrl() }}"
                                                                    aria-label="Previous">
                                                                    <span aria-hidden="true">
                                                                        <i class="bi bi-arrow-left"></i>
                                                                    </span>
                                                                </a>
                                                            </li>

                                                            @for ($i = 1; $i <= $classements->lastPage(); $i++)
                                                                <li
                                                                    class="page-item {{ $classements->currentPage() == $i ? 'active' : '' }}">
                                                                    <a class="page-link"
                                                                        href="{{ $classements->url($i) }}">
                                                                        {{ $i }}
                                                                    </a>
                                                                </li>
                                                            @endfor

                                                            <!-- Lien "Next" -->
                                                            <li
                                                                class="page-item {{ $classements->currentPage() == $classements->lastPage() ? 'disabled' : '' }}">
                                                                <a class="page-link"
                                                                    href="{{ $classements->nextPageUrl() }}"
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
                            <div class="tab-pane fade" id="two" role="tabpanel">
                                <div class="p-2 text-start">
                                    <div class="card mb-3">
                                        <div class="card-header">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <a href="{{ route('classeur.create') }}"
                                                    class="btn btn-outline-primary btn-lg">
                                                    <i class="bi bi-person"></i> Ajouter
                                                </a>
                                                <div class="d-flex align-items-center gap-2">
                                                    <button type="button" class="btn btn-success">
                                                        <i class="bi bi-printer"></i>
                                                    </button>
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
                                                            <th scope="col">Designation</th>
                                                            <th scope="col">Nom_niveau</th>
                                                            <th scope="col">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if ($classeurs->isNotEmpty())
                                                            @foreach ($classeurs as $item)
                                                                <tr class="grd-primary-light">
                                                                    <th scope="row">{{ $loop->index + 1 }}</th>
                                                                    <td>{{ $item->designation }}</td>
                                                                    <td>{{ $item->nom_niveau }}</td>
                                                                    <td>
                                                                        <div class="d-flex gap-2">
                                                                            <a href="{{ route('classeur.edit', $item->code_classeur) }}"
                                                                                class="btn btn-primary btn-sm"
                                                                                title="Modifier">
                                                                                <i class="bi bi-pencil"></i>
                                                                            </a>
                                                                            <form
                                                                                action="{{ route('classeur.destroy', $item->code_classeur) }}"
                                                                                method="POST"
                                                                                onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet enregistrement ?');">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit"
                                                                                    class="btn btn-danger btn-sm"
                                                                                    title="Supprimer">
                                                                                    <i class="bi bi-trash"></i>
                                                                                </button>
                                                                            </form>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        @else
                                                            <tr>
                                                                <td colspan="8" class="text-center">Aucun element
                                                                    trouvé.</td>
                                                            </tr>
                                                        @endif

                                                    </tbody>
                                                </table>
                                                @if ($classeurs->lastPage() > 1)
                                                    <nav aria-label="Page Navigation">
                                                        <ul class="pagination">
                                                            <!-- Lien "Previous" -->
                                                            <li
                                                                class="page-item {{ $classeurs->currentPage() == 1 ? 'disabled' : '' }}">
                                                                <a class="page-link"
                                                                    href="{{ $classeurs->previousPageUrl() }}"
                                                                    aria-label="Previous">
                                                                    <span aria-hidden="true">
                                                                        <i class="bi bi-arrow-left"></i>
                                                                    </span>
                                                                </a>
                                                            </li>

                                                            @for ($i = 1; $i <= $classeurs->lastPage(); $i++)
                                                                <li
                                                                    class="page-item {{ $classeurs->currentPage() == $i ? 'active' : '' }}">
                                                                    <a class="page-link"
                                                                        href="{{ $classeurs->url($i) }}">
                                                                        {{ $i }}
                                                                    </a>
                                                                </li>
                                                            @endfor

                                                            <!-- Lien "Next" -->
                                                            <li
                                                                class="page-item {{ $classeurs->currentPage() == $classeurs->lastPage() ? 'disabled' : '' }}">
                                                                <a class="page-link"
                                                                    href="{{ $classeurs->nextPageUrl() }}"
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
