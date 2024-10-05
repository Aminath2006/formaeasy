@extends('dashboard.layouts.master')

@section('title', 'Présences')

@section('style')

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
                        <h4 class="mb-sm-0 font-size-18">Liste présences</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Présences</a></li>
                                <li class="breadcrumb-item active">Liste présences</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Liste des présences</h4>
                    </div>
                    <div class="card-body">
                        <div class="col-md-6 my-2 ">
                            <select name="fmc_id" class="form-select" id="formation_module_cours">
                                <option value="choix" selected>Veuillez choisir une Formation | Module | Cours</option>
                                @forelse ($formation_module_cours as $fmc)
                                    <option value="{{ $fmc['fm_id'] }}" data-fmc-id="{{ $fmc['id'] }}">
                                        {{ $fmc['nom'] }}</option>
                                @empty
                                    <option value="" disabled>Aucun module ne vous a été assigné</option>
                                @endforelse
                            </select>
                        </div>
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
                                    <tr>
                                        <td colspan="4" class="text-center">Aucune donnée dans le tableau</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-start my-3">
                            <button class="btn btn-primary" id="enregistrerPresence" type="button"> <i
                                    class="fa fa-plus-circle mx-1"></i>Ajouter</button>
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
            let formationModule = 'choix';
            let formationModuleCoursId;

            function showLoading(message) {
                $('#listepresence').empty().append('<tr><td colspan="4" class="text-center">' + message +
                    '</td></tr>');
            }

            function showLoadingcharge() {
                $('#listepresence').empty().append(`
                <tr>
                    <td colspan="4" class="text-center">
                        <div class="spinner-border text-secondary" role="status">
                            <span class="visually-hidden">Chargement des étudiants...'</span>
                        </div>
                    </td>
                </tr>
            `);
            }


            function getEtudiantsFromModule(fmId) {
                if (fmId) {
                    showLoadingcharge('Chargement des étudiants...');
                    $.ajax({
                        url: "{{ route('get-List-Etudiant-From-Module') }}",
                        type: "GET",
                        data: {
                            'formation_module_id': fmId
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#listepresence').empty().append(response.html);
                            } else {
                                showLoading('Aucun étudiant n\'est affecté à ce module.');
                            }
                        },
                        error: function() {
                            showLoading('Erreur lors de la récupération des étudiants.');
                        }
                    });
                }
            }

            $('#formation_module_cours').change(function() {
                let fmId = $(this).val();

                if (fmId == 'choix') {
                    showLoading('Veuillez choisir une Formation | Module | Cours.');
                    return;
                }

                formationModule = fmId;
                formationModuleCoursId = $(this).find('option:selected').data('fmc-id');
                if (fmId == 'choix') {
                    showLoading('Veuillez choisir une Formation | Module | Cours.');
                    return;
                } else {
                    getEtudiantsFromModule(fmId);
                }
            });

            $('#enregistrerPresence').click(function() {
                if (formationModule === 'choix') {
                    showNotification('error', 'Erreur', 'Veuillez choisir une Formation | Module | Cours');
                    return;
                } else {

                    let etudiants = [];
                    $('#listepresence tr').each(function() {
                        let etudiantId = $(this).find('.statut-check').data('etudiant-id');
                        let statut = $(this).find('.statut-check').is(':checked') ? 1 : 0;
                        etudiants.push({
                            'etudiant_id': etudiantId,
                            'statut': statut
                        });
                    });

                    let data = {
                        'formation_module_cours_id': formationModuleCoursId,
                        'etudiants': etudiants,
                        '_token': '{{ csrf_token() }}'
                    };

                    $.ajax({
                        url: "{{ route('presences.store') }}",
                        type: "POST",
                        data: data,
                        success: function(response) {
                            if (response.success) {
                                showNotification('success', 'Succès', response.message);
                                window.location.href = '{{ route('voir-list-presence-personnel') }}';
                            } else {
                                showNotification('error', 'Erreur', response.message);
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Erreur lors de l\'enregistrement des présences:',
                                error);
                        }
                    });
                }
            });
        });
    </script>
@endsection
