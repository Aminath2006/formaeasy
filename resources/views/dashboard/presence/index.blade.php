@extends('dashboard.layouts.master')

@section('title', 'Présences')

@section('style')

    <style>
        .select2-container--dark .select2-selection--single {
            background-color: #494c4b;
            border: 1px solid #313533;
            color: #fff;
        }

        .select2-container--dark .select2-dropdown {
            background-color: #313533;
            border: 1px solid #313533;
            color: #fff;
        }

        .select2-container--dark .select2-results__option {
            background-color: #313533;
            color: #fff;
        }

        .select2-container--dark .select2-results__option--highlighted {
            background-color: #313533;
        }

        .select2-selection__arrow {
            background-color: #f1f6f3;

        }
    </style>
@endsection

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

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md">
                                <h4 class="card-title">Liste de présences</h4>
                            </div>
                            <div class="col-md">
                                <select name="fmc_id" class="form-select" id="fomation_module_cours">
                                    <option value="" selected>Choisir le module</option>
                                    @forelse ($formation_module_cours as $fmc)
                                        <option value="{{ $fmc['fm_id'] }}" data-fmc-id="{{ $fmc['id'] }}">
                                            {{ $fmc['nom'] }}</option>
                                    @empty
                                        <option value="" disabled>Aucun module ne vous a été assigné</option>
                                    @endforelse
                                </select>
                            </div>
                        </div>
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

@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            var formation_module;
            var fmc ;
            // Initialize Select2 if needed
            // $('#fomation_module_cours').select2({
            //     theme: "dark"
            // });

            function getEtudiantFromModule(fm_id) {
                if (fm_id) {
                    $.ajax({
                        url: "{{ route('get-List-Etudiant-From-Module') }}",
                        type: "GET",
                        data: {
                            'formation_module_id': fm_id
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

            $('#fomation_module_cours').change(function() {

                var fm_id = $(this).val(); // Corrected to get the selected value

                formation_module = fm_id;

                var formation_module_cours_id = $(this).find('option:selected').data('fmc-id');

                fmc = formation_module_cours_id;

                getEtudiantFromModule(fm_id);
            });

            $('#enregistrerPresence').click(function() {

                if (formation_module === '') {
                    Toastify({
                        text: 'Veuillez sélectionner un cours',
                        duration: 3000,
                        close: true,
                        backgroundColor: "orange",
                    }).showToast();
                    return;
                }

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
                    'formation_module_cours_id': fmc,
                    'etudiants': etudiants,
                    '_token': '{{ csrf_token() }}'
                };

                $.ajax({
                    url: "{{ route('presences.store') }}",
                    type: "POST",
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            Toastify({
                                text: response.message,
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
                        console.error('Erreur lors de l\'enregistrement des présences:', error);
                    }
                });
            });
        });
    </script>
@endsection
