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
                        <h5 class="card-title">Mis à jour du Prevenu</h5>
                    </div>
                    <form action="{{ route('prevenu.update', $prevenu) }}" method="post" enctype="multipart/form-data">
                        @method('PUT')
                        @csrf
                        <div class="card-body">
                            <div class="row gx-3">
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Nom</label>
                                        <input type="text" name="nom" class="form-control" placeholder="Entrer nom"
                                            value="{{ old('nom', $prevenu->nom) }}">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">PostNom</label>
                                        <input type="text" name="post_nom" class="form-control"
                                            placeholder="Entrer PostNom" value="{{ old('post_nom', $prevenu->post_nom) }}">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">PreNom</label>
                                        <input type="text" name="prenom" class="form-control"
                                            placeholder="Entrer PreNom" value="{{ old('prenom', $prevenu->prenom) }}">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Genre</label>
                                        <select class="form-select" name="sexe">
                                            <option value="M"
                                                {{ old('sexe', $prevenu->sexe) == 'M' ? 'selected' : '' }}>Masculin</option>
                                            <option value="F"
                                                {{ old('sexe', $prevenu->sexe) == 'F' ? 'selected' : '' }}>Féminin</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Telephone</label>
                                        <input type="text" name="telephone" class="form-control"
                                            placeholder="Entrer Telephone"
                                            value="{{ old('telephone', $prevenu->telephone) }}">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Lieu naissance</label>
                                        <input type="text" name="lieu_naiss" class="form-control"
                                            placeholder="Entrer lieu naissance"
                                            value="{{ old('lieu_naiss', $prevenu->lieu_naiss) }}">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Date naissance</label>
                                        <input type="date" name="date_naiss" class="form-control"
                                            placeholder="Entrer date naissance"
                                            value="{{ old('date_naiss', $prevenu->date_naiss) }}">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Addresse</label>
                                        <input type="text" name="adresse" class="form-control"
                                            placeholder="Entrer adresse"
                                            value="{{ old('adresse', $prevenu->adresse) }}">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Nationalite</label>
                                        <input type="text" name="nationalite" class="form-control"
                                            placeholder="Entrer nationalite"
                                            value="{{ old('nationalite', $prevenu->nationalite) }}">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Profession</label>
                                        <input type="text" name="profession" class="form-control"
                                            placeholder="Entrer profession"
                                            value="{{ old('profession', $prevenu->profession) }}">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Etat_civil</label>
                                        <select class="form-select" name="etat_civil">
                                            <option
                                                {{ old('etat_civil', $prevenu->etat_civil) == 'Select' ? 'selected' : '' }}>
                                                Select</option>
                                            <option value="Marié(e)"
                                                {{ old('etat_civil', $prevenu->etat_civil) == 'Marié(e)' ? 'selected' : '' }}>
                                                Marié(e)</option>
                                            <option value="Célibataire"
                                                {{ old('etat_civil', $prevenu->etat_civil) == 'Célibataire' ? 'selected' : '' }}>
                                                Célibataire</option>
                                            <option value="Divorcé(e)"
                                                {{ old('etat_civil', $prevenu->etat_civil) == 'Divorcé(e)' ? 'selected' : '' }}>
                                                Divorcé(e)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Conjoint(e) (Optionnel)</label>
                                        <input type="text" name="conjoint" class="form-control"
                                            placeholder="Entrer Conjoint(e)"
                                            value="{{ old('conjoint', $prevenu->conjoint) }}">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">nombre enfants</label>
                                        <input type="number" name="nbr_enfants" class="form-control"
                                            placeholder="Entrer nbr enfants"
                                            value="{{ old('nbr_enfants', $prevenu->nbr_enfants) }}">
                                    </div>
                                </div>

                                <div class="col-lg-4 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Photo</label>
                                        <input type="file" name="photo" class="form-control" id="photo-input"
                                            placeholder="Selectionner photo" accept="image/*">
                                    </div>
                                    <div class="mt-2">
                                        @if ($prevenu->photo)
                                            <img id="photo-preview" src="{{ Storage::url($prevenu->photo) }}"
                                                alt="Photo actuelle du prévenu"
                                                style="max-width: 150px; max-height: 150px;">
                                        @else
                                            <img id="photo-preview" src="{{ asset('assets/images/aucune.jpg') }}"
                                                alt="Aperçu de la photo" style="max-width: 150px; max-height: 150px;">
                                        @endif
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="d-flex gap-2 justify-content-start">
                                <a href="{{ route('prevenu.index') }}" type="button" class="btn btn-outline-secondary">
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
    <script>
        const photoInput = document.getElementById('photo-input');
        const photoPreview = document.getElementById('photo-preview');

        photoInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    photoPreview.src = e.target.result;
                    photoPreview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
@endsection
