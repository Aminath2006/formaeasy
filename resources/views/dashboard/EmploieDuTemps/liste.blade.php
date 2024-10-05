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
                    <h4 class="mb-sm-0 font-size-18"> Liste emplois du Temps</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Emplois du Temps</a></li>
                            <li class="breadcrumb-item active">Liste emplois du Temps</li>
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
                        <form action="" method="get">
                            <div class="row mb-2">
                                <div class="col-md-4">
                                    <label for="formationSelect">Module</label>
                                    <select class="form-select" id="moduleSelect" name="module_id">
                                        <option value="">Tous les modules</option>
                                        @foreach ($formation_modules as $formation_module)
                                            <option value="{{ $formation_module->id }}"
                                                {{ request('module_id') == $formation_module->id ? 'selected' : '' }}>
                                                {{ $formation_module->formation->nom . '-' . $formation_module->module->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label for="periodeSelect">Période</label>
                                    <select class="form-select" id="periodeSelect" name="periode_id">
                                        <option value="">Sélectionner une période</option>
                                        @foreach ($periodes as $periode)
                                            <option value="{{ $periode->id }}"
                                                {{ request('periode_id') == $periode->id ? 'selected' : '' }}>
                                                {{ $periode->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label for="dateDebut">Date début</label>
                                    <input type="date" class="form-control" id="date_debut" name="date_debut"
                                           value="{{ request('date_debut') }}">
                                </div>

                                <div class="col-md-4">
                                    <label for="dateFin">Date fin</label>
                                    <input type="date" class="form-control" id="date_fin" name="date_fin"
                                           value="{{ request('date_fin') }}">
                                </div>
                            </div>

                            <div class="d-flex flex-row">
                                <div>
                                    <button class="btn btn-primary" name="filter"><i class="bx bx-filter-alt me-2"></i> Filtrer</button>
                                </div>
                                <div class="ms-2">
                                    <button class="btn btn-primary" title="Réinitialiser le Filtre" type="submit" name="reset">
                                        <i class="fa fa-sync-alt"></i> <span>Réinitialiser</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                        <div class="table-responsive mt-2" id="">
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
                                            <td class="d-flex">
                                                <a href="{{ route('afficher-emploie-du-temps', $emploi->id) }}"
                                                    class="btn btn-primary btn-sm me-1" title="Modifier emploie du temp">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <a href="{{ route('show-emploie-du-temps', $emploi->id) }}"
                                                   class="btn btn-primary btn-sm me-1" title="voir emploie du temp">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="{{ route('pdf-emploie-du-temps', $emploi->id) }}"
                                                    class="btn btn-primary btn-sm me-1  "><i
                                                        class=" fa fa-file-pdf "></i></a>
                                                <form action="{{ route('delete-emploie-du-temps', $emploi->id) }}"
                                                    method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm me-1" title="Supprimer emploie du temp">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">
                                                Aucune donnée disponible
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-2">
                            {{ $emploisDuTemps->links() }}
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
                            periodeSelect.empty().append('<option value="">Select...</option>');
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

        $('#moduleSelect').on('change', function() {
            fetchModules()
        });



            $('#date_debut').on('change', function(e) {
                $('#date_fin').attr('min', $(this).val());
            });

            $('#date_fin').on('change', function(e) {
                $('#date_debut').attr('max', $(this).val());
            });

    });
</script>
@endsection
