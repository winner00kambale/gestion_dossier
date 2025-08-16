@extends('dashBoard.master.master')

@section('contenu')
    <div class="app-hero-header mb-4">
        <div class="d-flex align-items-center mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <i class="bi bi-house lh-1"></i>
                    <a href="{{ route('dashBoard.index') }}" class="text-decoration-none">Accueil</a>
                </li>
                <li class="breadcrumb-item">Attribution</li>
                <li class="breadcrumb-item active" aria-current="page">
                    Modifier
                </li>
            </ol>
        </div>
    </div>
    <div class="app-body">
        <div class="row gx-3">
            <div class="col-xxl-12">
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="card-title">Modifier une attribution</h5>
                    </div>
                    <form action="{{ route('attribution.update', $attribution->id_attrib) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="row gx-3">
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="prevenu_select" class="form-label">Nom du prévenu</label>
                                        <div class="d-flex align-items-end gap-2">
                                            <select class="form-select" id="prevenu_select" name="num_prev" required>
                                                <option value="">Sélectionner un prévenu</option>
                                                @foreach ($prevenus as $prevenu)
                                                    <option value="{{ $prevenu->num_prev }}"
                                                        {{ $prevenu->num_prev == $attribution->num_prev ? 'selected' : '' }}>
                                                        {{ $prevenu->nom }} {{ $prevenu->post_nom }} {{ $prevenu->prenom }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <a class="btn btn-outline-info" href="{{ route('new.prevenu') }}"
                                                role="button" title="Ajouter un nouveau prévenu">
                                                <i class="bi bi-plus-square"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="omp_select" class="form-label">Nom de l'OMP</label>
                                        <div class="d-flex align-items-end gap-2">
                                            <select class="form-select" id="omp_select" name="matricule" required>
                                                <option value="">Sélectionner un OMP</option>
                                                @foreach ($omps as $omp)
                                                    <option value="{{ $omp->matricule }}"
                                                        {{ $omp->matricule == $attribution->matricule ? 'selected' : '' }}>
                                                        {{ $omp->nom }} {{ $omp->post_nom }} {{ $omp->prenom }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <a class="btn btn-outline-info" href="{{ route('new.omp') }}"
                                                role="button" title="Ajouter un nouvel OMP">
                                                <i class="bi bi-plus-square"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="d-flex gap-2 justify-content-start">
                                <a href="{{ route('attribution.index') }}" type="button" class="btn btn-outline-secondary">
                                    Annuler
                                </a>
                                <button type="submit" class="btn btn-success">
                                    Mettre à jour
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
