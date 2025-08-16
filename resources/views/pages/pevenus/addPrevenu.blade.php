@extends('dashBoard.master.master')
@section('contenu')
    <div class="app-hero-header mb-4">
        <div class="d-flex align-items-center mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <i class="bi bi-house lh-1"></i>
                    <a href="{{ route('dashBoard.index') }}" class="text-decoration-none">Acceuil</a>
                </li>
                <li class="breadcrumb-item">Prevenu</li>
                <li class="breadcrumb-item" aria-current="page">
                    Nouveau
                </li>
            </ol>
        </div>
    </div>
    <div class="app-body">
        <div class="row gx-3">
            <div class="col-xxl-12">
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="card-title">Enregistrer le Prevenu</h5>
                    </div>
                    <form action="{{ route('create.Prevenu') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            <!-- Row start -->
                            <div class="row gx-3">
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Nom</label>
                                        <input type="text" name="nom" class="form-control" placeholder="Entrer nom">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">PostNom</label>
                                        <input type="text" name="post_nom" class="form-control"
                                            placeholder="Entrer PostNom">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">PreNom</label>
                                        <input type="text" name="prenom" class="form-control"
                                            placeholder="Entrer PreNom">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Genre</label>
                                        <select class="form-select" name="sexe">
                                            <option value="M">Masculin</option>
                                            <option value="F">Féminin</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Téléphone</label>
                                        <input type="number" name="telephone" class="form-control"
                                            placeholder="Entrer Téléphone">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Lieu naissance</label>
                                        <input type="text" name="lieu_naiss" class="form-control"
                                            placeholder="Entrer lieu naissance">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Date naissance</label>
                                        <input type="date" name="date_naiss" class="form-control"
                                            placeholder="Entrer date naissance">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Addresse</label>
                                        <input type="text" name="adresse" class="form-control"
                                            placeholder="Entrer adresse">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Nationalite</label>
                                        <input type="text" name="nationalite" class="form-control"
                                            placeholder="Entrer nationalite">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Profession</label>
                                        <input type="text" name="profession" class="form-control"
                                            placeholder="Entrer profession">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Etat_civil</label>
                                        <select class="form-select" name="etat_civil">
                                            <option>Select</option>
                                            <option value="Marié(e)">Marié(e)</option>
                                            <option value="Célibataire">Célibataire</option>
                                            <option value="Divorcé(e)">Divorcé(e)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Conjoint(e) (Optionnel)</label>
                                        <input type="text" name="conjoint" class="form-control"
                                            placeholder="Entrer Conjoint(e)">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">nombre enfants</label>
                                        <input type="number" name="nbr_enfants" class="form-control"
                                            placeholder="Entrer nbr enfants">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Photo</label>
                                        <input type="file" name="photo" class="form-control" id="photo-input"
                                            placeholder="Selectionner photo" accept="image/*">
                                    </div>
                                    <div class="mt-2">
                                        <img id="photo-preview" src="#" alt="Aperçu de la photo"
                                            style="max-width: 150px; max-height: 150px; display: none;">
                                    </div>
                                </div>
                            </div>
                            <!-- Row end -->
                        </div>
                        <div class="card-footer">
                            <div class="d-flex gap-2 justify-content-start">
                                <a href="{{ route('prevenu.index') }}" type="button" class="btn btn-outline-secondary">
                                    Annuler
                                </a>
                                <button type="submit" class="btn btn-success">
                                    Valider
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
