@extends('dashBoard.master.master')

@section('contenu')
    <div class="app-hero-header mb-4">
        <div class="d-flex align-items-center mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <i class="bi bi-house lh-1"></i>
                    <a href="{{ route('dashBoard.index') }}" class="text-decoration-none">Accueil</a>
                </li>
                <li class="breadcrumb-item">Registre d’inscription</li>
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
                        <h5 class="card-title">Modifier l'enregistrement RIS N° {{ $ris->id }}</h5>
                    </div>
                    <form action="{{ route('ris.update', $ris->id) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="row gx-3">
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="num_rmp" class="form-label">N° RMP</label>
                                        <select class="form-select" id="num_rmp" name="num_rmp" required>
                                            <option value="">Sélectionner un RMP</option>
                                            @foreach ($rmps as $rmp)
                                                <option value="{{ $rmp->num_rmp }}"
                                                    {{ $rmp->num_rmp == $ris->num_rmp ? 'selected' : '' }}>
                                                    RMP N° {{ $rmp->num_rmp }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="date_inscription" class="form-label">Date d'inscription</label>
                                        <input type="date" class="form-control" id="date_inscription" name="date_inscription" value="{{ old('date_inscription', $ris->date_inscription) }}">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="libelle" class="form-label">Libellé</label>
                                        <input type="text" class="form-control" id="libelle" name="libelle" value="{{ old('libelle', $ris->libelle) }}" placeholder="Entrer le libellé">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="provenance" class="form-label">Provenance</label>
                                        <input type="text" class="form-control" id="provenance" name="provenance" value="{{ old('provenance', $ris->provenance) }}" placeholder="Entrer la provenance">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="suite_donnee" class="form-label">Suite donnée</label>
                                        <input type="text" class="form-control" id="suite_donnee" name="suite_donnee" value="{{ old('suite_donnee', $ris->suite_donnee) }}" placeholder="Entrer la suite donnée">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="observation" class="form-label">Observation</label>
                                        <textarea class="form-control" id="observation" name="observation" rows="3" placeholder="Ajouter des observations">{{ old('observation', $ris->observation) }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="d-flex gap-2 justify-content-start">
                                <a href="{{ route('ris.index') }}" type="button" class="btn btn-outline-secondary">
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
