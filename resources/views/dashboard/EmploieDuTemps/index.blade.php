@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'emploie du temps')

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
                        <h4 class="mb-sm-0 font-size-18">Notes</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Notes</li>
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
                            <h4 class="card-title">Liste des Notes</h4>
                        </div>
                        <div class="card-body">
                            <div class="d-flex flex-row mb-2  " >
                                <div>
                                    <label for="">Formation</label>
                                    <Select class="form-select" id="formationSelect"  >
                                        <option value="" >Selectionner période</option>
                                        @foreach($formations as $formation)
                                            <option value="{{$formation->id}}">{{$formation->nom}}</option>
                                        @endforeach
                                    </Select>
                                </div>
                                <div class="ms-2  " >
                                    <label for="">Module</label>
                                    <Select class="form-select" id="moduleSelect"  >
                                        <option value="">Selectionner période</option>
                                    </Select>
                                </div>

                                <div class="ms-2" >
                                    <label for="">Période</label>
                                    <Select class="form-select" id="periodeSelect" >
                                        <option value="">Selectionner période</option>
                                        @foreach($periodes as $periode)
                                            <option value="{{$periode->id}}"> {{$periode->nom}} </option>
                                        @endforeach
                                    </Select>
                                </div>

                                <div class="ms-2">
                                    <label for="">Date début </label>
                                    <input type="date" class="form-control" id="date-debut" >
                                </div>
                                <div class="ms-2">
                                    <label for="">Date fin</label>
                                    <input type="date" class="form-control" id="date-fin" >
                                </div>

                            </div>
                            <div class="table-responsive" >
                                <table class="table table-bordered nowrap w-100" id="notesTable">
                                    <thead>
                                    <tr>
                                        <th>Heure</th>
                                        @foreach ($joursDeLaSemaine as $jour)
                                            <th data-id-jours="{{ $jour['id'] }}" >{{ $jour['nom'] }}</th>
                                        @endforeach
                                    </tr>
                                    </thead>
                                    <tbody id="listNote">
                                    @for ($heure = 7; $heure < 21; $heure++)
                                        <tr>
                                            <td><input class="form-control" type="text" value="{{ $heure }}H à {{ $heure + 1 }}H"></td>
                                            @foreach ($joursDeLaSemaine as $jour)
                                                <td>
                                                    <select class="form-select cours " name="" ><option value=""> select... </option></select>
                                                    <select class="form-select salle mt-2 " name="" >
                                                        <option value=""> salle... </option>
                                                        @foreach($salles as $salle )
                                                            <option value="{{$salle->id}}"> {{$salle->nom}} </option>
                                                        @endforeach
                                                    </select>
                                                </td>

                                            @endforeach
                                        </tr>
                                    @endfor

                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-4" >
                                <button class="btn btn-primary" id="saveButton" > Enregistrer </button>
                            </div>
                        </div>
                    </div>
                    <!-- end card -->

                </div>
            </div> <!-- end col -->
        </div> <!-- end row -->
    </div> <!-- container-fluid -->

@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // Charger les formations lors du chargement de la page
            {{--$.ajax({--}}
            {{--    type: 'GET',--}}
            {{--    url: '{{ route('get-formations') }}',--}}
            {{--    success: function(response) {--}}
            {{--        if (response.success) {--}}
            {{--            let formationSelect = $('#formationSelect');--}}
            {{--            formationSelect.empty().append('<option value="">Sélectionner une formation</option>');--}}
            {{--            response.formations.forEach(function(formation) {--}}
            {{--                formationSelect.append('<option value="' + formation.id + '">' + formation.name + '</option>');--}}
            {{--            });--}}
            {{--        }--}}
            {{--    }--}}
            {{--});--}}

            let dateDebutPeriode=''
            let dateFinPeriode=''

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

            let joursIds = {};

            // Récupérer les jours et leurs IDs au début
            $('#notesTable thead th').each(function(index) {
                if (index > 0) { // Ignorer la première colonne (Heure)
                    joursIds[index] = $(this).data('id-jours');
                }
            });



            $('#saveButton').on('click', function() {
                    let emploiDuTempsData = {
                        formation_id: $('#formationSelect').val(),
                        module_id: $('#moduleSelect').val(),
                        periode_id: $('#periodeSelect').val(),
                        date_debut: $('#date-debut').val(),
                        date_fin: $('#date-fin').val(),
                        _token: '{{ csrf_token() }}',
                        emploi_du_temps: []
                    };

                $('#listNote tr').each(function() {
                    let heure = $(this).find('input').val();
                    $(this).find('select.cours').each(function(index) {
                        let coursId = $(this).find('select.cours').val();
                        let salleId = $(this).find('select.salle').val();

                        // Vérifier si le cours a été sélectionné
                        if (coursId) {
                            emploiDuTempsData.emploi_du_temps.push({
                                heure: heure,
                                jour_id: jourId,
                                cours_id: coursId,
                                salle_id: salleId
                            });
                        }
                    });
                });


                    console.log(emploiDuTempsData)

                    {{--$.ajax({--}}
                    {{--    type: 'POST',--}}
                    {{--    url: '{{ route("emploi_du_temps.store") }}',--}}
                    {{--    data: emploiDuTempsData,--}}
                    {{--    success: function(response) {--}}
                    {{--        if (response.success) {--}}
                    {{--            alert('Emploi du temps ajouté avec succès.');--}}
                    {{--            // Mettre à jour la vue avec les nouvelles données, si nécessaire--}}
                    {{--        } else {--}}
                    {{--            alert(response.message);--}}
                    {{--        }--}}
                    {{--    }--}}
                    {{--});--}}
                });



        });




    </script>
@endsection
