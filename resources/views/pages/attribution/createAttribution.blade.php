@extends('dashBoard.master.master')
@section('contenu')
    <div class="app-hero-header mb-4">
        <div class="d-flex align-items-center mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <i class="bi bi-house lh-1"></i>
                    <a href="{{ route('dashBoard.index') }}" class="text-decoration-none">Acceuil</a>
                </li>
                <li class="breadcrumb-item">Attribution</li>
                <li class="breadcrumb-item" aria-current="page">
                    Nouvelle
                </li>
            </ol>
        </div>
    </div>
    <div class="app-body">
        <div class="row gx-3">
            <div class="col-xxl-12">
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="card-title">Attribuer</h5>
                    </div>
                    <form action="{{ route('attribution.create') }}" method="post">
                        @csrf
                        <div class="card-body">
                            <!-- Row start -->
                            <div class="row gx-3">
                                <div class="col-lg-5 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Noms prevenu</label>
                                        <div class="d-flex align-items-end gap-2">
                                            <select class="form-select" name="num_prev">
                                                <option value="">Sélectionner</option>
                                                @foreach ($prevenus as $prevenu)
                                                    <option value="{{ $prevenu->num_prev }}">
                                                        {{ $prevenu->nom }} {{ $prevenu->post_nom }} {{ $prevenu->prenom }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <a class="btn btn-outline-info"
                                                href="{{ route('new.prevenu') }}" role="button"><i
                                                    class="bi bi-plus-square"></i></a>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-lg-5 col-sm-4 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">NOms OMP</label>
                                        <div class="d-flex align-items-end gap-2">
                                            <select class="form-select" name="matricule">
                                                <option value="">Sélectionner</option>
                                                @foreach ($omp as $omps)
                                                    <option value="{{ $omps->matricule }}">
                                                        {{ $omps->nom }} {{ $omps->post_nom }} {{ $omps->prenom }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <a class="btn btn-outline-info"
                                                href="{{ route('new.omp') }}" role="button"><i
                                                    class="bi bi-plus-square"></i></a>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <!-- Row end -->
                        </div>
                        <div class="card-footer">
                            <div class="d-flex gap-2 justify-content-start">
                                <a href="{{ route('attribution.index') }}" type="button" class="btn btn-outline-secondary">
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
