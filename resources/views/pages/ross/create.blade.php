@extends('dashBoard.master.master')

@section('contenu')
    <div class="app-hero-header mb-4">
        <div class="d-flex align-items-center mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <i class="bi bi-house lh-1"></i>
                    <a href="{{ route('dashBoard.index') }}" class="text-decoration-none">Accueil</a>
                </li>
                <li class="breadcrumb-item">Registre objets saisis</li>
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
                        <h5 class="card-title">Enregistrer un nouvel enregistrement ROSS</h5>
                    </div>
                    <form action="{{ route('ross.store') }}" method="post">
                        @csrf
                        <div class="card-body">
                            <div class="row gx-3">
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="num_rmp" class="form-label">N° RMP</label>
                                        <select class="form-select" id="num_rmp" name="num_rmp" required>
                                            <option value="">Sélectionner un RMP</option>
                                            @foreach ($rmps as $rmp)
                                                <option value="{{ $rmp->num_rmp }}">
                                                    RMP N° {{ $rmp->num_rmp }}
                                                </option>
                                            @endforeach
                                        </select>

                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="code_objet" class="form-label">Code Objet Saisi</label>
                                        <div class="d-flex align-items-end gap-2">
                                            <select class="form-select" id="code_objet" name="code_objet" required>
                                                <option value="">Sélectionner un objet saisi</option>
                                                @foreach ($objets as $objet)
                                                    <option value="{{ $objet->code_objet }}">
                                                        {{ $objet->nature }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <a class="btn btn-outline-info" data-bs-toggle="modal"
                                                href="#exampleModalToggle" role="button"><i
                                                    class="bi bi-plus-square"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="quantite" class="form-label">Quantité</label>
                                        <input type="number" class="form-control" id="quantite" name="quantite"
                                            placeholder="Entrer la quantité">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="nom_proprietaire" class="form-label">Nom du propriétaire</label>
                                        <input type="text" class="form-control" id="nom_proprietaire"
                                            name="nom_proprietaire" placeholder="Entrer le nom du propriétaire">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="date_entree" class="form-label">Date d'entrée</label>
                                        <input type="date" class="form-control" id="date_entree" name="date_entree">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="lieu_de_garde" class="form-label">Lieu de garde</label>
                                        <input type="text" class="form-control" id="lieu_de_garde" name="lieu_de_garde"
                                            placeholder="Entrer le lieu de garde">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="destinataire" class="form-label">Destinataire</label>
                                        <input type="text" class="form-control" id="destinataire" name="destinataire"
                                            placeholder="Entrer le destinataire">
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
                                <a href="{{ route('ross.index') }}" type="button" class="btn btn-outline-secondary">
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
    <div class="modal fade" id="exampleModalToggle" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
        tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalToggleLabel">
                        AJouter l'objet saisi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('objet.store') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="input1" class="form-label">Nature</label>
                            <input type="text" class="form-control" id="input1" name="nature"
                                placeholder="Entrez la nature" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Succès !',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 3000 // La boîte se ferme après 3 secondes
            });
        </script>
    @endif
@endsection
