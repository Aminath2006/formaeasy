@extends('dashboard.layouts.master')

@section('title', 'Note etudiants')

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
                        <h4 class="mb-sm-0 font-size-18">Note</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Note</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <div class="row">
                    <div class="col-3">
                        <select name="module" class="form-select" id="module">
                            <option value="">Choisir le cours</option>
                            @foreach ($modules as $module)
                                <option value="{{ $module->id }}">{{ $module->formation_module_cours->cours->nom  }}-{{ $module->formation_module_cours->formation_module->module->nom  }}-{{ $module->formation_module_cours->formation_module->formation->nom  }} </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-3">
                        <select name="bulletins_id" class="form-select" id="bulletins_id" >
                            <option value="">Choisir le bulletin</option>
                            @foreach ($bulletins as $bulletin)
                                <option value="{{ $bulletin->id }}">{{ $bulletin->nom }}</option>
                            @endforeach
                        </select>
                    </div>



                    <div class="col-3">
                        <button class="btn btn-primary" id="generer" type="button">Générer</button>
                    </div>

                    <div class="col-3 d-flex justify-content-evenly">
                        <button class="btn btn-primary" id="calcule-moyenne" type="button">Calculer les moyennes</button>
                        <form action="{{route('exporter-liste-note-etudiant-lmd-pdf')}}" method="post" id="exportForm" >
                            @csrf
                            <input type="hidden" class=""  id="module_idInput" name="module_idInput">
                            <input type="hidden" class="" id="bulletins_idInput" name="bulletins_idInput">
                            <input type="hidden" class="" id="moyenneInput" name="moyenneInput">
                            <input type="hidden" name="filtreInput" id="filtreInput">
                            <button class="btn  btn-light waves-effect waves-light me-2 "  id="exporter" type="submit"><i class="fa fa-file-pdf me-2"></i>Exporter</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Tableau de note</h4>
                    </div>
                    <div class="card-body">
                        <div class="col-3 mb-2">
                            <select name="filtre" class="form-select" id="filtre" >
                                <option value="">Tous</option>
                                <option value="2">avec_moyenne</option>
                                <option value="1">sans_moyenne</option>
                            </select>
                        </div>
                        <div class="table-responsive">
                            <tbody>
                            <tr>
                                <td>Aucune donnée disponible</td>
                            </tr>
                            </tbody>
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
            let noteEtudiants = [];
            let typeNoteId = 0;

            function genererListeNoteEtudiant() {
                let moduleId = $('#module').val();
                let bulletins_id = $('#bulletins_id').val();
                let filtre = $('#filtre').val();

                if (!moduleId) {
                    Toastify({
                        text: 'Veuillez choisir le module, le cours et le type de note',
                        duration: 3000,
                        close: true,
                        backgroundColor: "red",
                    }).showToast();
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
                    success: function(response) {
                        if (response && response.html) {
                            $('.table-responsive').html(response.html);
                            noteEtudiants = response.notes || [];
                            $('.formDiv').removeClass('d-none');
                            if (response.calculeMoyenne)
                            {
                                $('#calcule-moyenne').addClass('d-none');
                            }else{
                                $('#calcule-moyenne').removeClass('d-none');
                            }
                        } else {
                            $('.table-responsive').html(
                                '<div class="alert alert-danger">Aucune donnée n\'a été générée pour ces paramètres</div>'
                            );
                        }
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            }

            $('#generer').on('click', function() {
                genererListeNoteEtudiant();
            });

            $('#calcule-moyenne').on('click', function() {
                let moduleId = $('#module').val();
                let bulletins_id = $('#bulletins_id').val();
                let filtre = $('#filtre').val();

                if (!moduleId) {
                    Toastify({
                        text: 'Veuillez choisir le module, le cours et le type de note',
                        duration: 3000,
                        close: true,
                        backgroundColor: "red",
                    }).showToast();
                    return; // Ajout d'un return pour éviter l'exécution du code suivant en cas d'erreur
                }

                $.ajax({
                    url: '{{ route('calcule-moyenne-cours-lmd') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        module_id: moduleId,
                        bulletins_id: bulletins_id,
                        filtre: filtre
                    },
                    success: function(response) {
                        if (response.success) {
                            Toastify({
                                text: response.message,
                                duration: 3000,
                                close: true,
                                backgroundColor: "green",
                            }).showToast();
                            genererListeNoteEtudiant();
                        } else {
                            Toastify({
                                text: response.message,
                                duration: 3000,
                                close: true,
                                backgroundColor: "red",
                            }).showToast();
                        }
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            });

            $('#exporter').click(function() {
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

            $('#filtre').change(function() {
                genererListeNoteEtudiant();
            });

        });
    </script>

@endsection

