@extends('dashboard.layouts.master')

@section('content')
    @section('title', 'Détails du module')

    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Détails du module</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('modules.index') }}">Modules</a></li>
                                <li class="breadcrumb-item active">Détails</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Module: {{ $module->nom }}</h4>
                        </div>
                        <div class="card-body">
                            <b class="text-decoration-underline fs-5">Nom</b>
                            <p>{{ $module->nom }}</p>
                            <b class="text-decoration-underline fs-5">Description</b>
                            <p>{{ $module->description }}</p>
                            <b class="text-decoration-underline fs-5">Prix</b>
                            <p>{{ $module->prix }}</p>
                            <a href="{{ route('modules.index') }}" class="btn btn-primary">Retour à la liste</a>
                        </div>
                    </div>
                </div>
            </div> <!-- end row -->

            <div class="col-6 mb-3 ">
                <div class="row">
                    <div class="col-5">
                        <select name="" class="form-control" id="formation">
                            <option value="">Choisir une formation</option>
                        </select>
                    </div>
                    <div class="col-5">
                        <input type="text" class="form-control" value="{{ $module->nom }}" readonly>
                        <input type="hidden" id="module" value="{{ $module->id }}">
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
                                <table class="cours-table table table-bordered align-middle mb-0">
                                    <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody id="moduleTableBody">

                                    </tbody>
                                </table>
                            </div> <!-- end table-responsive -->
                        </div>
                    </div>
                </div>
                <div class="col-5">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Cours ajoutés à la formation <span id="formation-name"></span></h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class=" cours-table table table-bordered align-middle mb-0">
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
    </div>
    <!-- End Page-content -->
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            var count = 0

            // recuperer la formation du module selctionnée
            function fetchFormation(moduleId) {
                if (moduleId) {
                    $.ajax({
                        url: '/modules/' + moduleId + '/formation',
                        type: 'GET',
                        dataType: 'json',
                        success: function (response) {
                            if (response.success) {
                                $('#formation').empty(); // Vider les formations existantes
                                $('#formation').append(
                                    '<option value="">Choisir une formation</option>');
                                $.each(response.formations, function (index, formation) {
                                    $('#formation').append(
                                        '<option value="' + formation.id + '">' + formation
                                            .nom + '</option>'
                                    );
                                });
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error('Erreur lors de la récupération de la formation.');
                        }
                    });
                }
            }

            // Vérifier si le champ a déjà une valeur au chargement de la page
            let initialModuleId = $('#module').val();
            if (initialModuleId) {
                fetchFormation(initialModuleId);
            }

            // Déclencher la fonction AJAX lors de la modification de la valeur du champ
            $('#module').on('input', function () {
                let moduleId = $(this).val();
                fetchFormation(moduleId);
            });

            function getCoursAddByModule(formationId, moduleId) {
                $.ajax({
                    type: 'GET',
                    url: '/get-cours-Add-by-module/',
                    data: {
                        moduleId: moduleId,
                        formationId: formationId,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (response) {
                        $('#cours-list').empty();
                        $('#cours-list').append(response.html);
                        $.each(response.data, function (index, donnee) {
                            $('#formation-name').text(donnee.formation.nom);
                        });


                    },
                    error: function (xhr, status, error) {
                        console.error('Erreur lors de la récupération des cours:', error);
                    }
                });
            }

            $('#formation').change(function () {
                let formationId = $(this).val();
                let moduleId = $('#module').val();

                if (moduleId && formationId) {
                    $.ajax({
                        type: 'GET',
                        url: '/formation/modules/cours',
                        data: {
                            moduleId: moduleId,
                            formationId: formationId,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function (response) {
                            $('#moduleTableBody').empty();
                            $('#moduleTableBody').append(response.html);
                            if (count == 0) {
                                $('.cours-table').DataTable({
                                    language: {
                                        url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/French.json"
                                    }
                                });

                                count = 1;
                            }
                            getCoursAddByModule(formationId, moduleId);
                        },
                        error: function (xhr, status, error) {
                            console.error(error);
                        }
                    });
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

            $('body').on('click', '.selectedcours', function () {
                let coursId = $(this).data('cours');
                let formationId = $('#formation').val();
                let moduleId = $('#module').val();
                let action = $(this).hasClass('btn-primary') ? 'add' : 'remove';

                $.ajax({
                    type: 'POST',
                    url: '/add/cours/module/formation',
                    data: {
                        coursId: coursId,
                        formationId: formationId,
                        moduleId: moduleId,
                        action: action,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (response) {
                        if (response.success) {
                            updateButtonState(coursId, action);
                            getCoursAddByModule(formationId, moduleId);

                            Toastify({
                                text: response.message,
                                duration: 3000,
                                close: true,
                                backgroundColor: "green",
                            }).showToast();
                        } else {
                            Toastify({
                                text: "Une erreur s'est produite. Veuillez réessayer.",
                                duration: 3000,
                                close: true,
                                backgroundColor: "red",
                            }).showToast();
                        }
                    },
                    error: function (xhr, status, error) {
                        Toastify({
                            text: "Une erreur s'est produite. Veuillez réessayer.",
                            duration: 3000,
                            close: true,
                            backgroundColor: "red",
                        }).showToast();
                    }
                });
            });


        });
    </script>
@endsection
