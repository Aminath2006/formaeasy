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
                                <label for="formationSelect">Module</label>
                                <select class="form-select" id="moduleSelect">
                                    <option value="0">Tout les modules</option>
                                    @foreach ($formation_modules as $formation_module)
                                        <option value="{{ $formation_module['id'] }}">
                                            {{ $formation_module['form_mod'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="ms-2">
                                <label for="periodeSelect">Période</label>
                                <select class="form-select" id="periodeSelect">
                                    <option value="">Sélectionner une période</option>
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
                                <tbody id="timetableTable">
                                    @forelse ($emploisDuTemps as $emploi)
                                        <tr>
                                            <td>{{ $emploi->nom }}</td>
                                            <td>{{ $emploi->formation_module->formation->nom }}</td>
                                            <td>{{ $emploi->formation_module->module->nom }}</td>
                                            <td>{{ $emploi->periode->nom }}</td>
                                            <td>{{ $emploi->date_debut }}</td>
                                            <td>{{ $emploi->date_fin }}</td>
                                            <td>
                                                <a href="{{ route('show-emploie-du-temps', $emploi->id) }}"
                                                    class="btn btn-primary btn-sm" title="voir emploie du temp">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                @can('modifier-emploie-du-temps')
                                                    <a href="{{ route('afficher-emploie-du-temps', $emploi->id) }}"
                                                        class="btn btn-primary btn-sm" title="Modifier emploie du temp">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('delete-emploie-du-temps', $emploi->id) }}"
                                                        method="post">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm"
                                                            title="Supprimer emploie du temp">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endcan
                                                <a href="{{ route('pdf-emploie-du-temps', $emploi->id) }}"
                                                    class="btn btn-primary btn-sm  "><i
                                                        class=" fa fa-file-pdf "></i></a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée disponible</td>
                                        </tr>
                                    @endforelse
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
        function fetchModules() {
            let moduleId = $('#moduleSelect').val();
            if (moduleId) {
                $.ajax({
                    type: 'POST',
                    url: '{{ route('get-ajax-cours-modules-formation') }}',
                    data: {
                        moduleId: moduleId,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            let periodeSelect = $('#periodeSelect')
                            periodeSelect.empty().append(
                                '<option value="">Sélectionner une periode</option>');
                            response.periode.forEach(function(periode) {
                                periodeSelect.append('<option value="' + periode.id + '">' +
                                    periode.nom + '</option>');
                            });
                        }
                    }
                });
            } else {
                $('#periodeSelect').empty().append('<option value="">Sélect...</option>');
            }
        }

        function fetchTimetables() {

            let moduleId = $('#moduleSelect').val();
            let periodeId = $('#periodeSelect').val();
            let dateDebut = $('#dateDebut').val();
            let dateFin = $('#dateFin').val();


            $.ajax({
                type: 'post',
                url: '{{ route('filter-emplois-du-temps-etudiant') }}',
                data: {

                    module_id: moduleId,
                    periode_id: periodeId,
                    date_debut: dateDebut,
                    date_fin: dateFin,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        $('#timetableTable').empty()
                        if (response.html == '') {
                            $('#timetableTable').append(
                                '<tr><td colspan="7" class="text-center">Aucune donnée disponible</td></tr>'
                                );
                        } else {
                            $('#timetableTable').append(response.html);
                        }

                    }
                }
            });
        }


       $('#moduleSelect').on('change', function() {
           $('#periodeSelect').empty().append('<option value="">Sélectionner une periode</option>');
           $('#dateDebut').val('');
           $('#dateFin').val('');
           fetchTimetables();
           fetchModules()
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
