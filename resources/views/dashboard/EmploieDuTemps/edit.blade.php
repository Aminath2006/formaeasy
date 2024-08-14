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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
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
                            <div class="d-flex flex-row mb-2">
                                <div class="mb-3">
                                    <label for="formation">Formation</label>
                                    <select id="formation" name="formation_id" class="form-select">
                                        @foreach($formations as $formation)
                                            <option value="{{ $formation->id }}" {{ $formation->id == $emploiDuTemps->formation_id ? 'selected' : '' }}>{{ $formation->nom }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="module">Module</label>
                                    <select id="module" name="module_id" class="form-select">
                                        @foreach($modules as $module)
                                            <option value="{{ $module->id }}" {{ $module->id == $emploiDuTemps->module_id ? 'selected' : '' }}>{{ $module->nom }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="periode">Période</label>
                                    <select id="periode" name="periode_id" class="form-select">
                                        @foreach($periodes as $periode)
                                            <option value="{{ $periode->id }}" {{ $periode->id == $emploiDuTemps->plannification_id ? 'selected' : '' }}>{{ $periode->nom }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="date_debut">Date début</label>
                                    <input id="date_debut" type="date" class="form-control" name="date_debut" value="{{ $emploiDuTemps->date_debut }}">
                                </div>

                                <div class="mb-3">
                                    <label for="date_fin">Date fin</label>
                                    <input id="date_fin" type="date" class="form-control" name="date_fin" value="{{ $emploiDuTemps->date_fin }}">
                                </div>

                                <div class="d-flex justify-content-center ms-2" style="margin-top: 27px">
                                    <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#staticBackdrop" style="height: 40px">Configurer</button>
                                </div>

                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered nowrap w-100" id="notesTable">
                                    <thead>
                                    <tr>
                                        @foreach($joursDeLaSemaine as $jour)
                                            <th data-id-jours="{{ $jour->id }}">{{ $jour->nom }}</th>
                                        @endforeach
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($joursDeLaSemaine as $jour)
                                        <tr>
                                            @foreach($emploiDuTemps->details->where('jours_id', $jour->id) as $detail)
                                                <td>
                                                    <div class="programme-item">
                                                        <div class="programme-details">
                                                            <p class="programme-cours">{{ $detail->cours->nom }}</p>
                                                            <span class="programme-heure">{{ $detail->heure_debut }} - {{ $detail->heure_fin }}</span>
                                                            <p class="programme-salle">Salle {{ $detail->salle->nom }}</p>
                                                        </div>
                                                        <div class="programme-actions">
                                                            <button class="btn btn-danger btn-sm remove-programme" data-jour="{{ $jour->id }}" data-index="{{ $loop->index }}">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-4">
                                <form action="{{ route('emplois_du_temps.update', $emploiDuTemps->id) }}" method="post">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-primary" id="saveButton">Enregistrer</button>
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

    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg ">
            <div class="modal-content   ">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel"><span id="titre-formation" ></span> </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div>
                        <label for="">Jours</label>
                        <Select class="form-select jours" >
                            @foreach ($joursDeLaSemaine as $jour)
                                <option value="{{ $jour->id }}">{{ $jour->nom}}</option>
                            @endforeach

                        </Select>
                    </div>
                    <div>
                        <label for="">Cours</label>
                        <select class="form-select cours" name=""><option value=""> select... </option></select>
                    </div>
                    <div>
                        <label for="">Salles</label>
                        <select class="form-select salle mt-2" name="">
                            @foreach ($salles as $salle)
                                <option value="{{ $salle->id }}">{{ $salle->nom}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row mb-2" >
                        <div class="col-md-6" >
                            <label for=""> Heur debut </label>
                            <input class="form-control heureDebut " type="time" min="07:00" max="21:00" >
                        </div>
                        <div class="col-md-6" >
                            <label for=""> Heur fin </label>
                            <input class="form-control heureFin " type="time" min="07:00" max="21:00" >
                        </div>
                    </div>
                    <div class="mb-2" >
                        <p class="text-danger" id="message" ></p>
                    </div>
                    <div>
                        <button class="btn btn-primary  " id="add" >Valider</button>
                    </div>
                </div>

            </div>
        </div>
    </div>



@endsection


@section('scripts')
    <script>
        $(document).ready(function() {
            let dateDebutPeriode=''
            let dateFinPeriode=''
            let cours = []
            let joursSemaine = @json($joursDeLaSemaine);
            let data = joursSemaine.map(function (e) {
                return {
                    jour: e.id,
                    nomJours: e.nom,
                    programe: []
                };
            });

            function getNomCours(coursId) {
                let coursTrouve = cours.find(c => c.id == coursId);
                return coursTrouve ? coursTrouve.nom : 'Cours non trouvé';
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
                    $('#message').text('L\'heure de début ne peut pas être supérieure ou égale à l\'heure de fin.');
                    return;
                }

                // Vérifier si la durée n'est pas déjà prise par un autre cours
                let conflit = false;
                data.forEach(function(e) {
                    if (e.jour == jours) {
                        e.programe.forEach(function(prog) {
                            let progHeureDebutObj = new Date(`1970-01-01T${prog.heureDebut}:00`);
                            let progHeureFinObj = new Date(`1970-01-01T${prog.heureFin}:00`);

                            if ((heureDebutObj < progHeureFinObj && heureFinObj > progHeureDebutObj)) {
                                conflit = true;
                            }
                        });
                    }
                });

                if (conflit) {
                    $('#message').text('Il y a un conflit de temps avec un autre cours.');
                    return;
                }

                // Ajouter le programme
                let programe = { cours: cours, heureDebut: heureDebut, heureFin: heureFin, salle: salle };
                data.forEach(function(e) {
                    if (e.jour == jours) {
                        e.programe.push(programe);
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

                        // Charger les modules lorsque la formation est sélectionnée
                        $('#formationSelect').on('change', function() {
                        let formationId = $(this).val();
                        if (formationId) {
                        $.ajax({
                        type: 'GET',
                        url: '{{ route("get-ajax-modules-formation", ":id") }}'.replace(':id', formationId),
                        success: function(response) {
                        if (response.success) {
                        let moduleSelect = $('#moduleSelect');
                        moduleSelect.empty().append('<option value="">Sélectionner un module</option>');
                        response.module.forEach(function(module) {
                        moduleSelect.append('<option value="' + module.id + '">' + module.nom + '</option>');
                        });
                        }
                        }
                        });
                        } else {
                        $('#moduleSelect').empty().append('<option value="">Sélectionner un module</option>');
                        $('#cours').empty().append('<option value="">Sélect...</option>');
                        }
                        });

                        // Charger les périodes lorsque le module est sélectionné
                        $('#moduleSelect').on('change', function() {
                        let formationId = $('#formationSelect').val();
                        let moduleId = $(this).val();
                        if (formationId && moduleId) {
                        $.ajax({
                        type: 'POST',
                        url: '{{ route("get-ajax-cours-modules-formation") }}',
                        data: {
                        formationId: formationId,
                        moduleId: moduleId,
                        _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                        if (response.success) {
                        cours= response.cours
                        let coursSelect = $('.cours');
                        coursSelect.empty().append('<option value="">Select...</option>');
                        response.cours.forEach(function(cours) {
                        coursSelect.append('<option value="' + cours.id + '">' + cours.nom + '</option>');
                        });
                        }
                        }
                        });
                        } else {
                        $('#cours').empty().append('<option value="">Sélect...</option>');
                        }
                        });

                        $('#periodeSelect').on('change', function() {
                        let formationId = $('#formationSelect').val();
                        let moduleId = $(this).val();
                        let periodeId= $('#periodeSelect').val();
                        if (formationId && moduleId && periodeId) {
                        $.ajax({
                        type: 'GET',
                        url: '{{ route("get-ajax-planification", ":id") }}'.replace(':id', periodeId),
                        success: function(response) {
                        if (response.success) {
                        dateDebutPeriode= response.periode.date_debut
                        dateFinPeriode= response.periode.date_fin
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

                        function checkEmploieduTemps() {
                        let result = false
                        $.ajax({
                        type: 'POST',
                        url: '{{ route("check-emploi-du-temps") }}',
                        data: {
                        formation_id: $('#formationSelect').val(),
                        module_id: $('#moduleSelect').val(),
                        date_debut: $('#date-debut').val(),
                        date_fin: $('#date-fin').val(),
                        _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                        if (response.emplois_du_temps.length > 0) {
                        result = true

                        }
                        },
                        error: function(xhr, status, error) {
                        console.error('Erreur lors de la vérification des emplois du temps :', error);
                        }
                        });
                        return result;
                        }

                        $('#saveButton').on('click', function(event) {
                        event.preventDefault();
                        let formation_id = $('#formationSelect').val()
                        let module_id = $('#moduleSelect').val()
                        let periode_id = $('#periodeSelect').val()
                        let date_debut = $('#date-debut').val()
                        let date_fin = $('#date-fin').val()

                        let dateDebutObj = new Date(date_debut);
                        let dateFinObj = new Date(date_fin);
                        let dateDebutPeriodeObj = new Date(dateDebutPeriode);
                        let dateFinPeriodeObj = new Date(dateFinPeriode);

                        if (!formation_id || !module_id || !periode_id) {
                        alert('Veuillez sélectionner la formation, le module et la période.');
                        return;
                        }

                        if (!date_debut || !date_fin) {
                        alert('Veuillez sélectionner les dates de début et de fin.');
                        return;
                        }

                        if (dateDebutObj >= dateFinObj) {
                        alert('La date de début doit être inférieure à la date de fin.');
                        return;
                        }

                        if (dateDebutObj < dateDebutPeriodeObj || dateFinObj > dateFinPeriodeObj) {
                        alert('Les dates de début et de fin doivent être comprises dans la période sélectionnée.');
                        return;
                        }

                        if (checkEmploieduTemps())
                        {
                        alert('Il y a des conflits d\'emplois du temps pour cette période.');
                        return;
                        }

                        let emploiDuTempsData = {
                        formation_id: formation_id,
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
