@extends('dashboard.layouts.master')

@section('title', 'Plannification')

@section('content')

    <div class="page-content">
        <div class="container-fluid">
            <div class="alert alert-dismissible fade show d-none" id="alert" role="alert">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Plannifications</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Plannification</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col my-3">
                <select class="form-control" name="formation_id" id="formation_id">
                    <option value="">Sélectionner une formation</option>
                    @foreach ($formations as $formation)
                        <option value="{{ $formation->id }}">{{ $formation->nom }}</option>
                    @endforeach
                </select>
                <div class="alert alert-danger d-none" id="error-formation_id"></div>
            </div>
            <div class="row">
                <div class="col-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Ajouter une plannification</h4>
                        </div>
                        <form id="plannificationForm" action="" class="needs-validation" novalidate>
                            @csrf
                            <div class="card-body">
                                <div class="container">
                                    <div class="mb-3">
                                        <label for="nom" class="form-label">Nom</label>
                                        <input type="text" class="form-control" required value="{{ old('nom') }}"
                                               name="nom" id="nom" placeholder="Nom de la plannification">
                                        <div class="alert alert-danger d-none my-2" id="error-nom"></div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="date_debut" class="form-label">Date de début</label>
                                        <input type="date" class="form-control" required value="{{ old('date_debut') }}"
                                               name="date_debut" id="date_debut">
                                        <div class="alert alert-danger d-none my-2" id="error-date_debut"></div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="date_fin" class="form-label">Date de fin</label>
                                        <input type="date" class="form-control" required value="{{ old('date_fin') }}"
                                               name="date_fin" id="date_fin">
                                        <div class="alert alert-danger d-none my-2" id="error-date_fin"></div>
                                    </div>
                                    <div class="row ">
                                        <div class="col-6 flex text-center">
                                            <label for="date_fin" class="form-label">Cette Plannification est une
                                                sous-planification</label>
                                        </div>


                                        <div class="col-6">
                                            <input id="s_plan" type="checkbox" class="form-check-primary" required
                                                   value="1" name="is_sous_plannification">
                                        </div>

                                    </div>
                                    <div class="mb-3">
                                        <label for="date_fin" class="form-label">Choisissez La Formation Contenant
                                            Celle-là</label>
                                        <select id="plan_select" name="sous_plannification_id" class="form-select">
                                            <option data-data-debut="" data-data-fin="" value="{{null}}">Sélectionner
                                                Une Plannification
                                            </option>
                                        </select>
                                        <div class="alert alert-danger d-none my-2" id="error-date_fin"></div>
                                    </div>
                                </div> <!-- end container -->

                            </div>
                        </form> <!-- end form -->
                    </div>
                </div>

                <div class="col-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Liste des plannifications de la formation <span
                                    id="card-title"></span>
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
    <div class="modal modal-lg" id="exampleModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
         aria-labelledby="staticBackdropLabel" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">

            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            $("#plan_select").prop("disabled", true);
            var is_s_p;
            $("#s_plan").change(function () {
                if ($(this).is(":checked")) {
                    $("#plan_select").prop("disabled", false);

                    is_s_p = 1;
                } else {
                    $("#plan_select").prop("disabled", true);
                    is_s_p = 0;
                }
            });
            let plannifications = [];
            let formationDates = {};
            let palnnif = '';
            $('#formation_id').on('change', function () {
                let formation_id = $(this).val();
                if (formation_id) {
                    $.ajax({
                        url: '{{ route('get-formation-info', ':formation_id') }}'.replace(
                            ':formation_id', formation_id),
                        method: 'GET',
                        dataType: 'json',
                        success: function (response) {
                            $('#plannification-list').html(response.html);
                            $('#plan_select').empty().append(response.html2)

                            if (response.formationinfos) {
                                $('#card-title').text(' : ' + response.formationinfos.nom);
                                formationDates.date_debut = new Date(response.formationinfos
                                    .date_debut);
                                formationDates.date_fin = new Date(response.formationinfos
                                    .date_fin);
                            }
                            if (response.plannifications) {
                                plannifications = response.plannifications;
                            }
                        },
                        error: function (xhr) {
                            console.log('Erreur:', xhr.responseText);
                        }
                    });
                }
            });


            function store(formation_id, nom, date_debut, date_fin, s_p_id, is_s_p) {
                // Soumettre le formulaire via AJAX
                $.ajax({
                    url: "{{ route('plannification.store') }}", // Assuming you have a route for storing plannification
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        formation_id: formation_id,
                        nom: nom,
                        date_debut: date_debut,
                        date_fin: date_fin,
                        sous_plannification_id: s_p_id,
                        is_sous_plannification: is_s_p,
                    },
                    success: function (response) {
                        if (response.success) {
                            Toastify({
                                text: response.message,
                                duration: 3000,
                                close: true,
                                backgroundColor: "green",
                            }).showToast();
                            // Réinitialiser le formulaire après une soumission réussie
                            $('#plannificationForm')[0].reset();
                            $('#icon').removeClass('spinner-border spinner-border-sm').addClass(
                                'fa fa-plus-circle');
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            if (errors.nom) {
                                $('#error-nom').removeClass('d-none').addClass('d-flex').text(errors
                                    .nom[0]);
                                setTimeout(function () {
                                    $('#error-nom').removeClass('d-flex').addClass('d-none')
                                }, 3000);
                            }
                            if (errors.date_debut) {
                                $('#error-date_debut').removeClass('d-none').addClass('d-flex').text(
                                    errors.date_debut[0]);
                                setTimeout(function () {
                                    $('#error-date_debut').removeClass('d-flex').addClass(
                                        'd-none')
                                }, 3000);
                            }
                            if (errors.date_fin) {
                                $('#error-date_fin').removeClass('d-none').addClass('d-flex').text(
                                    errors.date_fin[0]);
                                setTimeout(function () {
                                    $('#error-date_fin').removeClass('d-flex').addClass(
                                        'd-none')
                                }, 3000);
                            }
                        } else {
                            console.log('Erreur:', xhr.responseText);
                        }
                    },
                    complete: function () {
                        $('#icon').removeClass('spinner-border spinner-border-sm').addClass(
                            'fa fa-plus-circle');
                    }
                });
            }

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
                    Toastify({
                        text: 'Les dates de plannification ne sont pas entre les dates de début et de fin de la formation.',
                        duration: 3000,
                        close: true,
                        backgroundColor: "red",
                        gravity: "top", // ou "bottom" pour positionner en bas
                        position: "center", // option utilisée pour centrer horizontalement
                        style: {
                            display: "flex",
                            justifyContent: "center"
                        }
                    }).showToast();

                } else if (hasConflict) {
                    Toastify({
                        text: 'Les dates de plannification entrent en conflit avec une plannification existante.',
                        duration: 3000,
                        close: true,
                        backgroundColor: "red",
                        gravity: "top", // ou "bottom" pour positionner en bas
                        position: "center", // option utilisée pour centrer horizontalement
                        style: {
                            display: "flex",
                            justifyContent: "center"
                        }
                    }).showToast();

                }

                return !formationConflict && !hasConflict;
            }

            function refreshTable(formation_id) {
                $.ajax({
                    url: '{{ route('get-plannifications', ':formation_id') }}'.replace(':formation_id',
                        formation_id),
                    method: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        let tbody = $('#plannification-list');
                        tbody.empty();
                        tbody.html(response.html);
                        $('#plan_select').empty().append(response.html2)
                    },
                    error: function (xhr) {
                        console.log('Erreur lors de la récupération des plannifications:', xhr
                            .responseText);
                    }
                });
            }

            $('#plannificationForm').on('submit', function (e) {
                e.preventDefault();


                let formation_id = $('#formation_id').val();


                if (formation_id === '') {
                    Toastify({
                        text: 'Veuillez choisir une formation',
                        duration: 3000,
                        close: true,
                        backgroundColor: "red",
                        gravity: "top", // ou "bottom" pour positionner en bas
                        position: "center", // option utilisée pour centrer horizontalement
                        style: {
                            display: "flex",
                            justifyContent: "center"
                        }
                    }).showToast();
                } else {
                    $('#icon').removeClass('fa fa-plus-circle').addClass(
                        'spinner-border spinner-border-sm');

                    let date_debut = $('#date_debut').val();
                    let date_fin = $('#date_fin').val();
                    let nom = $('#nom').val();
                    let plannif = plannifications;
                    let s_p_id = $('#plan_select').val();

                    if (date_debut === '' || date_fin === '' || nom === '') {
                        Toastify({
                            text: 'Veuillez remplir tous les champs',
                            duration: 3000,
                            close: true,
                            backgroundColor: "red",
                            gravity: "top", // ou "bottom" pour positionner en bas
                            position: "center", // option utilisée pour centrer horizontalement
                            style: {
                                display: "flex",
                                justifyContent: "center"
                            }
                        }).showToast();
                        $('#icon').removeClass('spinner-border spinner-border-sm').addClass(
                            'fa fa-plus-circle');
                    } else {
                        console.log(plannif)
                        if (verification(plannif, date_debut, date_fin)) {
                            store(formation_id, nom, date_debut, date_fin, s_p_id, is_s_p);
                            refreshTable(formation_id);
                        } else {
                            $('#icon').removeClass('spinner-border spinner-border-sm').addClass(
                                'fa fa-plus-circle');
                        }
                    }
                }
            });

        });


        // Commented out for potential future use
        $(document).on('submit', '#deleteForm', function (e) {
            e.preventDefault(); // Empêche le comportement par défaut du formulaire

            let form = $(this);
            let plannifId = form.data('id'); // Récupérer l'ID de plannification à partir du data-id
            let formation_id = $('#formation_id').val();

            $.ajax({
                url: "{{ route('plannifications.destroy', ':id') }}".replace(':id', plannifId),
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}', // Ajoutez le jeton CSRF ici
                    id: plannifId // Ajoutez les autres données si nécessaires
                },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        $('#alert').removeClass('d-none').addClass(['alert-success',
                            'd-flex'
                        ]).text(response.message);
                        setTimeout(function () {
                            $('#alert').removeClass('d-flex').addClass('d-none');
                        }, 3000);
                        // Ajoutez ici d'autres actions après la suppression réussie
                        refreshTable(formation_id);
                    } else {
                        $('#alert').removeClass('d-none').addClass(['alert-danger', 'd-flex'
                        ]).text(response.error);
                        setTimeout(function () {
                            $('#alert').removeClass('d-flex').addClass('d-none');
                        }, 3000);
                    }
                },
                error: function (xhr) {
                    console.log('Erreur:', xhr.responseText);
                }
            });


        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var planSelect = document.getElementById('plan_select');
            var dateDebutInput = document.getElementById('date_debut');
            var dateFinInput = document.getElementById('date_fin');

            planSelect.addEventListener('change', function () {
                var selectedOption = planSelect.options[planSelect.selectedIndex];
                var dateDebutLimit = selectedOption.getAttribute('data-data-debut');
                var dateFinLimit = selectedOption.getAttribute('data-data-fin');
                dateDebutInput.setAttribute('min', dateDebutLimit);
                dateDebutInput.setAttribute('max', dateFinLimit);
                dateFinInput.setAttribute('min', dateDebutLimit);
                dateFinInput.setAttribute('max', dateFinLimit);
                console.log(dateFinLimit, dateDebutLimit);
            });

            function validateDate() {
                var dateDebut = dateDebutInput.value;
                var dateFin = dateFinInput.value;
                var selectedOption = planSelect.options[planSelect.selectedIndex];
                var dateDebutLimit = selectedOption.getAttribute('data-data-debut');
                var dateFinLimit = selectedOption.getAttribute('data-data-fin');

                if (dateDebut < dateDebutLimit || dateDebut > dateFinLimit) {
                    alert('La date de début doit être comprise entre ' + dateDebutLimit + ' et ' + dateFinLimit);
                    dateDebutInput.value = '';
                }

                if (dateFin < dateDebutLimit || dateFin > dateFinLimit) {
                    alert('La date de fin doit être comprise entre ' + dateDebutLimit + ' et ' + dateFinLimit);
                    dateFinInput.value = '';
                }
            }

            dateDebutInput.addEventListener('change', validateDate);
            dateFinInput.addEventListener('change', validateDate);

            function formShow(id) {
                var xhr = new XMLHttpRequest();
                xhr.open('GET', '{{ route('plannification.info','id') }}'.replace('id', id), true);
                xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}'); // Inclure le jeton CSRF pour Laravel
                // Créer une chaîne URL-encodée avec l'ID
                var data = 'id=' + encodeURIComponent(id);
                xhr.onload = function () {
                    if (xhr.status === 200) {
                        var response = JSON.parse(xhr.responseText);
                        document.querySelector('.modal-content').innerHTML = response.html;
                    } else {
                        console.error('Erreur lors du chargement des données:', xhr.statusText);
                    }
                };
                xhr.onerror = function () {
                    console.error('Erreur de réseau.');
                };
                xhr.send(data); // Envoyer les données
                console.log(data);
            }

            document.querySelector('body').addEventListener('click', function (event) {
                if (event.target && event.target.classList.contains('showModal')) {
                    var id = event.target.getAttribute('data-id');
                    document.querySelector('.modal-content').innerHTML = '';
                    var modal = new bootstrap.Modal(document.getElementById('exampleModal'), {
                        backdrop: 'static',
                        keyboard: false
                    });
                    modal.show();
                    formShow(id);
                }
            });

            document.querySelector('body').addEventListener('click', function (event) {
                if (event.target && event.target.classList.contains('s_plannification_li')) {
                    var id = event.target.getAttribute('data-id');
                    var nom = event.target.getAttribute('data-nom');
                    var date_debut = event.target.getAttribute('data-date-debut');
                    var date_fin = event.target.getAttribute('data-date-fin');
                    document.querySelector('#sous_plan_id').value = id;
                    document.querySelector('#sous_plan_nom').value = nom;
                    document.querySelector('#sous_plan_date_debut').value = date_debut;
                    document.querySelector('#sous_plan_date_fin').value = date_fin;

                    document.querySelector('#button-spam').innerHTML = 'Modifier' ;


                }
            });
            document.querySelector('body').addEventListener('click', function (event) {
                if (event.target && event.target.classList.contains('s_plannification_li_new')) {

                    document.querySelector('#button-spam').innerHTML = 'Ajouter' ;
                    document.querySelector('#sous_plan_id').value = null;


                }
            });
        });
    </script>
@endsection
