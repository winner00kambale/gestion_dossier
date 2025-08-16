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
                        <h5 class="card-title">Modifier l'enregistrement RDS N° {{ $rds->id }}</h5>
                    </div>
                    <form action="{{ route('rds.update', $rds->id) }}" method="post">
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
                                                    {{ $rmp->num_rmp == $rds->num_rmp ? 'selected' : '' }}>
                                                    RMP N° {{ $rmp->num_rmp }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="date_detention" class="form-label">Date de détention</label>
                                        <input type="date" class="form-control" id="date_detention" name="date_detention" value="{{ old('date_detention', $rds->date_detention) }}">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="date_map" class="form-label">Date de mise en prévention (MAP)</label>
                                        <input type="date" class="form-control" id="date_map" name="date_map" value="{{ old('date_map', $rds->date_map) }}">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="date_odp" class="form-label">Date d'ouverture d'un DP (ODP)</label>
                                        <input type="date" class="form-control" id="date_odp" name="date_odp" value="{{ old('date_odp', $rds->date_odp) }}">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="date_oc" class="form-label">Date d'ouverture d'un CNI (OC)</label>
                                        <input type="date" class="form-control" id="date_oc" name="date_oc" value="{{ old('date_oc', $rds->date_oc) }}">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="observation" class="form-label">Observation</label>
                                        <textarea class="form-control" id="observation" name="observation" rows="3" placeholder="Ajouter des observations">{{ old('observation', $rds->observation) }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="d-flex gap-2 justify-content-start">
                                <a href="{{ route('rds.index') }}" type="button" class="btn btn-outline-secondary">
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
