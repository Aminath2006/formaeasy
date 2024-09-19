@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'liste note etudiant')

    <div class="page-content">
        <div class="container-fluid">

            @if (session('success') || session('error'))
                <div
                    class="alert @if (session('success')) alert-success @elseif (session('error')) alert-danger @endif alert-dismissible fade show"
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
                            <h4 class="card-title">Liste des etudiants</h4>
                        </div>
                        <div class="card-body">
                            <form method="get">
                                @csrf
                                <div class="row ">
                                    <div class="col-md-4">
                                        <label for="">Formation</label>
                                        <select class="form-select" id="formationSelect" name="formationid" required>
                                            <option value="">Sélectionner modules</option>
                                            @foreach ($formation_modules as $formation_module)
                                                <option value="{{ $formation_module->id }}"
                                                    {{ request('formationid') == $formation_module->id ? 'selected' : '' }}>
                                                    {{ $formation_module->formation->nom . '-' . $formation_module->module->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-4" >
                                        <label for="">Nom étudiant</label>
                                        <input type="text" class="form-control" name="nom" value="{{ request('nom') }}">
                                    </div>

                                    <div class="col-md-4  " style="margin-top: 27px"  >
                                        <button class="btn btn-info" type="submit" name="filter" >
                                            <strong><i class="bx bx-filter-alt me-2" ></i>Filtrer</strong>
                                        </button>
                                    </div>
                                </div>
                            </form>



                            <div class="table-responsive mt-2">
                                <table class="table table-bordered align-middle mb-0">

                                    <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom complet</th>
                                        <th>Sex</th>
                                        <th>Email</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @if (sizeof($etudiants) == 0)
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @else
                                        @foreach ($etudiants as $etudiant)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $etudiant->nom }} {{ $etudiant->prenom }}</td>
                                                <td>{{ $etudiant->sexe }}</td>
                                                <td>{{ $etudiant->email }}</td>
                                                <td>{{ $etudiant->telephone }}</td>
                                                <td>
                                                    <form action="{{route('afficher-notes-etudiant-lmd')}}"
                                                          method="get">
                                                        @csrf
                                                        <input type="hidden" name="formationidInput"
                                                               value="{{$_GET['formationid']}}">
                                                        <input type="hidden" name="etudiantId"
                                                               value="{{$etudiant->id}}">
                                                        <button type="submit"
                                                                class="btn btn-info btn-sm" title="Voir plus">
                                                            <i class="fa fa-eye"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                    </tbody>
                                </table>
                            </div> <!-- end table-responsive-->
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
        $(document).ready(function () {
            // Charger les modules lorsque la formation est sélectionnée
            $('#formationSelect').on('change', function () {
                let formationId = $(this).val();
                if (formationId) {
                    $.ajax({
                        type: 'GET',
                        url: '{{ route("get-ajax-modules-formation", ":id") }}'.replace(':id', formationId),
                        success: function (response) {
                            if (response.success) {
                                let moduleSelect = $('#moduleSelect');
                                moduleSelect.empty().append('<option value="">Sélectionner un module</option>');
                                response.module.forEach(function (module) {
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
            $('#moduleSelect').on('change', function () {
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
                        success: function (response) {
                            if (response.success) {
                                cours = response.cours
                                let coursSelect = $('.cours');
                                coursSelect.empty().append('<option value="">Select...</option>');
                                response.cours.forEach(function (cours) {
                                    coursSelect.append('<option value="' + cours.id + '">' + cours.nom + '</option>');
                                });
                            }
                        }
                    });
                } else {
                    $('#cours').empty().append('<option value="">Sélect...</option>');
                }
            });

        });

    </script>
@endsection
