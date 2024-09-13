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
                    <!-- Formation -->
                    <div class="col-md-4">
                        <label for="formation">Formation</label>
                        <select name="formation" id="formation" class="form-select">
                            <option value="" selected>Veuillez choisir une formation</option>
                            @forelse ($formations as $formation)
                                <option value="{{ $formation->id }}">{{ $formation->nom }}</option>
                            @empty
                                <option value="">Aucune formation ajoutée</option>
                            @endforelse
                        </select>
                    </div>
                    <!-- Module -->
                    <div class="col-md-4">
                        <label for="module">Module</label>
                        <select name="module" id="module" class="form-select">
                            <option value="">Veuillez choisir une formation</option>
                        </select>
                    </div>
                    <!-- Cours -->
                    <div class="col-md-4">
                        <label for="cours">Cours</label>
                        <select name="cours" id="cours" class="form-select">
                            <option value="">Veuillez choisir un module</option>
                        </select>
                    </div>
                    <!-- Statut -->
                    <div class="col-md-4">
                        <label for="statut">Statut</label>
                        <select name="statut" id="statut" class="form-select">
                            <option value="all">Tous les statuts</option>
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
                            <option value="all">Tous les personnels</option>
                            @forelse ($personnels as $personnel)
                                <option value="{{ $personnel->id }}">{{ $personnel->nom }} {{ $personnel->prenom }}
                                </option>
                            @empty
                                <option value="">Aucun personnel ajouté</option>
                            @endforelse
                        </select>
                    </div>

                    <div class="col-md-3 my-2">
                        <input type="checkbox" name="autorisation" class="form-check-input" id="autorisation">
                        <label for="autorisation" class="form-check-label">Effectuer un filtrage par période</label>
                    </div>
                </div>
                <!-- Période -->
                <div class="row d-none" id="periode">
                    <div class="col-md-6">
                        <label for="start_date">Date de Début</label>
                        <input type="date" name="start_date" id="start_date" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label for="end_date">Date de Fin</label>
                        <input type="date" name="end_date" id="end_date" class="form-control">
                    </div>
                </div>
                <div class="filter col-md d-none justify-content-end my-1">
                    <button id="filter" class="btn btn-primary"><strong><i
                                class="bx bx-filter-alt me-2"></i>Filtrer</strong></button>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <h4 class="card-title">Liste de présences</h4>
                        </div>
                        <div class="card-body">

                            <div class="table-responsive">
                                <div class="col-md d-none justify-content-end my-2" id="search-box">
                                    <form id="search-form">
                                        <div class="input-group">
                                            <input type="text" name="search" id="search" class="form-control"
                                                placeholder="Rechercher un étudiant">
                                            <button class="btn btn-primary" type="submit">
                                                <i class="bx bx-search-alt align-middle"></i>
                                            </button>
                                        </div>
                                    </form>
                                    <button id="download" class="btn btn-light mx-2">
                                        <i class="bi bi-file-earmark-pdf-fill"></i>Exporter
                                    </button>
                                </div>
                                <table class="table table-bordered align-middle mb-0" id="presence-table">
                                    <thead>
                                        <tr>
                                            <th>N°</th>
                                            <th>Formation</th>
                                            <th>Module</th>
                                            <th>Cours</th>
                                            <th>Etudiant</th>
                                            <th>Sexe</th>
                                            <th>Date</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody id="listepresence">
                                        <!-- Les étudiants seront injectés ici via AJAX -->
                                        <tr>
                                            <td colspan="8" class="text-center">
                                                Aucune donnée disponible
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <input type="hidden" name="formation_hidden" id="formation_hidden">
    @endsection

    @section('scripts')
        <script>
            $(document).ready(function() {

                var search;

                // Filtrer les lignes du tableau à chaque frappe dans le champ de recherche
                $('#search-form').on('submit', function(e) {
                    e.preventDefault();
                    fetchPresences();
                });

                $('#download').on('click', function(e) {
                    e.preventDefault();

                    // Récupération des valeurs des champs du formulaire
                    var formation = $('#formation').val();
                    var module = $('#module').val();
                    var cours = $('#cours').val();
                    var statut = $('#statut').val();
                    var date = $('#date').val();
                    var personnel = $('#personnel').val();
                    var start_date = $('#start_date').val();
                    var end_date = $('#end_date').val();
                    var etudiant = search;
                    // Création d'un formulaire dynamique
                    var form = $('<form>', {
                        'action': "{{ route('download.presence.pdf') }}", // URL de votre fonction
                        'method': 'GET'
                    });

                    // Ajout du token CSRF
                    form.append($('<input>', {
                        'type': 'hidden',
                        'name': '_token',
                        'value': "{{ csrf_token() }}"
                    }));

                    // Ajout des champs de données
                    form.append($('<input>', {
                        'type': 'hidden',
                        'name': 'formation',
                        'value': formation
                    }));
                    form.append($('<input>', {
                        'type': 'hidden',
                        'name': 'module',
                        'value': module
                    }));
                    form.append($('<input>', {
                        'type': 'hidden',
                        'name': 'cours',
                        'value': cours
                    }));
                    form.append($('<input>', {
                        'type': 'hidden',
                        'name': 'statut',
                        'value': statut
                    }));
                    form.append($('<input>', {
                        'type': 'hidden',
                        'name': 'date',
                        'value': date
                    }));
                    form.append($('<input>', {
                        'type': 'hidden',
                        'name': 'personnel',
                        'value': personnel
                    }));
                    form.append($('<input>', {
                        'type': 'hidden',
                        'name': 'start_date',
                        'value': start_date
                    }));
                    form.append($('<input>', {
                        'type': 'hidden',
                        'name': 'end_date',
                        'value': end_date
                    }));
                    form.append($('<input>', {
                        'type': 'hidden',
                        'name': 'etudiant',
                        'value': etudiant
                    }));

                    // Ajout du formulaire au corps du document et soumission
                    form.appendTo('body').submit();
                });

                $('#autorisation').change(function() {
                    if ($(this).is(':checked')) {
                        $('#periode').removeClass('d-none').slideDown();
                    } else {
                        $('#periode').slideUp(function() {
                            $(this).addClass('d-none');
                            $('#start_date').val('');
                            $('#end_date').val('');
                        });
                    }
                });

                $('#formation').change(function() {
                    $('.filter').removeClass('d-none').addClass('d-flex');
                    var formationId = $(this).val();
                    $('#formation_hidden').val(formationId);
                    if (formationId) {
                        $.ajax({
                            url: "{{ route('formation-get') }}",
                            type: "GET",
                            data: {
                                formation_id: formationId
                            },
                            success: function(response) {
                                if (response.success) {
                                    $('#module').empty().append(
                                        '<option value="all">Tous les modules</option>');
                                    $('#cours').empty().append(
                                        '<option value="all">Tous les modules</option>');
                                    $.each(response.modules, function(key, module) {
                                        $('#module').append('<option value="' + module.id +
                                            '">' + module.nom + '</option>');
                                    });
                                } else {
                                    $('#module').empty().append(
                                        '<option value="">Aucun module pour cette formation</option>'
                                    );
                                }
                            }
                        });
                    }
                });

                $('#module').change(function() {
                    var moduleId = $(this).val();
                    var formationId = $('#formation_hidden').val();
                    if (moduleId) {
                        $.ajax({
                            url: "{{ route('module-get') }}",
                            type: "GET",
                            data: {
                                formation_id: formationId,
                                module_id: moduleId
                            },
                            success: function(response) {
                                if (response.success) {
                                    $('#cours').empty().append(
                                        '<option value="">Filtrer par cours</option>');
                                    $.each(response.cours, function(key, cours) {
                                        $('#cours').append('<option value="' + cours.id +
                                            '">' + cours.nom + '</option>');
                                    });
                                } else {
                                    $('#cours').empty().append(
                                        '<option value="">Aucun cours pour ce module</option>');
                                }
                            }
                        });
                    }
                });

                function fetchPresences(url = "{{ route('filter-presences') }}") {
                    var formation = $('#formation').val();
                    var module = $('#module').val();
                    var cours = $('#cours').val();
                    var statut = $('#statut').val();
                    var date = $('#date').val();
                    var personnel = $('#personnel').val();
                    var start_date = $('#start_date').val();
                    var end_date = $('#end_date').val();
                    var etudiant = $('#search').val();
                    search = etudiant;

                    if (!formation ) {
                        $('#search-box').addClass('d-none');
                        showNotification('error', 'Erreur', 'Veuillez choisir une formation');
                        $('#module').empty().append(
                            '<option value="">Aucune formation selectionnée</option>');
                        $('#cours').empty().append(
                            '<option value="">Aucune formation selectionnée</option>');
                        return;
                    } else {
                        $('#listepresence').empty();
                        $.ajax({
                            url: url,
                            type: "POST",
                            data: {
                                _token: "{{ csrf_token() }}",
                                formation: formation,
                                module: module,
                                cours: cours,
                                statut: statut,
                                date: date,
                                personnel: personnel,
                                start_date: start_date,
                                end_date: end_date,
                                etudiant: etudiant
                            },
                            success: function(response) {
                                $('#listepresence').html(response.html);
                                $('#search').val('');
                                if (response.success) {
                                    $('#search-box').removeClass('d-none').addClass('d-flex');
                                }
                                bindPaginationLinks();
                            },
                            error: function(xhr, status, error) {
                                console.error('Erreur lors du filtrage des présences:', error);
                            }
                        });
                    }
                }

                function bindPaginationLinks() {
                    $('#listepresence').on('click', '.pagination a', function(e) {
                        e.preventDefault();
                        var url = $(this).attr('href');
                        fetchPresences(url);
                    });
                }

                $('#filter').click(function() {
                    fetchPresences();
                });

                bindPaginationLinks(); // Initial call to bind the pagination links
            });
        </script>
    @endsection
