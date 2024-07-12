@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'emploie du temps')

    <div class="page-content">
        <div class="container-fluid">
            @if (session('success') || session('error'))
                <div class="alert @if (session('success')) alert-success @elseif (session('error')) alert-danger @endif alert-dismissible fade show" role="alert">
                    <i class="mdi mdi-check-all me-2"></i>
                    {{ session('success') ?? session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Emplois du Temps</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Emplois du Temps</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Liste des Emplois du Temps</h4>
                        </div>
                        <div class="card-body">
                            <div class="d-flex flex-row mb-2">
                                <div>
                                    <label for="formationSelect">Formation</label>
                                    <select class="form-select" id="formationSelect">
                                        <option value="">Sélectionner une formation</option>
                                        @foreach($formations as $formation)
                                            <option value="{{ $formation->id }}">{{ $formation->nom }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="ms-2">
                                    <label for="moduleSelect">Module</label>
                                    <select class="form-select" id="moduleSelect">
                                        <option value="">Sélectionner un module</option>
                                    </select>
                                </div>
                                <div class="ms-2">
                                    <label for="periodeSelect">Période</label>
                                    <select class="form-select" id="periodeSelect">
                                        <option value="">Sélectionner une période</option>
                                        @foreach($periodes as $periode)
                                            <option value="{{ $periode->id }}">{{ $periode->nom }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="ms-2">
                                    <label for="dateDebut">Date début</label>
                                    <input type="date" class="form-control" id="dateDebut">
                                </div>
                                <div class="ms-2">
                                    <label for="dateFin">Date fin</label>
                                    <input type="date" class="form-control" id="dateFin">
                                </div>
                                <div class="ms-2">
                                    <a href="{{route('gestion-emploie-du-temps')}}" class="btn btn-primary" >Ajouter</a>
                                </div>
                            </div>

                            <div class="table-responsive" id="">
                                <table class="table table-bordered">
                                    <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Formation</th>
                                        <th>Module</th>
                                        <th>Période</th>
                                        <th>Date Début</th>
                                        <th>Date Fin</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody id="timetableTable" >
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            function fetchModules(formationId) {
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
                }
            }

            function fetchTimetables() {
                let formationId = $('#formationSelect').val();
                let moduleId = $('#moduleSelect').val();
                let periodeId = $('#periodeSelect').val();
                let dateDebut = $('#dateDebut').val();
                let dateFin = $('#dateFin').val();


                $.ajax({
                    type: 'post',
                    url: '{{ route("filter-emplois-du-temps") }}',
                    data: {
                        formation_id: formationId,
                        module_id: moduleId,
                        periode_id: periodeId,
                        date_debut: dateDebut,
                        date_fin: dateFin,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {

                            $('#timetableTable').empty()
                            $('#timetableTable').append(response.html);
                        }
                    }
                });
            }

            $('#formationSelect').on('change', function() {
                let formationId = $(this).val();
                fetchModules(formationId);
                fetchTimetables();
            });

            $('#moduleSelect').on('change', function() {
                fetchTimetables();
            });

            $('#periodeSelect').on('change', function() {
                fetchTimetables();
            });

            $('#dateDebut, #dateFin').on('change', function() {
                fetchTimetables();
            });
        });
    </script>
@endsection
