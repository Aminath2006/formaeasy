@extends('dashboard.layouts.master')

@section('title', 'Liste de Présences')

@section('content')
    <div class="page-content">
        <div class="container-fluid">
            @if (session('success') || session('error'))
                <div class="alert @if (session('success')) alert-success @elseif (session('error')) alert-danger @endif alert-dismissible fade show"
                    role="alert">
                    <i class="mdi mdi-check-all me-2"></i>
                    {{ session('success') ?? session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Présences</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Présences</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <div class="row">
                    <!-- Module de Formation -->
                    <div class="col-md-4">
                        <label for="formation">Formation</label>
                        <select name="formation" id="formation" class="form-select">
                            <option value="" selected>Veuillez choisir une formation</option>
                            @forelse ($formations as $formation)
                                <option value="{{ $formation->id }}">{{ $formation->nom }}</option>
                            @empty
                                <option value="">Aucune formation ajouté</option>
                            @endforelse
                        </select>
                    </div>
                    <!-- Module -->
                    <div class="col-md-4">
                        <label for="module">Module</label>
                        <select name="module" id="module" class="form-select">
                            <option value="">Tous les modules</option>
                        </select>
                    </div>
                    <!-- Cours -->
                    <div class="col-md-4">
                        <label for="cours">Cours</label>
                        <select name="cours" id="cours" class="form-select">
                            <option value="">Tous les cours</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="statut">Statut</label>
                        <select name="statut" id="statut" class="form-select">
                            <option value="">Tous les statuts</option>
                            <option value="1">Présent</option>
                            <option value="0">Absent</option>
                        </select>
                    </div>


                    <!-- Date de Présence -->
                    <div class="col-md-4">
                        <label for="date">Date</label>
                        <input type="date" name="date" id="date" class="form-control">
                    </div>
                    <!-- Personnel/Professeur -->
                    <div class="col-md-4">
                        <label for="personnel">Personnel/Professeur</label>
                        <select name="personnel" id="personnel" class="form-select">
                            <option value="">Tous les personnels</option>
                            @forelse ($personnels as $personnel)
                                <option value="{{ $personnel->id }}">{{ $personnel->nom }} {{ $personnel->prenom }}
                                </option>
                            @empty
                                <option value="">Aucun personnel ajouté</option>
                            @endforelse
                        </select>
                    </div>

                    <div class="col-md-3 my-3">
                        <input type="checkbox" name="autorisation" class="form-check-input" id="autorisation">
                        <label for="autorisation" class="form-check-label">Effectuer un filtrage par période</label>
                    </div>
                </div>
                <!-- Période -->
                <div class="row d-none my-2" id="periode">
                    <div class="col-md-5">
                        <label for="start_date">Date de Début</label>
                        <input type="date" name="start_date" id="start_date" class="form-control">
                    </div>
                    <div class="col-md-5 mx-5">
                        <label for="end_date">Date de Fin</label>
                        <input type="date" name="end_date" id="end_date" class="form-control">
                    </div>
                    <div class="col-md">
                        <br>
                        <button type="submit" class="btn btn-primary my-2"><strong><i
                                    class="bx bx-filter-alt me-2"></i>Filtrer</strong></button>
                    </div>
                </div>


            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md">
                                <h4 class="card-title">Liste de présences</h4>
                            </div>
                            <div class="col-md">
                                <input type="text" id="search" class="form-control"
                                    placeholder="Taper pour rechercher un étudiant" onfocus="this.value='' ">
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom complet</th>
                                        <th>Sexe</th>
                                        <th>Date</th>
                                        <th>Présent</th>
                                    </tr>
                                </thead>
                                <tbody id="listepresence">
                                    <!-- Les étudiants seront injectés ici via AJAX -->
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div> <!-- container-fluid -->
@endsection



@section('scripts')
    <script>
        $(document).ready(function() {

            function filterPresences() {
                var formation = $('#formation').val();
                var module = $('#module').val();
                var cours = $('#cours').val();
                var statut = $('#statut').val();
                var date = $('#date').val();
                var personnel = $('#personnel').val(); 
                var start_date = $('#start_date').val();
                var end_date = $('#end_date').val();

                $.ajax({
                    url: "{{ route('presences.index') }}",
                    type: "GET",
                    data: {
                        formation: formation,
                        module: module,
                        cours: cours,
                        statut: statut,
                        date: date,
                        personnel: personnel, 
                        start_date: start_date,
                        end_date: end_date
                    },
                    success: function(data) {
                        // Update the presence list with the filtered data
                        $('#presence-list').html(data);
                    },
                    error: function(xhr, status, error) {
                        console.error('Erreur lors du filtrage des présences:', error);
                    }
                });
            }

            $('#autorisation').change(function() {
                if ($(this).is(':checked')) {
                    $('#periode').removeClass('d-none').slideDown();
                } else {
                    $('#periode').slideUp(function() {
                        $(this).addClass('d-none');
                    });
                }
            });

            // Filtrage par formation
            $('#formation').change(function() {
                var formationId = $(this).val();
                if (formationId) {
                    $.ajax({
                        url: "{{ route('formation-get') }}",
                        type: "GET",
                        data: {
                            formation_id: formationId
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#module').empty();
                                $('#module').append(
                                    '<option value="">Filtrer par module</option>');
                                $.each(response.modules, function(key, module) {
                                    $('#module').append('<option value="' + module.id +
                                        '">' + module.nom + '</option>');
                                });
                            } else {
                                $('#module').empty();
                                $('#module').append(
                                    '<option value="">Aucun module pour cette formation</option>'
                                    );
                            }
                        }
                    });
                }
            })

            $('body').on('change', '#module', function() {
                var moduleId = $(this).val();
                if (moduleId) {
                    $.ajax({
                        url: "{{ route('module-get') }}",
                        type: "GET",
                        data: {
                            module_id: moduleId
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#cours').empty();
                                $('#cours').append(
                                    '<option value="">Filtrer par cours</option>');
                                $.each(response.cours, function(key, cour) {
                                    $('#cours').append('<option value="' + cour.id +
                                        '">' + cour.nom + '</option>');
                                });
                            } else {
                                $('#cours').empty();
                                $('#cours').append(
                                    '<option value="">Aucun cours pour cette module</option>'
                                    );
                            }
                        }
                    });
                }
            })

            // Filtrage instantané
            $('#formation, #module, #cours, #personnels_id, #date, #statut').change(function() {
                fetchPresences();
            });

            // Filtrage par période avec bouton
            $('#filter-period').click(function() {
                fetchPresences();
            });

        });
    </script>
@endsection
