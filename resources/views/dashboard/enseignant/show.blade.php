@extends('dashboard.layouts.master')

@section('title', 'Détails de l\'Enseignant')

@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Détails de l'Enseignant</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('enseignants.index') }}">Enseignants</a></li>
                                <li class="breadcrumb-item active">Détails de l'Enseignant</li>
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
                            <h4 class="card-title">photo de profile</h4>
                        </div>
                        <div class="card-body">
                            <div class="d-flex ">
                                <div class="">
                                    <div class="img-responsive" style="width: 300px">
                                        <img src="{{ asset('storage/enseignants/' . $enseignant->photo) }}"
                                            alt="Image de l'enseignant" class="img-fluid">
                                    </div>
                                </div>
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
                                    <div class=""><strong>Nom: </strong> {{ $enseignant->nom }} </div>
                                </div>
                                <div class="row mb-2">
                                    <div class=""><strong>Prénom:</strong> {{ $enseignant->prenom }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class=""><strong>Sexe:</strong>
                                        {{ $enseignant->sexe == 'M' ? 'Masculin' : 'Féminin' }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class=""><strong>Email:</strong> {{ $enseignant->email }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class=""><strong>Téléphone:</strong> {{ $enseignant->telephone }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class=""><strong>Adresse:</strong> {{ $enseignant->adresse }}</div>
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
                        <div class="card-body d-flex flex-row">
                            @forelse($coursParFormation as $formationData)
                                <div class="mb-4 ">
                                    <b class="p">Formation ({{ $formationData['formation']->nom }})</b>
                                    @forelse($formationData['modules'] as $moduleData)
                                        <div class="mb-2 mx-4">
                                            <b>Module ({{ $moduleData['module']->nom }}) </b>
                                            <ul>
                                                @foreach ($moduleData['cours'] as $cours)
                                                    <span class="badge bg-info me-1">{{ $cours->nom }}</span><br>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @empty
                                        <p>Aucun module trouvé pour cette formation.</p>
                                    @endforelse
                                </div>
                            @empty
                                <p>Aucune formation trouvée pour cet enseignant.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div> <!-- end row -->

            <div class="col-6 mb-3">
                <div class="row">
                    <div class="col-5">
                        <select name="formation" class="form-control" id="formation">
                            <option value="">Choisir une formation</option>
                            @foreach ($formations as $formation)
                                <option value="{{ $formation->id }}">{{ $formation->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-5">
                        <select name="module" class="form-control" id="moduleName">
                            <option value="">Choisir un module</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row d-flex justify-content-between">
                <div class="col-5">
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
            // Changement de la formation sélectionnée
            $('#formation').change(function() {
                var formation_id = $(this).val();
                if (formation_id) {
                    $.ajax({
                        url: "{{ route('get-modules-for-enseignant', ':formation_id') }}".replace(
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
                        },
                        error: function(xhr, status, error) {
                            console.error('Erreur lors de la récupération des modules:', error);
                        }
                    });
                } else {
                    $('#moduleName').empty();
                    $('#moduleName').append('<option value="">Choisir un module</option>');
                }
            });

            // Fonction pour obtenir les cours par module pour un enseignant
            function getCoursByModuleforEnseignant(formationId, moduleId, enseignantId) {
                $.ajax({
                    type: 'POST',
                    url: "{{ route('get-cours-add-by-modules-for-enseignant') }}",
                    data: {
                        moduleId: moduleId,
                        formationId: formationId,
                        enseignantId: enseignantId,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#cours-list').empty();
                            $('#cours-list').append(response.html);
                        } else {
                            console.error('Erreur lors de la récupération des cours:', response
                                .message);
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
                var enseignant_id = "{{ $enseignant->id }}";

                if (module_id && formation_id && enseignant_id) {
                    $.ajax({
                        url: "{{ route('get-cours-by-modules-for-enseignant') }}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            formationId: formation_id,
                            moduleId: module_id,
                            enseignantId: enseignant_id
                        },
                        dataType: "json",
                        success: function(response) {
                            $('#Cour-list').empty();
                            if (response.success === false) {
                                $('#Cour-list').append(
                                    '<tr><td colspan="3" class="text-center">Aucun cours associé à ce module !</td></tr>'
                                );
                            } else {
                                $('#Cour-list').append(response.html);
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Erreur lors de la sélection des cours:', error);
                        }
                    });
                    getCoursByModuleforEnseignant(formation_id, module_id, enseignant_id);
                }
            });

            // Clic sur un cours sélectionné
            $(document).on('click', '.selectedcours', function() {
                var coursId = $(this).data('cours');
                var formationId = $('#formation').val();
                var enseignantId = "{{ $enseignant->id }}";
                var moduleId = $('#moduleName').val();

                if (coursId && formationId && enseignantId && moduleId) {
                    $.ajax({
                        url: "{{ route('add-cours-by-modules-for-enseignant') }}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            coursId: coursId,
                            formationId: formationId,
                            enseignantId: enseignantId,
                            moduleId: moduleId
                        },
                        dataType: "json",
                        success: function(response) {
                            if (response.success) {
                                // Si la réponse contient un indicateur d'action, traiter en conséquence
                                if (response.action === 'add') {
                                    $(`#ligne1${coursId}`).addClass('hiddenElement');
                                    $(`#ligne${coursId}`).removeClass('hiddenElement');
                                } else {
                                    $(`#ligne1${coursId}`).removeClass('hiddenElement');
                                    $(`#ligne${coursId}`).addClass('hiddenElement');
                                }

                                // Afficher le message de succès
                                Toastify({
                                    text: response.message,
                                    duration: 3000,
                                    close: true,
                                    backgroundColor: "green",
                                }).showToast();
                            }
                        },
                        error: function(xhr, status, error) {
                            // Afficher le message d'erreur
                            Toastify({
                                text: "Une erreur s'est produite. Veuillez réessayer.",
                                duration: 3000,
                                close: true,
                                backgroundColor: "red",
                            }).showToast();
                        }
                    });
                    getCoursByModuleforEnseignant(formationId, moduleId, enseignantId);
                }
            });
        });
    </script>
@endsection
