@extends('dashboard.layouts.master')

@section('title', 'Détails de l\'Personnel')

@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Détails du personnel</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('personnels.index') }}">personnels</a></li>
                                <li class="breadcrumb-item active">Détails du personnel</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row d-flex justify-content-between">
                <div class="col-3">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Photo de profile</h4>
                        </div>
                        <div class="card-body d-flex justify-content-between">
                            <div class="img-responsive overflow-auto w-auto" style="max-width: 81%; margin:auto">
                                <img src="{{ asset('storage/enseignants/' . $personnel->photo) }}" alt="Image du personnel"
                                    class="img-fluid">
                            </div>
                        </div>
                    </div>
                    <!-- end card -->
                </div>
                <div class="col-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Information personnelle</h4>
                        </div>
                        <div class="card-body">
                            <div class="">
                                <div class="row mb-2">
                                    <div class=""><strong>Nom: </strong> {{ $personnel->nom }} </div>
                                </div>
                                <div class="row mb-2">
                                    <div class=""><strong>Prénom:</strong> {{ $personnel->prenom }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class=""><strong>Sexe:</strong>
                                        {{ $personnel->sexe == 'M' ? 'Masculin' : 'Féminin' }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class=""><strong>Téléphone:</strong> {{ $personnel->phone }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class=""><strong>Adresse:</strong> {{ $personnel->adresse }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-5">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Cours actuels</h4>
                        </div>
                        <div class="card-body d-flex flex-row overflow-auto">
                            @if ($groupedInfos->isEmpty())
                                <p>Aucune information trouvée pour ce personnel.</p>
                            @else
                                @foreach ($groupedInfos as $formationNom => $modules)
                                    <div class="mb-2 mx-2">
                                        <div class="mb-3">
                                            <h5>Formation: {{ $formationNom }}</h5>
                                        </div>
                                        @foreach ($modules as $moduleNom => $cours)
                                            <div class="mb-3">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div class="mx-2">
                                                        <h6>Module: {{ $moduleNom }}</h6>
                                                    </div>
                                                    <button type="button" class="btn btn-info btn-sm"
                                                        title="Voir les cours" data-bs-toggle="modal"
                                                        data-bs-target="#coursModal" data-formation="{{ $formationNom }}"
                                                        data-module="{{ $moduleNom }}"
                                                        data-cours="{{ json_encode($cours) }}">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            @endif

                            <!-- Modal Unique -->
                            <div class="modal fade" id="coursModal" tabindex="-1" aria-labelledby="modalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog modal-md modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="modalLabel">Cours</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div id="modalBodyContent">
                                                <!-- Contenu dynamique sera ajouté ici -->
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Fermer</button>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>

                    </div>
                </div>
            </div> <!-- end row -->

            <div class="col-6 mb-3">
                <div class="row">
                    <div class="col-5">
                        <select name="formation" class="form-select" id="formation">
                            <option value="">Choisir une formation</option>
                            @foreach ($formations as $formation)
                                <option value="{{ $formation->id }}">{{ $formation->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-5">
                        <select name="module" class="form-select" id="moduleName">
                            <option value="">Choisir un module</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row d-flex justify-content-between">
                <div class="col-7">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Liste des cours</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>N°</th>
                                            <th>Nom</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="Cour-list">
                                        <!-- Modules will be loaded here dynamically -->
                                        <tr>
                                            <td colspan="3" class="text-center">
                                                Aucune donnée disponible
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div> <!-- end table-responsive -->
                        </div>
                    </div>
                </div>
                <div class="col-5">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Cours affectés <span id="module-name"></span></h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>N°</th>
                                            <th>Cours</th>
                                        </tr>
                                    </thead>
                                    <tbody id="cours-list">
                                        <!-- Cours ajoutés seront chargés ici dynamiquement -->
                                        <tr>
                                            <td colspan="2" class="text-center">
                                                Aucune donnée disponible
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div> <!-- end table-responsive -->
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- container-fluid -->
    </div> <!-- page-content -->
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('#coursModal').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget); // Bouton qui a déclenché le modal
                var formationNom = button.data('formation');
                var moduleNom = button.data('module');
                var cours = button.data('cours'); // Données des cours en JSON

                // Mettre à jour le titre du modal
                var modalTitle = 'Cours pour Formation: ' + formationNom + ' - Module: ' + moduleNom;
                $(this).find('.modal-title').text(modalTitle);

                // Générer le contenu HTML pour les cours
                var modalBodyContent = '<ul class="list-unstyled">';
                cours.forEach(function(cours) {
                    modalBodyContent += '<li class="mb-2"><span class="badge bg-info me-1">' + cours
                        .cours_nom + '</span></li>';
                });
                modalBodyContent += '</ul>';

                // Mettre à jour le contenu du modal
                $(this).find('#modalBodyContent').html(modalBodyContent);
            });
        });

        $(document).ready(function() {
            // Changement de la formation sélectionnée
            $('#formation').change(function() {
                var formation_id = $(this).val();
                if (formation_id) {
                    $.ajax({
                        url: "{{ route('get-modules-for-personnel', ':formation_id') }}".replace(
                            ':formation_id', formation_id),
                        type: "GET",
                        dataType: "json",
                        success: function(response) {
                            $('#moduleName').empty();
                            $('#moduleName').append(
                                '<option value="">Choisir un module</option>');
                            $.each(response.modules, function(key, module) {
                                $('#moduleName').append('<option value="' + module.id +
                                    '">' + module.nom + '</option>');
                            });
                            $('#cours-list').empty();
                            $('#cours-list').append(
                                '<tr><td colspan="3" class="text-center">Aucune module selectionnée</td></tr>'
                            );
                            $('#Cour-list').empty();
                            $('#Cour-list').append(
                                '<tr><td colspan="3" class="text-center">Aucune module selectionnée</td></tr>'
                            );
                        },
                        error: function(xhr, status, error) {
                            console.error('Erreur lors de la récupération des modules:', error);
                        }
                    });
                } else {
                    $('#moduleName').empty();
                    $('#moduleName').append('<option value="">Veuillez choisir une formation</option>');
                    $('#cours-list').empty();
                    $('#cours-list').append(
                        '<tr><td colspan="3" class="text-center">Aucune formation selectionnée</td></tr>'
                    );
                    $('#Cour-list').empty();
                    $('#Cour-list').append(
                        '<tr><td colspan="3" class="text-center">Aucune formation selectionnée</td></tr>'
                    );
                }
            });

            // Fonction pour obtenir les cours par module pour un personnel
            function getCoursByModuleforPersonnel(formationId, moduleId, personnelId) {
                $.ajax({
                    type: 'POST',
                    url: "{{ route('get-cours-add-by-modules-for-personnel') }}",
                    data: {
                        moduleId: moduleId,
                        formationId: formationId,
                        personnelId: personnelId,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#cours-list').empty();
                            $('#cours-list').append(response.html);
                        } else {
                            $('#cours-list').empty();
                            $('#cours-list').append('<tr><td colspan="3" class="text-center">' +
                                response.message + '</td></tr>');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Erreur lors de la récupération des cours:', error);
                    }
                });
            }


            // Changement du module sélectionné
            $('#moduleName').change(function() {
                var module_id = $(this).val();
                var formation_id = $('#formation').val();
                var personnel_id = "{{ $personnel->id }}";

                if (module_id && formation_id && personnel_id) {
                    $.ajax({
                        url: "{{ route('get-cours-by-modules-for-personnel') }}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            formationId: formation_id,
                            moduleId: module_id,
                            personnelId: personnel_id
                        },
                        dataType: "json",
                        success: function(response) {
                            if (response.success) {
                                $('#Cour-list').empty();
                                $('#Cour-list').append(response.html);
                            } else {
                                $('#Cour-list').empty();
                                $('#Cour-list').append(
                                    '<tr><td colspan="3" class="text-center">' + response
                                    .message + '</td></tr>'
                                );
                            }
                            getCoursByModuleforPersonnel(formation_id, module_id, personnel_id);
                        },
                        error: function(xhr, status, error) {
                            console.error('Erreur lors de la sélection des cours:', error);
                        }
                    });
                } else {
                    $('#cours-list').empty();
                    $('#cours-list').append(
                        '<tr><td colspan="3" class="text-center">Aucune module selectionné</td></tr>'
                    );
                    $('#Cour-list').empty();
                    $('#Cour-list').append(
                        '<tr><td colspan="3" class="text-center">Aucune module selectionné</td></tr>'
                    );
                }
            });

            function updateButtonState(coursId, action) {
                if (action === 'add') {
                    $(`#ligne1${coursId}`).addClass('hiddenElement');
                    $(`#ligne${coursId}`).removeClass('hiddenElement');
                } else {
                    $(`#ligne1${coursId}`).removeClass('hiddenElement');
                    $(`#ligne${coursId}`).addClass('hiddenElement');
                }
            }
            // Fonction pour ajouter ou supprimer un cours pour un personnel
            function updateCoursForPersonnel(coursId, formationId, personnelId, moduleId, action) {
                $.ajax({
                    url: "{{ route('add-cours-by-modules-for-personnel') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        coursId: coursId,
                        formationId: formationId,
                        personnelId: personnelId,
                        moduleId: moduleId
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.success) {
                            // Mettre à jour l'interface utilisateur en fonction de l'action effectuée
                            updateButtonState(coursId, action)
                            // Afficher un message de succès

                            showNotification('success', 'Succès', response.message);

                        } else {
                            // Afficher un message d'erreur si la requête échoue
                            showNotification('error', 'Attention', response.message);

                        }
                        getCoursByModuleforPersonnel(formationId, moduleId, personnelId);
                    },
                    error: function(xhr, status, error) {
                        // Afficher un message d'erreur en cas d'erreur AJAX
                        showNotification('error', 'Erreur',
                            "Une erreur s'est produite. Veuillez réessayer.");

                    }
                });
            }

            // Événement de clic sur un cours sélectionné
            $('body').on('click', '.selectedcours', function() {
                var coursId = $(this).data('cours');
                var formationId = $('#formation').val();
                var personnelId = "{{ $personnel->id }}";
                var moduleId = $('#moduleName').val();

                if (coursId && formationId && personnelId && moduleId) {
                    var action = $(this).hasClass('btn-primary') ? 'add' : 'remove';
                    updateCoursForPersonnel(coursId, formationId, personnelId, moduleId, action);
                }
            });

        });
    </script>
@endsection
