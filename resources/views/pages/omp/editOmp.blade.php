@extends('dashBoard.master.master')
@section('contenu')
    <div class="app-hero-header mb-4">
        <div class="d-flex align-items-center mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <i class="bi bi-house lh-1"></i>
                    <a href="{{ route('dashBoard.index') }}" class="text-decoration-none">Acceuil</a>
                </li>
                <li class="breadcrumb-item">Grade</li>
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
                        <h5 class="card-title">Modifier le Grade</h5>
                    </div>
                    <form action="{{ route('omp.update', $omp) }}" method="post">
                        @csrf
                        @method('PUT') <!-- Directive pour utiliser la méthode PUT -->
                        <div class="card-body">
                            <!-- Row start -->
                            <div class="row gx-3">
                                <div class="col-lg-5 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Nom</label>
                                        <input type="text" name="nom" class="form-control" placeholder="Entrer nom"
                                            value="{{ old('nom', $omp->nom) }}">
                                        @error('nom')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-5 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">PostNom</label>
                                        <input type="text" name="post_nom" class="form-control"
                                            placeholder="Entrer PostNom" value="{{ old('post_nom', $omp->post_nom) }}">
                                        @error('post_nom')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-5 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">PreNom</label>
                                        <input type="text" name="prenom" class="form-control"
                                            placeholder="Entrer PreNom" value="{{ old('prenom', $omp->prenom) }}">
                                        @error('prenom')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-5 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Genre</label>
                                        <select class="form-select" name="sexe">
                                            <option>Sélectionner</option>
                                            <option value="M" {{ old('sexe', $omp->sexe) == 'M' ? 'selected' : '' }}>
                                                Masculin</option>
                                            <option value="F" {{ old('sexe', $omp->sexe) == 'F' ? 'selected' : '' }}>
                                                Féminin</option>
                                        </select>
                                        @error('sexe')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-5 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Téléphone</label>
                                        <input type="number" name="telephone" class="form-control"
                                            placeholder="Entrer Téléphone" value="{{ old('telephone', $omp->telephone) }}">
                                        @error('telephone')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-5 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Grade</label>
                                        <div class="d-flex align-items-end gap-2">
                                            <select class="form-select" name="code_grade">
                                                <option value="">Sélectionner</option>
                                                @foreach ($grades as $grade)
                                                    <option value="{{ $grade->code_grade }}"
                                                        {{ old('code_grade', $omp->code_grade) == $grade->code_grade ? 'selected' : '' }}>
                                                        {{ $grade->description }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('code_grade')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="d-flex gap-2 justify-content-start">
                                <a href="{{ route('omp.index') }}" type="button" class="btn btn-outline-secondary">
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
