@extends('dashboard.layouts.master')

@section('title', 'Liste de Présences')

@section('content')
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
                        <h4 class="mb-sm-0 font-size-18">Présences</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Présences</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <div class="row">
                    <div class="col-3">
                        <select name="formation" class="form-control" id="formation">
                            <option value="">Choisir la formation</option>
                            @foreach ($formations as $formation)
                                <option value="{{ $formation->id }}">{{ $formation->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-3">
                        <select name="module" class="form-control" id="module">
                            <option value="">Choisir le module</option>
                        </select>
                    </div>
                    <div class="col-3">
                        <select name="cours" class="form-control" id="cours">
                            <option value="">Choisir le cours</option>
                        </select>
                    </div>
                    <div class="col-3">
                        <select name="statut" class="form-control" id="statut">
                            <option value="">Présent ou Absent</option>
                            <option value="1">Présent</option>
                            <option value="0">Absent</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Liste de présences</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom complet</th>
                                        <th>Sexe</th>
                                        <th>Date</th>
                                        <th>Présent</th>
                                    </tr>
                                </thead>
                                <tbody id="listepresence">
                                    <!-- Les étudiants seront injectés ici via AJAX -->
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" name="user_id" id="user_id" value="{{ Auth::user()->id }}">
    <input type="hidden" name="personnel_id" id="personnel_id" value="{{ Auth::user()->personnel_id }}">
    <input type="hidden" name="module_id" id="hidden_module_id">
    <input type="hidden" name="cours_id" id="hidden_cours_id">
@endsection



@section('scripts')
    <script>
        $(document).ready(function() {
            function getModuleByFormation(formation_id) {
                if (formation_id) {
                    $.ajax({
                        url: "{{ route('get-List-Module-By-Formation') }}",
                        type: "GET",
                        data: {
                            'formation_id': formation_id
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#module').empty().append(
                                    '<option value="">Choisir le module</option>');
                                $.each(response.modules, function(key, module) {
                                    $('#module').append('<option value="' + module.id + '">' +
                                        module.nom + '</option>');
                                });
                            } else {
                                $('#module').empty().append(
                                    'Aucun module n\'est disponible pour cette formation');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Erreur lors de la sélection des cours:', error);
                        }
                    });
                }
            }

            $('#formation').change(function() {
                var formation_id = $(this).val();
                getModuleByFormation(formation_id);
            });


            $('#module').change(function() {
                var module_id = $(this).val();
                $('#hidden_module_id').val(module_id);
                let user_id = $('#user_id').val();
                $('#cours').append('<option value="">Choisir le cours</option>');

                $.ajax({
                    url: "{{ route('cours-By-Module-by-User') }}",
                    type: "GET",
                    data: {
                        'module_id': $(this).val(),
                        'user_id': user_id
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#cours').empty().append(
                                '<option value="">Choisir le cours</option>');
                            $.each(response.cours, function(key, cours) {
                                $('#cours').append('<option value="' + cours.id + '">' +
                                    cours.nom + '</option>');
                            });
                        } else {
                            $('#cours').empty().append(
                                '<option value="">Aucun cours n\'est associé à ce module</option>'
                            );
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Erreur lors de la sélection des cours:', error);
                    }
                });
            });

            function fetchModules() {
                let moduleId = $('#module').val();
                let coursId = $('#cours').val();
                let statut = $('#statut').val();

                $.ajax({
                    type: 'POST',
                    url: '{{ route('filter-presences') }}',
                    data: {
                        module_id: moduleId,
                        cours_id: coursId,
                        statut: statut,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#listepresence').empty().append(response.html);
                        }
                    }
                });
            }

            $('#module, #cours, #statut').on('change', function() {
                fetchModules();
            });

        })
    </script>

@endsection
