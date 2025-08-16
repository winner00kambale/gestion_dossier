@extends('dashBoard.master.master')

@section('contenu')
    <div class="app-hero-header mb-4">
        <div class="d-flex align-items-center mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <i class="bi bi-house lh-1"></i>
                    <a href="{{ route('dashBoard.index') }}" class="text-decoration-none">Accueil</a>
                </li>
                <li class="breadcrumb-item">Classements</li>
                <li class="breadcrumb-item active" aria-current="page">
                    Nouvel enregistrement
                </li>
            </ol>
        </div>
    </div>

    <div class="app-body">
        <div class="row gx-3">
            <div class="col-xxl-12">
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="card-title">Enregistrer un nouveau classement</h5>
                    </div>
                    <form action="{{ route('classement.store') }}" method="post">
                        @csrf
                        <div class="card-body">
                            <div class="row gx-3">
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="num_dossier" class="form-label">Numéro de dossier</label>
                                        <select class="form-select" id="num_dossier" name="num_dossier" required>
                                            <option value="">Sélectionner un dossier</option>
                                            @foreach ($dossiers as $dossier)
                                                <option value="{{ $dossier->num_dossier }}">
                                                    {{ $dossier->concerne }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="code_classeur" class="form-label">Code classeur</label>
                                        <select class="form-select" id="code_classeur" name="code_classeur" required>
                                            <option value="">Sélectionner un classeur</option>
                                            @foreach ($classeurs as $classeur)
                                                <option value="{{ $classeur->code_classeur }}">
                                                    {{ $classeur->designation }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="d-flex gap-2 justify-content-start">
                                <a href="{{ route('classement.index') }}" type="button" class="btn btn-outline-secondary">
                                    Annuler
                                </a>
                                <button type="submit" class="btn btn-success">
                                    Enregistrer
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
