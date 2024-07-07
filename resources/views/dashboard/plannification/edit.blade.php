@extends('dashboard.layouts.master')

@section('content')
    <div class="page-content">
        <div class="container-fluid">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Modifier Plannification</h4>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Modifier</h4>
                        </div>
                        <form id="plannificationForm" class="needs-validation" novalidate
                            action="{{ route('plannification.update', $plannification->id) }}" method="post">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <div class="container">
                                    <div class="mb-3">
                                        <label for="nom" class="form-label">Nom</label>
                                        <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                            value="{{ old('nom', $plannification->nom) }}" name="nom" id="nom"
                                            placeholder="Nom de la plannification">
                                        @error('nom')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="date_debut" class="form-label">Date de début</label>
                                        <input type="date" class="form-control @error('date_debut') is-invalid @enderror"
                                            value="{{ old('date_debut', $plannification->date_debut) }}" name="date_debut"
                                            id="date_debut">
                                        @error('date_debut')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="date_fin" class="form-label">Date de fin</label>
                                        <input type="date" class="form-control @error('date_fin') is-invalid @enderror"
                                            value="{{ old('date_fin', $plannification->date_fin) }}" name="date_fin"
                                            id="date_fin">
                                        @error('date_fin')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="formation_id" class="form-label">Formation</label>
                                        <select class="form-control @error('formation_id') is-invalid @enderror"
                                            name="formation_id" id="formation_id">
                                            <option value="">Sélectionner une formation</option>
                                            @foreach ($formations as $formation)
                                                <option value="{{ $formation->id }}"
                                                    {{ old('formation_id', $plannification->formation_id) == $formation->id ? 'selected' : '' }}>
                                                    {{ $formation->nom }}</option>
                                            @endforeach
                                        </select>
                                        @error('formation_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div> <!-- end container -->
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                            </div>
                        </form> <!-- end form -->
                    </div>
                </div>
                <div class="col-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Liste des Plannifications de la formation <span id="card-title"></span>
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>N°</th>
                                            <th>Nom</th>
                                            <th>Date de début</th>
                                            <th>Date de fin</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="plannification-list">
                                        <!-- Les plannifications seront chargées ici via AJAX -->
                                    </tbody>
                                </table>
                            </div> <!-- end table-responsive-->
                        </div>
                    </div>
                    <!-- end card -->
                </div> <!-- end col -->
            </div>

        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->
@endsection

@section('scripts')
    <script>
         function verification(plannifications, date_debut, date_fin) {
                let hasConflict = false;
                let formationConflict = false;

                // Vérification des conflits de dates
                for (let i = 0; i < plannifications.length; i++) {
                    let plannification = plannifications[i];

                    // Vérifier si les dates de plannification sont en dans de la période de formation
                    if ((date_debut < formationDates.date_debut && date_fin < formationDates.date_fin)) {
                        formationConflict = true;
                        break;
                    } else if (new Date(date_debut).getTime() === new Date(plannification.date_debut).getTime() &&
                        new Date(date_fin).getTime() === new Date(plannification.date_fin).getTime()) {
                        hasConflict = true;
                        break;
                    }
                }

                // Afficher les messages d'alerte appropriés en fonction des erreurs détectées
                if (formationConflict) {
                    $('#alert').removeClass('d-none').addClass(['alert-danger', 'd-flex']).text(
                        'Les dates de plannification ne sont pas entre les dates de début et de fin de la formation.'
                    );
                    setTimeout(function() {
                        setTimeout(function() {
                            $('#alert').removeClass('d-flex').addClass(
                                'd-none')
                        }, 500);
                    }, 2000);

                } else if (hasConflict) {
                    $('#alert').removeClass('d-none').addClass(['alert-danger', 'd-flex']).text(
                        'Les dates de plannification entrent en conflit avec une plannification existante.'
                    );
                    setTimeout(function() {
                        setTimeout(function() {
                            $('#alert').removeClass('d-flex').addClass(
                                'd-none')
                        }, 500);
                    }, 2000);
                }

                return !formationConflict && !hasConflict;
            }

            $('#plannificationForm').on('submit', function(e) {
                e.preventDefault();
                
            });
    </script>
@endsection
