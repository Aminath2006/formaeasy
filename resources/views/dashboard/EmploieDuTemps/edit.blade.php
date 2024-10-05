@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'Modifier emploi du temps')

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

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Modifier emploi du temps</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Emploi du temps</a></li>
                                <li class="breadcrumb-item active">Modifier emploi du temps</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Détails de l'emploi du temps</h4>
                        </div>
                        <div class="card-body">
                            <div class=" row ">
                                <div class="col-md-4" >
                                    <label for="">Module</label>
                                    <Select class="form-select" id="moduleSelect">
                                        <option value="">Selectionner module</option>
                                        @foreach ($formation_modules as $formation_module)
                                            <option value="{{ $formation_module->id }}"
                                                {{ $formation_module->id == $emploiDuTemps->formation_module_id ? 'selected' : '' }}>
                                                {{ $formation_module->formation->nom . '-' . $formation_module->module->nom }}
                                            </option>
                                        @endforeach
                                    </Select>
                                </div>

                                <div class="col-md-4" >
                                    <label for="periode">Période</label>
                                    <select id="periodeSelect" name="periode_id" class="form-select">
                                        @foreach ($periodes as $periode)
                                            <option value="{{ $periode->id }}"
                                                {{ $periode->id == $emploiDuTemps->plannification_id ? 'selected' : '' }}>
                                                {{ $periode->nom }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4" >
                                    <label for="date_debut">Date début</label>
                                    <input type="date" class="form-control" id="date-debut" name="date_debut"
                                           value="{{ $emploiDuTemps->date_debut }}">
                                </div>

                                <div class="col-md-4" >
                                    <label for="date_fin">Date fin</label>
                                    <input type="date" id="date-fin" class="form-control" name="date_fin"
                                           value="{{ $emploiDuTemps->date_fin }}">
                                </div>

                                <div class="col-md-4" style="margin-top: 27px">
                                    <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#staticBackdrop"
                                            style="height: 40px"> <i class="fa fa-plus-circle"></i> Ajouter un programme</button>
                                </div>
                            </div>
                            <div class="table-responsive mt-2 ">
                                <table class="table table-bordered " id="notesTable">
                                    <thead>
                                    <tr>
                                        @foreach ($joursDeLaSemaine as $jour)
                                            <th data-id-jours="{{ $jour->id }}">{{ $jour->nom }}</th>
                                        @endforeach
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr id="listPrograme">
                                      <td colspan="5" >aucune donnée disponible</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-4">
                                <form action="{{ route('update-emploie-du-temps', $emploiDuTemps->id) }}" method="post">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-primary" id="saveButton"> <i class="fa fa-save" ></i> Enregistrer</button>
                                    <input type="hidden" id="tabData" name="tabData">
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- end card -->

                </div>
            </div> <!-- end col -->
        </div> <!-- end row -->
    </div> <!-- container-fluid -->

    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
         aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg ">
            <div class="modal-content   ">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel"><span id="titre-formation"></span> </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div>
                        <label for="">Jours</label>
                        <Select class="form-select jours">
                            @foreach ($joursDeLaSemaine as $jour)
                                <option value="{{ $jour->id }}">{{ $jour->nom }}</option>
                            @endforeach

                        </Select>
                    </div>
                    <div>
                        <label for="">Cours</label>
                        <select class="form-select cours" name="">
                            <option value=""> select... </option>
                        </select>
                    </div>
                    <div>
                        <label for="">Salles</label>
                        <select class="form-select salle mt-2" name="">
                            @foreach ($salles as $salle)
                                <option value="{{ $salle->id }}">{{ $salle->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <label for=""> Heur debut </label>
                            <input class="form-control heureDebut " type="time" min="07:00" max="21:00">
                        </div>
                        <div class="col-md-6">
                            <label for=""> Heur fin </label>
                            <input class="form-control heureFin " type="time" min="07:00" max="21:00">
                        </div>
                    </div>
                    <div class="mb-2">
                        <p class="text-danger" id="message"></p>
                    </div>
                    <div>
                        <button class="btn btn-primary  " id="add">Valider</button>
                    </div>
                </div>

            </div>
        </div>
    </div>



@endsection


@section('scripts')
    <script>
        $(document).ready(function() {
            let dateDebutPeriode = ''
            let dateFinPeriode = ''
            let listecours = []
            let joursSemaine = @json($joursDeLaSemaine);
            let data = joursSemaine.map(function(e) {
                return {
                    jour: e.id,
                    nomJours: e.nom,
                    programe: []
                };
            });

            function getCours(moduleId) {

                $.ajax({
                    type: 'POST',
                    url: '{{ route('get-ajax-cours-modules-formation') }}',
                    data: {
                        moduleId: moduleId,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            listecours = response.cours
                            let coursSelect = $('.cours');
                            let periodeSelect = $('#periodeSelect')
                            coursSelect.empty().append('<option value="">Select...</option>');
                            periodeSelect.empty().append('<option value="">Select...</option>');
                            response.cours.forEach(function(cours) {
                                coursSelect.append('<option value="' + cours.cours.id + '">' +
                                    cours.cours.nom + '</option>');
                            });
                            response.periode.forEach(function(periode) {
                                periodeSelect.append('<option value="' + periode.id + '">' +
                                    periode.nom + '</option>');
                            });
                        }
                    }
                });

            }

            function chargement(moduleId) {

                $.ajax({
                    type: 'POST',
                    url: '{{ route('get-ajax-cours-modules-formation') }}',
                    data: {
                        moduleId: moduleId,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            listecours = response.cours
                            let details = @json($emploiDuTemps->details);
                            details.forEach(function(detail) {
                                data.forEach(function(e) {
                                    if (e.jour == detail.jours_id) {
                                        e.programe.push({
                                            cours: detail.cours_id,
                                            salle: detail.salle_id,
                                            heureDebut: detail.heure_debut,
                                            heureFin: detail.heure_fin
                                        });
                                    }
                                });
                            });

                            afficherProgrammes();

                            let coursSelect = $('.cours');
                            coursSelect.empty().append('<option value="">Select...</option>');
                            response.cours.forEach(function(cours) {
                                coursSelect.append('<option value="' + cours.cours.id + '">' +
                                    cours.cours.nom + '</option>');
                            });
                        }
                    }
                });

            }

            chargement({{ $emploiDuTemps->formation_module_id }})

            function getNomCours(coursId) {
                let coursTrouve = listecours.find(c => c.cours.id == coursId);
                return coursTrouve ? coursTrouve.cours.nom : 'Cours non trouvé';
            }

            $('#add').on('click', function() {
                let cours = $('.cours').val();
                let jours = $('.jours').val();
                let heureDebut = $('.heureDebut').val();
                let heureFin = $('.heureFin').val();
                let salle = $('.salle').val();

                // Vérifier si tous les champs sont remplis
                if (!cours || !jours || !heureDebut || !heureFin || !salle) {
                    $('#message').text('Veuillez remplir tous les champs avant de soumettre.');
                    return;
                }

                // Convertir les heures en objets Date pour comparaison
                let heureDebutObj = new Date(`1970-01-01T${heureDebut}:00`);
                let heureFinObj = new Date(`1970-01-01T${heureFin}:00`);

                // Vérifier si l'heure de début est supérieure à l'heure de fin
                if (heureDebutObj >= heureFinObj) {
                    $('#message').text(
                        'L\'heure de début ne peut pas être supérieure ou égale à l\'heure de fin.');
                    return;
                }

                // Vérifier si la durée n'est pas déjà prise par un autre cours
                // Vérifier si la durée n'est pas déjà prise par un autre cours dans la même salle
                let conflit = false;
                data.forEach(function(e) {
                    if (e.jour == jours) {
                        e.programe.forEach(function(prog) {
                            let progHeureDebutObj = new Date(
                                `1970-01-01T${prog.heureDebut}:00`);
                            let progHeureFinObj = new Date(
                                `1970-01-01T${prog.heureFin}:00`);

                            // Vérifier les conflits uniquement si la salle est la même
                            if (prog.salle == salle && (heureDebutObj < progHeureFinObj &&
                                heureFinObj > progHeureDebutObj)) {
                                conflit = true;
                            }
                        });
                    }
                });

                if (conflit) {
                    $('#message').text(
                        'Il y a un conflit de temps avec un autre cours dans la même salle.');
                    return;
                }


                // Ajouter le programme
                let programe = {
                    cours: cours,
                    heureDebut: heureDebut,
                    heureFin: heureFin,
                    salle: salle
                };
                data.forEach(function(e) {
                    if (e.jour == jours) {
                        e.programe.push(programe);
                        e.programe.sort(function(a, b) {
                            let heureDebutA = new Date(`1970-01-01T${a.heureDebut}:00`);
                            let heureDebutB = new Date(`1970-01-01T${b.heureDebut}:00`);
                            return heureDebutA - heureDebutB;
                        });
                    }
                });

                $('#message').text('Programme ajouté avec succès.');
                afficherProgrammes();
            });

            function afficherProgrammes() {
                $('#listPrograme').empty();

                let row = '';
                joursSemaine.forEach(function(jour) {
                    row += '<td>';
                    data.forEach(function(e) {
                        if (e.jour === jour.id) {
                            e.programe.forEach(function(prog) {
                                row += `
                            <div class="programme-item">
                                <div class="programme-details">
                                    <p class="programme-cours">${getNomCours(prog.cours)}</p>
                                    <span class="programme-heure">${prog.heureDebut} - ${prog.heureFin}</span>
                                    <p class="programme-salle">Salle ${prog.salle}</p>
                                </div>
                                <div class="programme-actions">
                                    <button class="btn btn-danger btn-sm remove-programme" data-jour="${e.jour}" data-index="${e.programe.indexOf(prog)}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        `;
                            });
                        }
                    });
                    row += '</td>';
                });

                $('#listPrograme').append(row);

                // Ajouter un événement pour supprimer un programme
                $('.remove-programme').on('click', function() {
                    let jour = $(this).data('jour');
                    let index = $(this).data('index');

                    data.forEach(function(e) {
                        if (e.jour == jour) {
                            e.programe.splice(index, 1);
                        }
                    });

                    afficherProgrammes();
                });
            }



            // Charger les périodes lorsque le module est sélectionné
            $('#moduleSelect').on('change', function() {
                let moduleId = $(this).val();
                if (moduleId) {
                    getCours(moduleId)
                } else {
                    $('#cours').empty().append('<option value="">Sélect...</option>');
                }
            });

            $('#periodeSelect').on('change', function() {
                let moduleId = $(this).val();
                let periodeId = $('#periodeSelect').val();
                if (moduleId && periodeId) {
                    $.ajax({
                        type: 'GET',
                        url: '{{ route('get-ajax-planification', ':id') }}'.replace(':id',
                            periodeId),
                        success: function(response) {
                            if (response.success) {
                                dateDebutPeriode = response.periode.date_debut
                                dateFinPeriode = response.periode.date_fin
                                $('#date-debut').val(response.periode.date_debut);
                                $('#date-fin').val(response.periode.date_fin);
                            }
                        }
                    });
                } else {
                    $('#date-debut').val('');
                    $('#date-fin').val('');
                }
            });

            async function checkEmploieduTemps() {
                try {
                    let response = await $.ajax({
                        type: 'POST',
                        url: '{{ route('check-emploi-du-temps') }}',
                        data: {
                            module_id: $('#moduleSelect').val(),
                            date_debut: $('#date-debut').val(),
                            date_fin: $('#date-fin').val(),
                            id_emploieDuTemps:{{$emploiDuTemps->id}},
                            _token: '{{ csrf_token() }}'
                        }
                    });

                    return response.result ? true : false;
                } catch (error) {
                    console.error('Erreur lors de la vérification des emplois du temps :', error);
                    return false;
                }
            }

            $('#saveButton').on('click', async function(event) {
                event.preventDefault();

                let module_id = $('#moduleSelect').val()
                let periode_id = $('#periodeSelect').val()
                let date_debut = $('#date-debut').val()
                let date_fin = $('#date-fin').val()

                let dateDebutObj = new Date(date_debut);
                let dateFinObj = new Date(date_fin);
                let dateDebutPeriodeObj = new Date(dateDebutPeriode);
                let dateFinPeriodeObj = new Date(dateFinPeriode);

                if (!module_id || !periode_id) {
                    showNotification('error','Erreur','Veuillez sélectionner la formation, le module et la période.');
                    return;
                }

                if (!date_debut || !date_fin) {
                    showNotification('error','Erreur','Veuillez sélectionner les dates de début et de fin.');
                    return;
                }

                if (dateDebutObj >= dateFinObj) {
                    showNotification('error','Erreur','La date de début doit être inférieure à la date de fin.');
                    return;
                }

                if (dateDebutObj < dateDebutPeriodeObj || dateFinObj > dateFinPeriodeObj) {
                    showNotification('error','Erreur',
                        'Les dates de début et de fin doivent être comprises dans la période sélectionnée.');
                    return;
                }


                let conflit = await checkEmploieduTemps();
                if (conflit) {
                    showNotification('error', 'Erreur','Il y a des conflits d\'emplois du temps pour cette période.');
                    return;  // Arrête l'exécution si un conflit est détecté
                }


                let emploiDuTempsData = {
                    module_id: module_id,
                    periode_id: periode_id,
                    date_debut: date_debut,
                    date_fin: date_fin,
                    _token: '{{ csrf_token() }}',
                    emploi_du_temps: data
                };


                $('#tabData').val(JSON.stringify(emploiDuTempsData));
                $(this).closest('form').submit();

            });

        });
    </script>
@endsection
