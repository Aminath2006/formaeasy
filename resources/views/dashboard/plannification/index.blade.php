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

            <div class="row">
                <div class="d-flex col-md-4 my-3 ">
                    <select class="form-select float-end" name="formation_id" id="formation_id">
                        <option value="">Sélectionner une formation</option>
                        @foreach ($formations as $formation)
                            <option value="{{ $formation->id }}">{{ $formation->nom }}</option>
                        @endforeach

                    </select>
{{--                    <form action="{{ route('download.plannification.pdf', $formation->id) }}" class="mx-2 col-3"--}}
{{--                        method="get">--}}
{{--                        <button class="btn btn-light waves-effect waves-light me-2" title="Exporter" type="submit"--}}
{{--                            name="print">--}}
{{--                            <i class="bi bi-file-earmark-pdf-fill"></i>--}}
{{--                            <span>Exporter</span>--}}
{{--                        </button>--}}
{{--                    </form>--}}
                </div>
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
                                    <div class="mb-3 form-group">
                                        <label for="nom" class="form-label">Nom</label>
                                        <input type="text" class="form-control" required value="{{ old('nom') }}"
                                            name="nom" id="nom" placeholder="Nom de la plannification"
                                            aria-describedby="error-nom">
                                        <div class="alert alert-danger d-none my-2" id="error-nom"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3 form-group">
                                            <label for="date_debut" class="form-label">Date de début</label>
                                            <input type="date" class="form-control" required
                                                value="{{ old('date_debut') }}" name="date_debut" id="date_debut"
                                                aria-describedby="error-date_debut">
                                            <div class="alert alert-danger d-none my-2" id="error-date_debut"></div>
                                        </div>
                                        <div class="col-md-6 mb-3 form-group">
                                            <label for="date_fin" class="form-label">Date de fin</label>
                                            <input type="date" class="form-control" required
                                                value="{{ old('date_fin') }}" name="date_fin" id="date_fin"
                                                aria-describedby="error-date_fin">
                                            <div class="alert alert-danger d-none my-2" id="error-date_fin"></div>
                                        </div>
                                    </div>
                                    <div class="my-3 form-group">
                                        <input id="s_plan" type="checkbox" class="form-check-input " value="1"
                                            name="is_sous_plannification">
                                        <label for="s_plan" class="form-label">Cette Plannification est une
                                            sous-planification</label>
                                    </div>
                                    <div class="mb-3 form-group">
                                        <label for="plan_select" class="form-label">Choisissez La Formation Contenant
                                            Celle-là</label>
                                        <select id="plan_select" name="sous_plannification_id" class="form-select">
                                            <option value="{{ null }}">Sélectionner une plannification</option>
                                        </select>
                                        <div class="alert alert-danger d-none my-2" id="error-plan_select"></div>
                                    </div>
                                </div> <!-- end container -->
                                <div class="mt-2 text-justify">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-plus-circle"></i> Ajouter
                                    </button>
                                </div>
                            </div>
                        </form> <!-- end form -->

                    </div>
                </div>

                <div class="col-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Liste des plannifications de la formation <span id="card-title"></span>
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0" id="plannification-table">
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
        $(document).ready(function() {
            var is_s_p;

            var table = $('#plannification-table').DataTable({});

            $("#plan_select").prop("disabled", true);

            $("#s_plan").change(function() {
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
            let formation;

            $('#formation_id').on('change', function() {
                let formation_id = $(this).val();
                formation = formation_id;
                if (formation_id) {
                    $.ajax({
                        url: '{{ route('get-formation-info', ':formation_id') }}'.replace(
                            ':formation_id', formation_id),
                        method: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            table.destroy();
                            $('#plannification-list').html(response.html);
                            table = $('#plannification-table').DataTable({});
                            $('#plan_select').empty().append(response.html2)

                            if (response.formationinfos) {
                                $('#card-title').text(' : ' + response.formationinfos.nom);
                                formationDates.date_debut = response.formationinfos.date_debut;
                                formationDates.date_fin = response.formationinfos.date_fin;
                            }
                            if (response.plannifications) {
                                plannifications = response.plannifications;
                            }
                        },
                        error: function(xhr) {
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
                        is_ss_plannif: is_s_p,
                        formation_id: formation_id,
                        nom: nom,
                        date_debut: date_debut,
                        date_fin: date_fin,
                        sous_plannification_id: s_p_id,
                    },

                    success: function(response) {
                        if (response.success) {
                            showNotification('success', 'Succès', response.message);
                            // Réinitialiser le formulaire après une soumission réussie
                            $('#plannificationForm')[0].reset();
                            $('#icon').removeClass('spinner-border spinner-border-sm').addClass(
                                'fa fa-plus-circle');
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            if (errors.nom) {
                                $('#error-nom').removeClass('d-none').addClass('d-flex').text(errors
                                    .nom[0]);
                                setTimeout(function() {
                                    $('#error-nom').removeClass('d-flex').addClass('d-none')
                                }, 3000);
                            }
                            if (errors.date_debut) {
                                $('#error-date_debut').removeClass('d-none').addClass('d-flex').text(
                                    errors.date_debut[0]);
                                setTimeout(function() {
                                    $('#error-date_debut').removeClass('d-flex').addClass(
                                        'd-none')
                                }, 3000);
                            }
                            if (errors.date_fin) {
                                $('#error-date_fin').removeClass('d-none').addClass('d-flex').text(
                                    errors.date_fin[0]);
                                setTimeout(function() {
                                    $('#error-date_fin').removeClass('d-flex').addClass(
                                        'd-none')
                                }, 3000);
                            }
                        } else {
                            console.log('Erreur:', xhr.responseText);
                        }
                    },
                    complete: function() {
                        $('#icon').removeClass('spinner-border spinner-border-sm').addClass(
                            'fa fa-plus-circle');
                    }
                });
            }

            function verification(plannifications, date_debut, date_fin) {
                let hasConflict = false;
                let formationConflict = false;

                // Convertir les dates en objets Date pour faciliter les comparaisons
                let newDateDebut = new Date(date_debut).getTime();
                let newDateFin = new Date(date_fin).getTime();
                let formationDateDebut = new Date(formationDates.date_debut).getTime();
                let formationDateFin = new Date(formationDates.date_fin).getTime();

                // Vérification si les dates de la nouvelle plannification sont en dehors de la période de formation
                if (newDateDebut < formationDateDebut || newDateFin > formationDateFin) {
                    formationConflict = true;
                } else {
                    // Vérification des conflits avec les plannifications existantes
                    for (let i = 0; i < plannifications.length; i++) {
                        let plannification = plannifications[i];
                        let plannifDateDebut = new Date(plannification.date_debut).getTime();
                        let plannifDateFin = new Date(plannification.date_fin).getTime();

                        // Vérifier si les dates de plannification entrent en conflit avec une plannification existante
                        if (newDateDebut === plannifDateDebut && newDateFin === plannifDateFin) {
                            hasConflict = true;
                            break;
                        }
                    }
                }

                // Afficher les messages d'alerte appropriés en fonction des erreurs détectées
                if (formationConflict) {
                    showNotification('error', 'Erreur',
                        'Les dates de plannification doivent être comprises entre les dates de début et de fin de la formation.'
                    );
                } else if (hasConflict) {
                    showNotification('error', 'Erreur',
                        'Les dates de plannification entrent en conflit avec une plannification existante.'
                    );
                }

                return !formationConflict && !hasConflict;
            }

            $('#plannificationForm').on('submit', function(e) {

                e.preventDefault();

                let formation_id = $('#formation_id').val();

                if (formation_id === '') {
                    showNotification('error', 'Erreur', 'Veuillez choisir une formation');
                } else {
                    $('#icon').removeClass('fa fa-plus-circle').addClass(
                        'spinner-border spinner-border-sm');

                    let date_debut = $('#date_debut').val();
                    let date_fin = $('#date_fin').val();
                    let nom = $('#nom').val();
                    let plannif = plannifications;
                    let s_p_id = $('#plan_select').val();

                    if (nom === '') {
                        showNotification('error', 'Erreur', 'Veuillez entrer un nom.');
                        $('#icon').removeClass('spinner-border spinner-border-sm').addClass(
                            'fa fa-plus-circle');
                    } else if (date_debut === '') {
                        showNotification('error', 'Erreur', 'Veuillez selectionner la date de debut.');
                        $('#icon').removeClass('spinner-border spinner-border-sm').addClass(
                            'fa fa-plus-circle');
                    } else if (date_fin === '') {
                        showNotification('error', 'Erreur', 'Veuillez selectionner la date de fin.');
                        $('#icon').removeClass('spinner-border spinner-border-sm').addClass(
                            'fa fa-plus-circle');
                    } else {
                        if (verification(plannif, date_debut, date_fin)) {
                            store(formation_id, nom, date_debut, date_fin, s_p_id, is_s_p);
                            $.ajax({
                                url: '{{ route('get-formation-info', ':formation_id') }}'.replace(
                                    ':formation_id', formation_id),
                                method: 'GET',
                                dataType: 'json',
                                success: function(response) {
                                    table.destroy();
                                    $('#plannification-list').html(response.html);
                                    table = $('#plannification-table').DataTable({});
                                    $('#plan_select').empty().append(response.html2)

                                    if (response.formationinfos) {
                                        $('#card-title').text(' : ' + response.formationinfos
                                            .nom);
                                        formationDates.date_debut = response.formationinfos
                                            .date_debut;
                                        formationDates.date_fin = response.formationinfos
                                            .date_fin;
                                    }
                                    if (response.plannifications) {
                                        plannifications = response.plannifications;
                                    }
                                },
                                error: function(xhr) {
                                    console.log('Erreur:', xhr.responseText);
                                }
                            });

                        } else {
                            $('#icon').removeClass('spinner-border spinner-border-sm').addClass(
                                'fa fa-plus-circle');
                        }
                    }

                }
            });

        });

        // Commented out for potential future use
        $('body').on('submit', '#deleteForm', function(e) {
            e.preventDefault(); // Empêche le comportement par défaut du formulaire

            let form = $(this);
            let plannifId = form.data('id');
            let formation_id = $('#formation_id').val();

            $.ajax({
                url: "{{ route('plannifications.destroy') }}",
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}', // Ajoutez le jeton CSRF ici
                    id: plannifId,
                },
                success: function(response) {
                    if (response.success) {
                        showNotification('success', 'Succès', response.message);
                        refreshTable(formation_id);
                    } else {
                        showNotification('error', 'Erreur', response.message);
                    }
                },
                error: function(xhr) {
                    console.log('Erreur:', xhr.responseText);
                }
            });
        });

        function refreshTable(formation_id) {
            $.ajax({
                url: "{{ route('get-plannifications') }}",
                method: 'GET',
                data: {
                    formation_id: formation_id
                },
                success: function(response) {
                    table.destroy();
                    $('#plannification-list').empty().html(response.html);
                    table = $('.plannification-table').DataTable();
                    $('#plan_select').empty().append(response.html2);
                },
                error: function(xhr) {
                    console.error('Erreur lors de la récupération des plannifications:', xhr
                        .responseText);
                }
            });
        }

        $('#date_debut').on('change', function() {
            $('#date_fin').attr('min', $(this).val());
        })

        $('#date_fin').on('change', function() {
            $('#date_debut').attr('max', $(this).val());
        })
    </script>
@endsection
