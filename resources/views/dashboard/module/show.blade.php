@extends('dashboard.layouts.master')

@section('content')
    @section('title', 'Détails du module')

    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">{{$module->nom}}</h4>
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

            {{--            <div class="row">--}}
            {{--                <div class="col-12">--}}
            {{--                    <div class="card">--}}
            {{--                        <div class="card-header">--}}
            {{--                            <h4 class="card-title">Module: {{ $module->nom }}</h4>--}}
            {{--                        </div>--}}
            {{--                        <div class="card-body">--}}
            {{--                            <b class="text-decoration-underline fs-5">Nom</b>--}}
            {{--                            <p>{{ $module->nom }}</p>--}}
            {{--                            <b class="text-decoration-underline fs-5">Description</b>--}}
            {{--                            <p>{{ $module->Description }}</p>--}}
            {{--                            <b class="text-decoration-underline fs-5">Prix</b>--}}
            {{--                            <p>{{ $module->prix }}</p>--}}
            {{--                            <a href="{{ route('modules.index') }}" class="btn btn-primary">Retour à la liste</a>--}}
            {{--                        </div>--}}
            {{--                    </div>--}}
            {{--                </div>--}}
            {{--            </div> <!-- end row -->--}}

            <div class="col-6 mb-3 ">
                <div class="row">
                    <div class="col-5">
                        <select name="" class="form-select" id="formation">
                            <option value="" >Choisir une formation</option>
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
                                    <tr>
                                        <td colspan="3" > Aucune donnée disponible </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div> <!-- end table-responsive -->
                        </div>
                    </div>
                </div>
                <div class="col-7">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Cours ajoutés au module <span id="formation-name"></span></h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('generer-pdf-cours-by-moduless') }}" id="exportForm" method="post" class="mb-2">
                                @csrf
                                <input type="hidden" name="moduleIdInput" id="moduleIdInput" >
                                <input type="hidden" name="formationIdInput" id="formationIdInput" >

                                <button class="btn  btn-light waves-effect waves-light me-2"
                                        title="Exporter" type="submit" name="print">
                                    <i class="bi bi-file-earmark-pdf-fill"></i>
                                    <span>Exporter</span>
                                </button>
                            </form>
                            <div class="table-responsive">
                                <table id="cours-add" class=" cours-add-table table table-bordered align-middle mb-0">
                                    <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Cours</th>
                                        <th >Coefficient</th>
                                        {{-- <th >Moyenne</th> --}}
                                        <th >Action</th>
                                    </tr>
                                    </thead>
                                    <tbody id="cours-list">
                                      <tr>
                                          <td colspan="5" > Aucune donnée disponible </td>
                                      </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!-- end table-responsive -->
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
            let coefficientEnEdition = null;
            var coefficientFinal = [];

            // recuperer la formation du module selctionnée
            function fetchFormation(moduleId) {
                if (moduleId) {
                    $.ajax({
                        url: '{{route('get-formation-by-module', ':id')}}'.replace(':id', moduleId),
                        type: 'GET',
                        dataType: 'json',
                        success: function (response) {
                            if (response.success) {
                                $('#formation').empty(); // Vider les formations existantes
                                $('#formation').append(
                                    '<option value=""  >Choisir une formation</option>');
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
                    url: '{{route('get_cours_Add_by_module')}}',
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
                        url: '{{route('modules.cours')}}',
                        data: {
                            moduleId: moduleId,
                            formationId: formationId,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function (response) {
                            // Vérifier si le DataTable est initialisé avant de le détruire
                            if ($.fn.DataTable.isDataTable('.cours-table')) {
                                $('.cours-table').DataTable().destroy();
                            }

                            // Vider le corps du tableau
                            $('#moduleTableBody').empty();

                            // Insérer le nouveau contenu
                            $('#moduleTableBody').append(response.html);

                            // Réinitialiser le DataTable après avoir inséré les nouvelles données
                            $('.cours-table').DataTable({
                                // Tes options DataTable ici, si nécessaire
                            });

                            // Appel de la fonction pour obtenir les cours ajoutés par module
                            getCoursAddByModule(formationId, moduleId);
                        },
                        error: function (xhr, status, error) {
                            // Afficher une erreur si l'appel échoue
                            console.error("Erreur lors du chargement des cours :", error);
                        }
                    });
                } else {
                    // Si moduleId ou formationId est manquant, détruire et afficher les messages par défaut
                    if ($.fn.DataTable.isDataTable('.cours-table')) {
                        $('.cours-table').DataTable().destroy();
                    }

                    // Vider et réinitialiser le tableau avec le message par défaut
                    $('#moduleTableBody').empty();
                    $('#moduleTableBody').append(
                        '<tr><td colspan="3" class="text-center">Aucun module ajouté</td></tr>'
                    );

                    // Vider et réinitialiser la liste des cours avec un message par défaut
                    $('#cours-list').empty();
                    $('#cours-list').append(
                        '<tr><td colspan="5" class="text-center">Aucun module ajouté</td></tr>'
                    );

                }
            });


            function updateButtonState(coursId, action) {
                if (action === 'add') {
                    $(`#lignes${coursId}`).addClass('hiddenElement');
                    $(`#ligne${coursId}`).removeClass('hiddenElement');
                } else {
                    $(`#lignes${coursId}`).removeClass('hiddenElement');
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
                    url: '{{route('add-cours-by-modules')}}',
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
                            showNotification('success', 'Succès', response.message);
                        } else {
                            showNotification('error', 'Erreur', 'Une erreur s\'est produite. Veuillez réessayer.');
                        }
                    },
                    error: function (xhr, status, error) {
                        showNotification('error', 'Erreur', 'Une erreur s\'est produite. Veuillez réessayer.');
                    }
                });
            });

            $('body').on('click', '.btn-edit', function () {
                let coefficientId = $(this).attr('data-id');


                coefficientEnEdition = coefficientId;

                let coefficient = $('#coefficient' + coefficientId);
                let moyenne = $('#moyenne' + coefficientId);
                let coefficientValue = coefficient.text().trim();
                let moyenneValue = moyenne.text().trim();
                let input_coefficient = '<input type="text" class="form-control" value="' + coefficientValue + '" id="inputCoefficient' + coefficientId + '">';
                let input_moyenne = '<input type="text" class="form-control" value="' + moyenneValue + '" id="inputMoyenne' + coefficientId + '">';

                coefficient.empty().append(input_coefficient);
                moyenne.empty().append(input_moyenne);
                $(this).addClass('d-none');
                $(`.btn-save[data-id="${coefficientId}"]`).removeClass('d-none');

                // Ajouter l'événement input pour valider en temps réel
                $('#inputCoefficient' + coefficientId).on('input', function () {
                    this.value = this.value.replace(/[^0-9]/g, ''); // Autoriser uniquement les chiffres et le signe moins
                });
                $('#inputMoyenne' + coefficientId).on('input', function () {
                    this.value = this.value.replace(/[^0-9]/g, ''); // Autoriser uniquement les chiffres et le signe moins
                });
            });

            $('body').on('click', '.btn-save', function () {
                let coefficientId = $(this).attr('data-id');
                let input_coefficient = $('#inputCoefficient' + coefficientId);
                let input_moyenne = $('#inputMoyenne' + coefficientId);
                let nouveauxCoefficient = input_coefficient.val().trim();
                let nouvelleMoyenne = input_moyenne.val().trim();
                $.ajax({
                    type: 'POST',
                    url: '{{route('update-coefficient')}}',
                    data: {
                        'coefficient_id': coefficientId,
                        'coefficient': nouveauxCoefficient,
                        'moyenne': nouvelleMoyenne,
                        '_token': '{{csrf_token()}}',
                    },
                    success: function (response) {
                        if (response.success) {
                            $(`.btn-save[data-id="${coefficientId}"]`).addClass('d-none');
                            $(`.btn-edit[data-id="${coefficientId}"]`).removeClass('d-none');
                        }
                    }
                })

                $('#coefficient' + coefficientId).text(nouveauxCoefficient);
                $('#moyenne' + coefficientId).text(nouvelleMoyenne);

            });

            $('#exportForm').on('submit', function(event) {
                // Charger les valeurs des filtres dans les champs cachés
                if (!$('#formation').val()) {
                    showNotification('error', 'Erreur', 'Vous devez choisir une formation.');
                    event.preventDefault(); // Empêcher la soumission du formulaire
                    return;
                }

                $('#moduleIdInput').val($('#module').val());
                $('#formationIdInput').val($('#formation').val());
            });


        });


    </script>
@endsection
