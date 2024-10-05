@extends('dashboard.layouts.master')

@section('title', 'Note etudiants')

@section('content')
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

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Liste notes</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Notes</a></li>
                                <li class="breadcrumb-item active">Liste notes</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Tableau de note</h4>
                    </div>
                    <div class="card-body">

                        <div class="row">
                            <div class="col-md-3  ">
                                <select name="module" class="form-select" id="module">
                                    <option value="">Choisir le cours</option>
                                    @foreach ($modules as $module)
                                        <option
                                            value="{{ $module->id }}">{{ $module->formation_module_cours->formation_module->formation->nom  }}
                                            |{{ $module->formation_module_cours->formation_module->module->nom  }}
                                            |{{ $module->formation_module_cours->cours->nom  }} </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 mt-2 mt-md-0 ">
                                <select name="bulletins_id" class="form-select" id="bulletins_id">
                                    <option value="">Choisir le bulletin</option>
                                </select>
                            </div>


                            <div class="col-md-3 mt-2 mt-md-0 ">
                                <button class="btn btn-primary" id="generer" type="button">Générer liste étudiants</button>
                            </div>

                            <div class="col-md-3 mt-2 mt-md-0 d-flex justify-content-md-evenly block-export d-none ">
                                <button class="btn btn-primary me-2 " id="calcule-moyenne" type="button">Calculer les moyennes</button>
                                <form action="{{route('exporter-liste-note-etudiant-lmd-pdf')}}" method="post" id="exportForm">
                                    @csrf
                                    <input type="hidden" class="" id="module_idInput" name="module_idInput">
                                    <input type="hidden" class="" id="bulletins_idInput" name="bulletins_idInput">
                                    <input type="hidden" class="" id="moyenneInput" name="moyenneInput">
                                    <input type="hidden" name="filtreInput" id="filtreInput">
                                    <button class="btn  btn-light waves-effect waves-light me-2 " id="exporter" type="submit"><i
                                            class="fa fa-file-pdf me-2"></i>Exporter
                                    </button>
                                </form>
                            </div>
                            <div class="col-3 mt-2 block-export d-none ">
                                <select name="filtre" class="form-select" id="filtre">
                                    <option value="">Tous</option>
                                    <option value="2">avec_moyenne</option>
                                    <option value="1">sans_moyenne</option>
                                </select>
                            </div>
                        </div>


                        <div class="table-responsive mt-2">
                            <table class="table table-bordered align-middle mb-0">

                                <tbody>
                                <tr>
                                    <td>Aucune donnée disponible</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            let noteEtudiants = [];
            let typeNoteId = 0;

            var tableauHtml = `
            <table class="table table-bordered align-middle mb-0">
                <tbody>
                    <tr>
                        <td>Aucune donnée disponible</td>
                    </tr>
                </tbody>
            </table>
        `;

            function genererListeNoteEtudiant() {
                let moduleId = $('#module').val();
                let bulletins_id = $('#bulletins_id').val();
                let filtre = $('#filtre').val();

                if (!moduleId) {
                    showNotification("error",'Erreur','Veuillez choisir le module, le bulletin');
                    return; // Ajout d'un return pour éviter l'exécution du code suivant en cas d'erreur
                }

                $.ajax({
                    url: '{{ route('generer-liste-notes-enseignant-lmd') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        module_id: moduleId,
                        bulletins_id: bulletins_id,
                        filtre: filtre
                    },
                    success: function (response) {
                        if (response && response.html) {
                            $('.table-responsive').html(response.html);
                            noteEtudiants = response.notes || [];
                          //  $('.formDiv').removeClass('d-none');

                            $('.block-export').removeClass('d-none')

                            if (response.calculeMoyenne) {
                                $('#calcule-moyenne').addClass('d-none');
                            } else {
                                $('#calcule-moyenne').removeClass('d-none');
                            }
                        } else {
                            $('.table-responsive').html(
                                '<div class="alert alert-danger">Aucune donnée n\'a été générée pour ces paramètres</div>'
                            );
                        }
                    },
                    error: function (xhr) {
                        console.log(xhr.responseText);
                    }
                });
            }

            $('#generer').on('click', function () {
                genererListeNoteEtudiant();
            });

            $('#calcule-moyenne').on('click', function () {
                let moduleId = $('#module').val();
                let bulletins_id = $('#bulletins_id').val();
                let filtre = $('#filtre').val();

                if (!moduleId || !bulletins_id) {
                    showNotification("error",'Erreur','Veuillez choisir le module, le bulletin');
                    return; // Ajout d'un return pour éviter l'exécution du code suivant en cas d'erreur
                }

                $(this).attr('disabled', true);
                $(this).html('<i class="fas fa-spinner fa-spin"></i> Chargement...');

                $.ajax({
                    url: '{{ route('calcule-moyenne-cours-lmd') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        module_id: moduleId,
                        bulletins_id: bulletins_id,
                        filtre: filtre
                    },
                    success: function (response) {
                        if (response.success) {
                            showNotification("success",'Succès',response.message);
                            genererListeNoteEtudiant();
                            $('#calcule-moyenne').html('Calculer les moyennes');
                            $('#calcule-moyenne').attr('disabled', false);
                        } else {
                            showNotification("error",'Erreur',response.message);
                            $('#calcule-moyenne').html('Calculer les moyennes');
                            $('#calcule-moyenne').attr('disabled', false);
                        }
                    },
                    error: function (xhr) {
                        console.log(xhr.responseText);
                    }
                });
            });

            $('#exporter').click(function () {
                let moduleId = $('#module').val();
                let bulletinsId = $('#bulletins_id').val();
                let filtre = $('#filtre').val();

                if (moduleId && bulletinsId) {
                    $('#moyenneInput').val('');
                    $('#module_idInput').val(moduleId);
                    $('#bulletins_idInput').val(bulletinsId);
                    $('#filtreInput').val(filtre);

                    $('#exportForm').submit();
                } else {
                    Toastify({
                        text: 'Veuillez choisir le module, le cours et le type de note',
                        duration: 3000,
                        close: true,
                        backgroundColor: "red",
                    }).showToast();
                }
            });

            $('#module').change(function() {
                var moduleId = $(this).val();
                var getBulletinsUrl = "{{ route('get-ajax-bulletins', ':id') }}";
                $('.table-responsive').html(tableauHtml);
                noteEtudiants = [];
                //$('.formDiv').addClass('d-none');
                $('.block-export').addClass('d-none')
                // Vérifier si un module est sélectionné
                if (moduleId) {
                    $.ajax({
                        url: getBulletinsUrl.replace(':id', moduleId), // URL de la requête
                        type: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                var bulletinSelect = $('#bulletins_id');
                                bulletinSelect.empty(); // Vider les options actuelles

                                // Ajouter une option par défaut
                                bulletinSelect.append('<option value="">Choisir le bulletin</option>');

                                // Ajouter les nouvelles options de bulletins
                                $.each(response.bulletin, function(index, bulletin) {
                                    bulletinSelect.append('<option value="' + bulletin.id + '">' + bulletin.nom + '</option>');
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Erreur AJAX:', error);
                        }
                    });
                } else {
                    // Si aucun module n'est sélectionné, on vide la liste des bulletins
                    $('#bulletins_id').empty().append('<option value="">Choisir le bulletin</option>');

                }
            });

            $('#filtre').change(function () {
                genererListeNoteEtudiant();
            });


        });
    </script>

@endsection

