@extends('dashBoard.master.master')

@section('contenu')
    <div class="app-hero-header mb-4">
        <div class="d-flex align-items-center mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <i class="bi bi-house lh-1"></i>
                    <a href="{{ route('dashBoard.index') }}" class="text-decoration-none">Accueil</a>
                </li>
                <li class="breadcrumb-item">Registre Ministère Public</li>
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
                        <h5 class="card-title">Modifier le RMP N° {{ $rmp->num_rmp }}</h5>
                    </div>
                    <form action="{{ route('rmps.update', $rmp->num_rmp) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="row gx-3">
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="num_dossier" class="form-label">N° Dossier (RES)</label>
                                        <div class="d-flex align-items-end gap-2">
                                            <select class="form-select" id="num_dossier" name="num_dossier" required>
                                                <option value="">Sélectionner un dossier</option>
                                                @foreach ($ress as $resItem)
                                                    <option value="{{ $resItem->num_dossier }}"
                                                        {{ $resItem->num_dossier == $rmp->num_dossier ? 'selected' : '' }}>
                                                        {{ $resItem->num_dossier . ' - ' . $resItem->concerne }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="di" class="form-label">DI</label>
                                        <input type="text" class="form-control" id="di" name="di"
                                            value="{{ old('di', $rmp->di) }}">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="da" class="form-label">DA</label>
                                        <input type="text" class="form-control" id="da" name="da"
                                            value="{{ old('da', $rmp->da) }}">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="map" class="form-label">Mise en prévention (MAP)</label>
                                        <input type="text" class="form-control" id="map" name="map"
                                            value="{{ old('map', $rmp->map) }}">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="odp" class="form-label">ODP</label>
                                        <input type="text" class="form-control" id="odp" name="odp"
                                            value="{{ old('odp', $rmp->odp) }}">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="oc" class="form-label">OC</label>
                                        <input type="text" class="form-control" id="oc" name="oc"
                                            value="{{ old('oc', $rmp->oc) }}">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="observation" class="form-label">Observation</label>
                                        <textarea class="form-control" id="observation" name="observation" rows="3"
                                            placeholder="Ajouter des observations">{{ old('observation', $rmp->observation) }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="d-flex gap-2 justify-content-start">
                                <a href="{{ route('rmps.index') }}" type="button" class="btn btn-outline-secondary">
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
