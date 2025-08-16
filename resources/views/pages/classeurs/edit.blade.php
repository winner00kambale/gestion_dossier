@extends('dashBoard.master.master')

@section('contenu')
    <div class="app-hero-header mb-4">
        <div class="d-flex align-items-center mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <i class="bi bi-house lh-1"></i>
                    <a href="{{ route('dashBoard.index') }}" class="text-decoration-none">Accueil</a>
                </li>
                <li class="breadcrumb-item">Classeurs</li>
                <li class="breadcrumb-item active" aria-current="page">
                    Modification
                </li>
            </ol>
        </div>
    </div>

    <div class="app-body">
        <div class="row gx-3">
            <div class="col-xxl-12">
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="card-title">Modifier le classeur N° {{ $classeur->code_classeur }}</h5>
                    </div>
                    <form action="{{ route('classeur.update', $classeur->code_classeur) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="row gx-3">
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="designation" class="form-label">Désignation</label>
                                        <input type="text" class="form-control" id="designation" name="designation"
                                            value="{{ old('designation', $classeur->designation) }}" placeholder="Entrer la désignation">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="code_niveau" class="form-label">Niveau d'étagère</label>
                                        <select class="form-select" id="code_niveau" name="code_niveau" required>
                                            <option value="">Sélectionner un niveau</option>
                                            @foreach ($niveaux as $niveau)
                                                <option value="{{ $niveau->code_niveau }}"
                                                    {{ $niveau->code_niveau == $classeur->code_niveau ? 'selected' : '' }}>
                                                     {{ $niveau->designation }}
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
