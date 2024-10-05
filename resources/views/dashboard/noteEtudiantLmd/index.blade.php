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
                        <h4 class="mb-sm-0 font-size-18">Notes</h4>
{{--                        <div class="page-title-right">--}}
{{--                            <ol class="breadcrumb m-0">--}}
{{--                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>--}}
{{--                                <li class="breadcrumb-item active">Note</li>--}}
{{--                            </ol>--}}
{{--                        </div>--}}
                    </div>
                </div>
            </div>

                <div class="card ">
                    <div class="card-header">
                        <h4 class="card-title">Tableau de note</h4>
                    </div>
                    <div class="card-body">

                        <div class="row">
                            <div class="col-md-3 mt-2 mt-md-0 ">
                                <select name="module" class="form-select" id="module">
                                    <option value="">Choisir le cours</option>
                                    @foreach ($modules as $module)
                                        <option value="{{ $module->id }}"> {{ $module->formation_module_cours->formation_module->formation->nom  }}|{{ $module->formation_module_cours->formation_module->module->nom  }}|{{ $module->formation_module_cours->cours->nom  }} </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 mt-2 mt-md-0 ">
                                <select name="note_type" class="form-select" id="note_type">
                                    <option value="">Choisir le type de note</option>
                                    @foreach ($note_types as $note_type)
                                        <option value="{{ $note_type->id }}">{{ $note_type->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3  mt-2 mt-md-0">
                                <select name="note_type" class="form-select" id="bulletins_id">
                                    <option value="">Choisir le bulletin</option>
                                </select>
                            </div>
                            <div class="col-md-3 mt-2 mt-md-0">
                                <button class="btn btn-primary" id="generer" type="button">Générer liste étudiants</button>
                            </div>
                        </div>
                        <div class="table-responsive mt-2 ">
                            <table class="table table-bordered align-middle mb-0">

                                <tbody>
                                <tr>
                                    <td>Aucune donnée disponible</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-end  formDiv d-none  ">
                            <form action="{{route('notes-add-lmd')}}" method="post" id="formNoteEtudiants" >
                                @csrf
                                <input type="hidden" id="souscription" name="souscription" >
                                <input type="hidden" id="noteEtudiantsinput" name="noteEtudiants"  >
                                <input type="hidden" id="courIdInput"  name="coursIdInput" >
                                <input type="hidden" id="typeNoteInput" name="typeNoteInput" >
                                <input type="hidden" id="bulletinsIdInput" name="bulletinsIdInput">
                                <button class="btn btn-primary" id="saveChanges" type="submit"> <i class="fa fa-save" ></i> Enregistrer</button>
                                <div>
                                    <p id="message" class="text-danger mt-2 " > </p>
                                </div>
                            </form>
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
            let typeNoteId
            let coursId
            let moduleId
            let bulletins_id
            {{--function getCours(moduleId) {--}}
            {{--    if (moduleId ) {--}}
            {{--        $.ajax({--}}
            {{--            url: '{{ route('get_cours_by_module_notes') }}',--}}
            {{--            type: 'POST',--}}
            {{--            data: {--}}
            {{--                _token: '{{ csrf_token() }}',--}}
            {{--                module_id: moduleId,--}}
            {{--            },--}}
            {{--            success: function(response) {--}}
            {{--                if (response.success) {--}}
            {{--                    $('#cours').empty().append(--}}
            {{--                        '<option value="">Sélectionner le cours</option>');--}}
            {{--                    response.cours.forEach(function(cours) {--}}
            {{--                        $('#cours').append('<option value="' + cours.id + '">' +--}}
            {{--                            cours.nom + '</option>');--}}
            {{--                    });--}}
            {{--                } else {--}}
            {{--                    $('#cours').empty().append(--}}
            {{--                        '<option value="">Aucun cours n\'est associé à ce module</option>'--}}
            {{--                    );--}}
            {{--                }--}}
            {{--            },--}}
            {{--            error: function(xhr) {--}}
            {{--                console.log(xhr.responseText);--}}
            {{--            }--}}
            {{--        });--}}
            {{--    }--}}
            {{--}--}}
            //
            // $('#module').on('change', function() {
            //     moduleId = $('#module').val();
            //     getCours(moduleId);
            // });

            var tableauHtml = `
            <table class="table table-bordered align-middle mb-0">
                <tbody>
                    <tr>
                        <td>Aucune donnée disponible</td>
                    </tr>
                </tbody>
            </table>
        `;

            $('#generer').on('click', function() {
                 moduleId = $('#module').val();
                 coursId = $('#cours').val();
                typeNoteId = $('#note_type').val();
                bulletins_id = $('#bulletins_id').val();

                if (!moduleId  || !typeNoteId || !bulletins_id ) {
                    showNotification("error",'Erreur','Veuillez choisir le module, le bulletin et le type de note.');
                    return;
                } else {
                    $.ajax({
                        url: '{{ route('recuperer-note-etudiant-table-lmd') }}',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            module_id: moduleId,
                            cours_id: coursId,
                            note_type_id: typeNoteId,
                            bulletins_id :bulletins_id
                        },
                        success: function(response) {
                            if (response) {
                                $('.table-responsive').html(response.html);
                                noteEtudiants = response.notes;
                                $('.formDiv').removeClass('d-none');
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
            });

            let etudiantEnEdition = null;

            $('body').on('click', '.btn-edit', function() {
                let etudiantId = $(this).attr('data-id');

                if (etudiantEnEdition && etudiantEnEdition !== etudiantId) {
                    sauvegarderEtudiant(etudiantEnEdition);
                }

                etudiantEnEdition = etudiantId;

                let noteElement = $('#note' + etudiantId);
                let noteValue = noteElement.text().trim();
                let input = '<input type="text" class="form-control" value="' + noteValue + '" id="inputNote' + etudiantId + '">';

                noteElement.empty().append(input);
                $(this).addClass('d-none');
                $(`.btn-save[data-id="${etudiantId}"]`).removeClass('d-none');

                $('#inputNote' + etudiantId).on('input', function() {
                    // Remplacer tout ce qui n'est pas un chiffre, un signe moins, ou un point
                    let value = this.value.replace(/[^0-9.-]/g, '');

                    // Assurer qu'il n'y a pas plus d'un point
                    let parts = value.split('.');
                    if (parts.length > 2) {
                        value = parts[0] + '.' + parts.slice(1).join('');
                    }

                    if (value.indexOf('-') === -1) {
                        // Si aucun signe moins n'est trouvé, on autorise le premier caractère
                        if (value.charAt(0) === '-') {
                            value = '-' + value.substring(1);
                        }
                    } else {
                        // Assurer que le signe moins est uniquement au début
                        value = value.replace(/^-/, ''); // Retirer le signe moins au début s'il existe
                        if (value.indexOf('-') === -1) {
                            value = '-' + value;
                        }
                    }

                    let numericValue = parseFloat(value);
                    if (numericValue < 0 || numericValue > 20) {
                        showNotification("error",'Erreur','La note doit être comprise entre 0 et 20.');
                        value = ''; // Vous pouvez réinitialiser la valeur si elle est en dehors de l'intervalle
                    }


                    // Réattribuer la valeur nettoyée au champ
                    this.value = value;
                });
            });

            $('body').on('click', '.btn-save', function() {
                let etudiantId = $(this).attr('data-id');
                sauvegarderEtudiant(etudiantId);
                etudiantEnEdition = null;
            });

            function sauvegarderEtudiant(etudiantId) {
                let inputNote = $('#inputNote' + etudiantId);
                let nouvelleNote = inputNote.val().trim();

                for (let i = 0; i < noteEtudiants.length; i++) {
                    if (noteEtudiants[i]['id'] == etudiantId) {
                        noteEtudiants[i]['note'] = nouvelleNote;
                        break;
                    }
                }
                $('#note' + etudiantId).text(nouvelleNote);

                $(`.btn-save[data-id="${etudiantId}"]`).addClass('d-none');
                $(`.btn-edit[data-id="${etudiantId}"]`).removeClass('d-none');
            }

            $('#formNoteEtudiants').on('submit', function(e) {

                $('#souscription').val(moduleId);
                let noteEtudiantsData = JSON.stringify(noteEtudiants);
                $('#noteEtudiantsinput').val(noteEtudiantsData);
                $('#typeNoteInput').val(typeNoteId);
                $('#courIdInput').val(coursId);
                $('#bulletinsIdInput').val(bulletins_id);
                if(etudiantEnEdition !== null)
                {
                    e.preventDefault();
                    showNotification("error",'Erreur',"Une note est en cours d'édition.");

                    return
                }

                if( !typeNoteId || !moduleId || !bulletins_id )
                {
                    e.preventDefault();
                    showNotification("error",'Erreur',"Vous devez choisir le cours , module et le type de bulletin.");

                    return
                }

            });


            $('#module').change(function() {
                var moduleId = $(this).val();
                var getBulletinsUrl = "{{ route('get-ajax-bulletins', ':id') }}";
                $('.table-responsive').html(tableauHtml);
                noteEtudiants = [];
                $('.formDiv').addClass('d-none');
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

        });
    </script>
@endsection

