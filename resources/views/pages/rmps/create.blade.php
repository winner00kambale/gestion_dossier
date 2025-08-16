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
            </ol>
        </div>
    </div>

    <div class="app-body">
        <div class="row gx-3">
            <div class="col-xxl-12">
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="card-title">Enregistrer un nouveau RMP</h5>
                    </div>
                    <form action="{{ route('rmps.store') }}" method="post">
                        @csrf
                        <div class="card-body">
                            <div class="row gx-3">
                                <div class="col-lg-6 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">N° Dossier (RES)</label>
                                        <div class="d-flex align-items-end gap-2">
                                            <select class="form-select" name="num_dossier">
                                                <option value="">Sélectionner</option>
                                                @foreach ($re as $res)
                                                    <option value="{{ $res->num_dossier }}">
                                                        {{ $res->num_dossier . ' ' . $res->concerne }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                </div>

                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="di" class="form-label">DI</label>
                                        <input type="text" class="form-control" id="di" name="di">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="da" class="form-label">DA</label>
                                        <input type="text" class="form-control" id="da" name="da">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="map" class="form-label">Mise en prévention (MAP)</label>
                                        <input type="text" class="form-control" id="map" name="map">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="odp" class="form-label">Ouverture d'un DP (ODP)</label>
                                        <input type="text" class="form-control" id="odp" name="odp">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="oc" class="form-label">OC</label>
                                        <input type="text" class="form-control" id="oc" name="oc">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="observation" class="form-label">Observation</label>
                                        <textarea class="form-control" id="observation" name="observation" rows="3"
                                            placeholder="Ajouter des observations"></textarea>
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
