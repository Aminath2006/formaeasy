@extends('dashboard.layouts.master')

@section('title', 'Présences')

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
                    <div class="col-4">
                        <select name="formation" class="form-control" id="formation">
                            <option value="">Choisir la formation</option>
                            @foreach ($formations as $formation)
                                <option value="{{ $formation->id }}">{{ $formation->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-4">
                        <select name="module" class="form-control" id="module">
                            <option value="">Choisir le module</option>
                        </select>
                    </div>
                    <div class="col-4">
                        <select name="cours" class="form-control" id="cours">
                            <option value="">Choisir le cours</option>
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
                                        <th>Présent</th>
                                    </tr>
                                </thead>
                                <tbody id="listepresence">
                                    <!-- Les étudiants seront injectés ici via AJAX -->
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-end my-3">
                            <button class="btn btn-primary" id="enregistrerPresence" type="button">Enregistrer</button>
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

            function getEtudiantFromModule(module_id) {
                if (module_id) {
                    $.ajax({
                        url: "{{ route('get-List-Etudiant-From-Module') }}",
                        type: "GET",
                        data: {
                            'module_id': module_id
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#listepresence').empty().append(response.html);
                            } else {
                                $('#listepresence').empty().append(
                                    '<tr><td colspan="4" class="text-center">Aucun étudiant n\'est affecté à ce module</td></tr>'
                                );
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Erreur lors de la sélection des cours:', error);
                        }
                    });
                }
            }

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
                                $('#module').empty().append('Aucun module n\'est disponible pour cette formation');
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
                        getEtudiantFromModule(module_id);
                    },
                    error: function(xhr, status, error) {
                        console.error('Erreur lors de la sélection des cours:', error);
                    }
                });
            });

            $('#cours').change(function() {
                var cours_id = $(this).val();
                $('#hidden_cours_id').val(cours_id);
            });

            $('#enregistrerPresence').click(function() {
                var etudiants = [];
                $('#listepresence tr').each(function() {
                    var etudiantId = $(this).find('.statut-check').data('etudiant-id');
                    var statut = $(this).find('.statut-check').is(':checked') ? 1 : 0;
                    etudiants.push({
                        'etudiant_id': etudiantId,
                        'statut': statut
                    });
                });

                var data = {
                    'personnel_id': $('#personnel_id').val(),
                    'module_id': $('#hidden_module_id').val(),
                    'cours_id': $('#hidden_cours_id').val(),
                    'etudiants': etudiants,
                    '_token': '{{ csrf_token() }}'
                };

                // console.log(data);

                $.ajax({
                    url: "{{ route('presences.store') }}",
                    type: "POST",
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            Toastify({
                                text: 'Présences enregistrées avec succès',
                                duration: 3000,
                                close: true,
                                backgroundColor: "green",
                            }).showToast();
                        } else {
                            Toastify({
                                text: 'Erreur lors de l\'enregistrement des présences',
                                duration: 3000,
                                close: true,
                                backgroundColor: "red",
                            }).showToast();
                        }
                    },
                    error: function(xhr, status, error) {
                        Toastify({
                            text: 'Erreur lors de l\'enregistrement',
                            duration: 3000,
                            close: true,
                            backgroundColor: "red",
                        }).showToast();
                    }
                });
            });
        });
    </script>
@endsection
