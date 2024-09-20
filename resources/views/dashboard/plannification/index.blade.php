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
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Ajouter une plannification</h4>
                    </div>
                    <form id="plannificationForm" method="POST" action="{{ route('plannification.store') }}" class="needs-validation" novalidate>
                        @csrf
                        <div class="card-body">
                            <div class="container">
                                <div class="col-md my-2">
                                    <label for="formation" class="form-label">Formation <span class="text-danger">*</span></label>
                                    <select class="form-select" name="formation_id" id="formation">
                                        <option value="aucun">Sélectionner une formation</option>
                                        @foreach ($formations as $formation)
                                        <option value="{{ $formation->id }}">{{ $formation->nom }}</option>
                                        @endforeach
                                    </select>
                                    @error('formation_id')
                                    <div class="alert alert-danger my-2">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md my-2">
                                    <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" required value="{{ old('nom') }}" name="nom" id="nom" placeholder="Nom de la plannification" aria-describedby="error-nom">
                                    @error('nom')
                                    <div class="alert alert-danger my-2">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md my-2">
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label for="date_debut" class="form-label">Date <span class="d-md-none">de</span> début <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" required value="{{ old('date_debut') }}" name="date_debut" id="date_debut" aria-describedby="error-date_debut">
                                            @error('date_debut')
                                            <div class="alert alert-danger my-2">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label for="date_fin" class="form-label">Date <span class="d-md-none">de</span> fin <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" required value="{{ old('date_fin') }}" name="date_fin" id="date_fin" aria-describedby="error-date_fin">
                                            @error('date_fin')
                                            <div class="alert alert-danger my-2">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md my-2">
                                    <label for="is_sous_plannification" class="form-label">Cette plannification est-elle une sous-planification ? <span class="text-danger">*</span></label>
                                    <div class="row align-items-center">
                                        <!-- Option Oui -->
                                        <div class="col-md-4 col-sm-6 mb-2">
                                            <div class="form-check form-check-inline">
                                                <input type="radio" class="form-check-input @error('is_sous_plannification') is-invalid @enderror" name="is_sous_plannification" id="oui" value="1" {{ old('is_sous_plannification') == 1 ? 'checked' : '' }} required>
                                                <label for="oui" class="form-check-label mx-2">Oui</label>
                                            </div>
                                        </div>
                                        <!-- Option Non -->
                                        <div class="col-md-4 col-sm-6 mb-2">
                                            <div class="form-check form-check-inline">
                                                <input type="radio" class="form-check-input @error('is_sous_plannification') is-invalid @enderror" name="is_sous_plannification" id="non" value="0" {{ old('is_sous_plannification') == 0 ? 'checked' : '' }} required>
                                                <label for="non" class="form-check-label mx-2">Non</label>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Select pour choisir une plannification -->
                                    <select id="plan_select" name="sous_plannification_id" class="form-select" {{ old('is_sous_plannification') == 0 ? 'disabled' : '' }}>
                                        <option id="aucun" value="">Sélectionner une plannification</option>
                                        <!-- Les options seront générées dynamiquement -->
                                    </select>
                                    @error('sous_plannification_id')
                                    <div class="alert alert-danger my-2">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mt-2 text-justify">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-plus-circle"></i> Ajouter
                                    </button>
                                </div>
                            </div> <!-- end container -->
                        </div>
                    </form> <!-- end form -->

                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Liste des plannifications
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="row justify-content-end">
                            <div class="d-flex col-md my-3 ">
                                <select class="form-select float-end" name="formation_id" id="formation_id">
                                    <option value="aucun">Sélectionner une formation</option>
                                    @foreach ($formations as $formation)
                                    <option value="{{ $formation->id }}">{{ $formation->nom }}</option>
                                    @endforeach
                                </select>
                                <form action="" id="form-print" class="mx-2 col-md-2" method="get">
                                    <button class="btn btn-light waves-effect waves-light me-2" title="Exporter" type="submit">
                                        <i class="bi bi-file-earmark-pdf-fill"></i>
                                        <span>Exporter</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0 plannification-table">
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
                                    <tr>
                                        <td colspan="5" class="text-center">Aucune donnée disponible</td>
                                    </tr>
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
<div class="modal fade" id="exampleModal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <!-- Le contenu dynamique du modal sera inséré ici via AJAX -->
            <div class="text-center py-5">
                <div class="spinner-border text-secondary" role="status">
                    <span class="visually-hidden">Chargement des sous plannifications ...</span>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        var is_s_p;
        let plannifications = [];
        let sous_plannifications = [];
        let formationDates = {};
        let plannif = '';
        let formation;

        // Désactiver le select au chargement
        $('#plan_select').prop('disabled', true);

        $('input[name="is_sous_plannification"]').on('change', function() {
            if ($('#oui').is(':checked')) {
                // Activer le select lorsque "Oui" est sélectionné
                $('#plan_select').prop('disabled', false);
            } else {
                // Désactiver le select lorsque "Non" est sélectionné et remettre l'option par défaut
                $('#plan_select').val(''); // Sélectionne l'option par défaut (valeur vide)
                $('#plan_select').prop('disabled', true);
            }
        });


        // $('#formation').on('change', function() {
        //     let formation_id = $(this).val();
        //     formation = formation_id;
        //     if (formation_id) {
        //         $.ajax({
        //             url: '{{ route("get-formation-info", ":formation_id") }}'.replace(':formation_id', formation_id)
        //             , method: 'GET'
        //             , dataType: 'json'
        //             , success: function(response) {
        //                 if (response.formationinfos) {
        //                     $('#plan_select').empty().append(response.html2);
        //                     formationDates.date_debut = response.formationinfos.date_debut;
        //                     formationDates.date_fin = response.formationinfos.date_fin;
        //                 }
        //                 if (response.plannifications) {
        //                     plannifications = response.plannifications;
        //                 }
        //             }
        //             , error: function(xhr) {
        //                 console.log('Erreur:', xhr.responseText);
        //             }
        //         });
        //     }
        // });

        $('#formation_id').on('change', function() {
            let formation_id = $(this).val();
            formation = formation_id;
            if (formation_id) {
                $.ajax({
                    url: '{{ route("get-formation-info", ":formation_id") }}'.replace(':formation_id', formation_id)
                    , method: 'GET'
                    , dataType: 'json'
                    , success: function(response) {
                        if ($.fn.DataTable.isDataTable('.plannification-table')) {
                            $('.plannification-table').DataTable().destroy();
                        }

                        $('#plannification-list').html(response.html);

                        $('.plannification-table').DataTable({});
                    }
                    , error: function(xhr) {
                        console.log('Erreur:', xhr.responseText);
                    }
                });
            } else {
                $('#plannification-list').empty();
                $('#plannification-table').append('<tr><td colspan="5" class="text-center">Aucune formation selectionnée</td></tr>');
            }
        });

        // function verification(plannifications, date_debut, date_fin) {
        //     // Vérification des conflits
        //     let hasConflict = false;
        //     let formationConflict = false;
        //     let conflictPlannifName = '';

        //     let newDateDebut = new Date(date_debut).getTime();
        //     let newDateFin = new Date(date_fin).getTime();
        //     let formationDateDebut = new Date(formationDates.date_debut).getTime();
        //     let formationDateFin = new Date(formationDates.date_fin).getTime();

        //     // Vérification que la nouvelle plannification se trouve dans les dates de la formation
        //     if (newDateDebut < formationDateDebut || newDateFin > formationDateFin) {
        //         formationConflict = true;
        //     } else {
        //         // Boucle à travers les plannifications existantes pour vérifier les conflits
        //         for (let i = 0; i < plannifications.length; i++) {
        //             let plannification = plannifications[i];
        //             let plannifDateDebut = new Date(plannification.date_debut).getTime();
        //             let plannifDateFin = new Date(plannification.date_fin).getTime();

        //             // Condition de conflit : chevauchement des dates
        //             if (
        //                 (newDateDebut >= plannifDateDebut && newDateDebut <= plannifDateFin) || // Début dans la période d'une plannification existante
        //                 (newDateFin >= plannifDateDebut && newDateFin <= plannifDateFin) || // Fin dans la période d'une plannification existante
        //                 (newDateDebut <= plannifDateDebut && newDateFin >= plannifDateFin) // La nouvelle plannification englobe une plannification existante
        //             ) {
        //                 conflictPlannifName = plannification.nom;
        //                 hasConflict = true;
        //                 break;
        //             }
        //         }
        //     }

        //     // Affichage des notifications en cas de conflit
        //     if (formationConflict) {
        //         showNotification('warning', 'Avertissement', 'Les dates de plannification doivent être comprises entre les dates de début et de fin de la formation.');
        //     } else if (hasConflict) {
        //         showNotification('warning', 'Avertissement', 'Les dates de la nouvelle plannification entrent en conflit avec les dates de la plannification « ' + conflictPlannifName + ' » de la formation sélectionnée.');
        //     }

        //     // Retourner false si un conflit a été trouvé, true sinon
        //     return !formationConflict && !hasConflict;
        // }


        $('#formation').on('change', function() {
            let formation_id = $(this).val();
            formation = formation_id;
            if (formation_id) {
                $.ajax({
                    url: '{{ route("get-formation-info", ":formation_id") }}'.replace(':formation_id', formation_id)
                    , method: 'GET'
                    , dataType: 'json'
                    , success: function(response) {
                        if (response.formationinfos) {
                            $('#plan_select').empty().append(response.html2);
                            formationDates.date_debut = response.formationinfos.date_debut;
                            formationDates.date_fin = response.formationinfos.date_fin;
                        }
                        if (response.plannifications) {
                            plannifications = response.plannifications;
                        }
                    }
                    , error: function(xhr) {
                        console.log('Erreur:', xhr.responseText);
                    }
                });
            }
        });

        $('#plannificationForm').on('submit', function(e) {
            e.preventDefault();

            // Vérifier si une formation est sélectionnée
            if ($('#formation').val() === 'aucun') {
                showNotification('error', 'Erreur', 'Veuillez choisir une formation');
                return;
            }

            toggleSpinner(true);

            let date_debut = $('#date_debut').val();
            let date_fin = $('#date_fin').val();
            let nom = $('#nom').val();

            // Vérification des champs requis
            if (nom === '') {
                showNotification('error', 'Erreur', 'Veuillez entrer un nom.');
                toggleSpinner(false);
                return;
            } else if (date_debut === '') {
                showNotification('error', 'Erreur', 'Veuillez sélectionner la date de début.');
                toggleSpinner(false);
                return;
            } else if (date_fin === '') {
                showNotification('error', 'Erreur', 'Veuillez sélectionner la date de fin.');
                toggleSpinner(false);
                return;
            }

            let newDateDebut = new Date(date_debut).getTime();
            let newDateFin = new Date(date_fin).getTime();
            let formationDateDebut = new Date(formationDates.date_debut).getTime();
            let formationDateFin = new Date(formationDates.date_fin).getTime();

            // Vérification que la planification est dans les dates de la formation
            if (newDateDebut < formationDateDebut || newDateFin > formationDateFin) {
                showNotification('warning', 'Avertissement', 'Les dates de planification doivent être comprises entre les dates de début et de fin de la formation.');
                toggleSpinner(false);
                return;
            }

            // Vérification pour la sous-plannification si "oui" est coché
            if ($('#oui').is(':checked')) {
                let selectedPlan = $('#plan_select').val();
                if (!selectedPlan) {
                    showNotification('warning', 'Avertissement', 'Veuillez sélectionner la planification parent.');
                    toggleSpinner(false);
                    return;
                }

                let parentDateDebut = new Date($('#plan_select option:selected').data('date-debut')).getTime();
                let parentDateFin = new Date($('#plan_select option:selected').data('date-fin')).getTime();

                if (newDateDebut < parentDateDebut || newDateFin > parentDateFin) {
                    showNotification('warning', 'Avertissement', 'Les dates de la sous-plannification doivent être comprises entre les dates du parent.');
                    toggleSpinner(false);
                    return;
                }

                let hasConflict = false;

                plannifications.forEach(function(plannification) {
                    let sousPlannifications = plannification.sous_plannification;
                    let sousPlannicationConflict = '';
                    sousPlannifications.forEach(function(sousPlannification) {
                        let existingDateDebut = new Date(sousPlannification.date_debut).getTime();
                        let existingDateFin = new Date(sousPlannification.date_fin).getTime();

                        // Vérification stricte de conflit : pas de chevauchement partiel ou complet
                        if (
                            (newDateDebut < existingDateFin && newDateFin > existingDateDebut)
                        ) {
                            hasConflict = true;
                            s
                        }
                    });
                });

                if (hasConflict) {
                    showNotification('warning', 'Avertissement', 'Les dates de la nouvelle sous-plannification entrent en conflit avec les dates de la sous-plannification');
                    toggleSpinner(false);
                    return;
                }
            }

            // Vérification des planifications si "non" est checké (planification principale)
            if ($('#non').is(':checked')) {
                let hasConflict = false;
                let conflictPlannifName = '';

                plannifications.forEach(function(plannification) {
                    let plannifDateDebut = new Date(plannification.date_debut).getTime();
                    let plannifDateFin = new Date(plannification.date_fin).getTime();

                    // Vérification stricte de conflit : pas de chevauchement partiel ou complet
                    if (
                        (newDateDebut < plannifDateFin && newDateFin > plannifDateDebut)
                    ) {
                        conflictPlannifName = plannification.nom;
                        hasConflict = true;
                        return false; // Arrêter la boucle en cas de conflit
                    }
                });

                if (hasConflict) {
                    showNotification('warning', 'Avertissement', 'Les dates de la nouvelle planification entrent en conflit avec celles de la planification « ' + conflictPlannifName + ' ».');
                    toggleSpinner(false);
                    return;
                }
            }

            // Si tout est bon, soumettre le formulaire
            this.submit();
        });

        // Fonction pour activer/désactiver le spinner
        function toggleSpinner(isLoading) {
            if (isLoading) {
                $('#icon').removeClass('fa fa-plus-circle').addClass('spinner-border spinner-border-sm');
            } else {
                $('#icon').removeClass('spinner-border spinner-border-sm').addClass('fa fa-plus-circle');
            }
        }


        // Fonction pour activer/désactiver le spinner
        function toggleSpinner(isLoading) {
            if (isLoading) {
                $('#icon').removeClass('fa fa-plus-circle').addClass('spinner-border spinner-border-sm');
            } else {
                $('#icon').removeClass('spinner-border spinner-border-sm').addClass('fa fa-plus-circle');
            }
        }

        function toggleSpinner(isLoading) {
            if (isLoading) {
                $('#icon').removeClass('fa fa-plus-circle').addClass('spinner-border spinner-border-sm');
            } else {
                $('#icon').removeClass('spinner-border spinner-border-sm').addClass('fa fa-plus-circle');
            }
        }


        $('body').on('click', '.showModal', function(e) {
            let plannifId = $(this).data('id');

            $.ajax({
                url: "{{ route('sous_plannification', ['id' => ':id']) }}".replace(':id', plannifId)
                , type: 'GET'
                , data: {
                    id: plannifId
                }
                , beforeSend: function() {
                    // Afficher le loader avant que la requête ne démarre
                    $('#loader').show();
                }
                , success: function(response) {
                    if (response.success) {
                        $('#exampleModal').modal('show');
                        $('#exampleModal .modal-content').html(response.html);
                    } else {
                        showNotification('warning', 'Avertissement', response.message);
                    }
                }
                , complete: function() {
                    // Masquer le loader après la fin de la requête (réussie ou non)
                    $('#loader').hide();
                }
                , error: function(xhr) {
                    console.log('Erreur:', xhr.responseText);
                }
            });
        });

        $('#form-print').on('submit', function(e) {
            e.preventDefault();

            let formation_id = $('#formation_id').val();
            if (!formation_id) {
                showNotification('warning', 'Avertissement', 'Veuillez sélectionner une formation avant de télécharger le PDF.');
                return;
            }

            // Création du formulaire dynamique et soumission avec le jeton CSRF
            $('<form>', {
                    'action': "{{ route('download.plannification.pdf') }}"
                    , 'method': 'GET'
                })
                .append($('<input>', {
                    'type': 'hidden'
                    , 'name': 'formation'
                    , 'value': formation_id
                }))
                .append($('<input>', {
                    'type': 'hidden'
                    , 'name': '_token'
                    , 'value': '{{ csrf_token() }}'
                }))
                .appendTo('body').submit();
        });

        $('#date_debut').on('change', function() {
            $('#date_fin').attr('min', $(this).val());
        });

        $('#date_fin').on('change', function() {
            $('#date_debut').attr('max', $(this).val());
        });
    });

</script>
@endsection
