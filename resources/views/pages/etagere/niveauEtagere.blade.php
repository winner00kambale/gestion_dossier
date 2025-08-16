@extends('dashBoard.master.master')
@section('contenu')
    <div class="app-hero-header mb-4">
        <div class="d-flex align-items-center mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <i class="bi bi-house lh-1"></i>
                    <a href="{{ route('dashBoard.index') }}" class="text-decoration-none">Acceuil</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">Etagère</li>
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
                                    aria-controls="one" aria-selected="true">Niveau Etagère</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="tab-two" data-bs-toggle="tab" href="#two" role="tab"
                                    aria-controls="two" aria-selected="false">Etagère</a>
                            </li>
                        </ul>
                        <div class="tab-content" id="customTabContent">
                            <div class="tab-pane fade show active" id="one" role="tabpanel">
                                <div class="p-2 text-start">
                                    <div class="card mb-3">
                                        <div class="card-header">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <a href="{{ route('niveau.form') }}"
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
                                                            <th scope="col">Etagère</th>
                                                            <th scope="col">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if ($niveau->isNotEmpty())
                                                            @foreach ($niveau as $item)
                                                                <tr class="grd-primary-light">
                                                                    <th scope="row">{{ $loop->index + 1 }}</th>
                                                                    <td>{{ $item->designation }}</td>
                                                                    <td>{{ $item->etagere }}</td>
                                                                    <td>
                                                                        <a class="btn btn-info btn-sm" href="#">
                                                                            <i class="bi bi-pencil"></i>
                                                                        </a>

                                                                        <button type="button" class="btn btn-danger btn-sm"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#confirmDeleteModal">
                                                                            <i class="bi bi-trash"></i>
                                                                        </button>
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
                                                @if ($niveau->lastPage() > 1)
                                                    <nav aria-label="Page Navigation">
                                                        <ul class="pagination">
                                                            <!-- Lien "Previous" -->
                                                            <li
                                                                class="page-item {{ $niveau->currentPage() == 1 ? 'disabled' : '' }}">
                                                                <a class="page-link" href="{{ $niveau->previousPageUrl() }}"
                                                                    aria-label="Previous">
                                                                    <span aria-hidden="true">
                                                                        <i class="bi bi-arrow-left"></i>
                                                                    </span>
                                                                </a>
                                                            </li>

                                                            @for ($i = 1; $i <= $niveau->lastPage(); $i++)
                                                                <li
                                                                    class="page-item {{ $niveau->currentPage() == $i ? 'active' : '' }}">
                                                                    <a class="page-link" href="{{ $niveau->url($i) }}">
                                                                        {{ $i }}
                                                                    </a>
                                                                </li>
                                                            @endfor

                                                            <!-- Lien "Next" -->
                                                            <li
                                                                class="page-item {{ $niveau->currentPage() == $niveau->lastPage() ? 'disabled' : '' }}">
                                                                <a class="page-link" href="{{ $niveau->nextPageUrl() }}"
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
                                        {{-- <div class="card-header">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <a href="{{ route('niveau.createForm') }}"
                                                    class="btn btn-outline-primary btn-lg">
                                                    <i class="bi bi-person"></i> Ajouter
                                                </a>
                                                <div class="d-flex align-items-center gap-2">
                                                    <button type="button" class="btn btn-success">
                                                        <i class="bi bi-printer"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div> --}}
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
                                                            <th scope="col">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if ($etageres->isNotEmpty())
                                                            @foreach ($etageres as $item)
                                                                <tr class="grd-primary-light">
                                                                    <th scope="row">{{ $loop->index + 1 }}</th>
                                                                    <td>{{ $item->designation }}</td>
                                                                    <td>
                                                                        <a class="btn btn-info btn-sm" href="#">
                                                                            <i class="bi bi-pencil"></i>
                                                                        </a>

                                                                        <button type="button"
                                                                            class="btn btn-danger btn-sm"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#confirmDeleteModal">
                                                                            <i class="bi bi-trash"></i>
                                                                        </button>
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
                                                @if ($etageres->lastPage() > 1)
                                                    <nav aria-label="Page Navigation">
                                                        <ul class="pagination">
                                                            <!-- Lien "Previous" -->
                                                            <li
                                                                class="page-item {{ $etageres->currentPage() == 1 ? 'disabled' : '' }}">
                                                                <a class="page-link"
                                                                    href="{{ $etageres->previousPageUrl() }}"
                                                                    aria-label="Previous">
                                                                    <span aria-hidden="true">
                                                                        <i class="bi bi-arrow-left"></i>
                                                                    </span>
                                                                </a>
                                                            </li>

                                                            @for ($i = 1; $i <= $etageres->lastPage(); $i++)
                                                                <li
                                                                    class="page-item {{ $etageres->currentPage() == $i ? 'active' : '' }}">
                                                                    <a class="page-link" href="{{ $etageres->url($i) }}">
                                                                        {{ $i }}
                                                                    </a>
                                                                </li>
                                                            @endfor

                                                            <!-- Lien "Next" -->
                                                            <li
                                                                class="page-item {{ $etageres->currentPage() == $etageres->lastPage() ? 'disabled' : '' }}">
                                                                <a class="page-link"
                                                                    href="{{ $etageres->nextPageUrl() }}"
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
                timer: 3000
            });
        </script>
    @endif
@endsection
