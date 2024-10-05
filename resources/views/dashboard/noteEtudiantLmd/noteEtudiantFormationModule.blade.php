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
                        <h4 class="mb-sm-0 font-size-18">Notes: {{ $etudiantselect->nom }} {{ $etudiantselect->prenom }} </h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Notes</a></li>
                                <li class="breadcrumb-item active">Notes {{ $etudiantselect->nom }} {{ $etudiantselect->prenom }} </li>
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
                            <div class="col-md-4  ">
                                <label for="">Formation|Module</label>
                                <select name="formation_module_id" class="form-select" id="formation_module_select">
                                    <option value=''>Choisir la Formation Module</option>
                                    @foreach ($fm as $fms)
                                        <option data-formation_id="{{ $fms['f_id'] }}" data-module_id="{{ $fms['m_id'] }}"
                                            value="{{ $fms['id'] }}">
                                            {{ $fms['fmod'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4  ">
                                <label for="">Bulletin</label>
                                <select name="bulletins_id" class="form-select" id="bulletins_id">
                                    <option value="">Choisir le bulletin</option>
                                </select>
                            </div>
{{--                            <div class="col-md-4 ms-2 " style="margin-top: 27px">--}}
{{--                                <form action="{{ route('exporter-note-etudiant-lmd-pdf') }}" method="post" id="exportForm">--}}
{{--                                    @csrf--}}
{{--                                    <input type="hidden" name="formationidInput" id="formationidInput" value="">--}}
{{--                                    <input type="hidden" name="moduleidInput" id="moduleidInput" value="">--}}
{{--                                    <input type="hidden" name="etudiantId" id="etudiantId" value="{{ $etudiantId }}">--}}
{{--                                    <input type="hidden" name="bulletins" id="bulletins" value="">--}}

{{--                                </form>--}}
{{--                                <button id="exporter" class="btn btn-light d-none " style="height: 40px">--}}
{{--                                    <i class="bi bi-file-earmark-pdf-fill"></i> Exporter--}}
{{--                                </button>--}}
{{--                            </div>--}}
                        </div>

                        <div class="table-responsive mt-2">
                           <table class="table table-bordered align-middle mb-0" >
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
        var tableauHtml = `
            <table class="table table-bordered align-middle mb-0">
                <tbody>
                    <tr>
                        <td>Aucune donnée disponible</td>
                    </tr>
                </tbody>
            </table>
        `;
        $(document).ready(function() {
            let noteEtudiants = [];
            let typeNoteId = 0;

            function genererTableNoteEtudiant(formationId, moduleId) {
                let bulletins_id = $('#bulletins_id').val();
                let etudinant = {{ $etudiantId }};


                $.ajax({
                    url: '{{ route('table-notes-etudiant-lmd') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        formationidInput: formationId,
                        moduleidInput: moduleId,
                        etudiantId: etudinant,
                        bulletins: bulletins_id
                    },
                    success: function(response) {
                        if (response.success) {
                            $('.table-responsive').html(response.html);
                            $('#exporter').removeClass('d-none')
                        } else {
                            showNotification("error",'Erreur',response.message);
                            $('.table-responsive').empty()
                            $('#exporter').addClass('d-none')
                            $('.table-responsive').html(tableauHtml);
                        }
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            }


            $('#exporter').click(function() {
                let bulletinsId = $('#bulletins_id').val();
                let etudinant = {{ $etudiantId }};
                let fm = $('#formation_module_select');
                let selectedOption = fm.find('option:selected'); // Find the selected option
                let formationId = selectedOption.data('formation_id'); // Get data-formation_id
                let moduleId = selectedOption.data('module_id'); // Get data-formation_id
                $('#formationidInput').val(formationId);
                $('#moduleidInput').val(moduleId);
                if (bulletins_id || moduleId || etudinant) {
                    //$('#module_idInput').val(moduleId);
                    $('#bulletins').val(bulletinsId);

                    $('#exportForm').submit();
                } else {
                    showNotification("error",'Erreur','Veuillez choisir le type de bulletin');
                }
            });

            $('#bulletins_id').change(function() {
                let fm = $('#formation_module_select');
                if ($('#formation_module_select').val() && $('#bulletins_id').val() ) {
                    let selectedOption = fm.find('option:selected'); // Find the selected option
                    let formationId = selectedOption.data('formation_id'); // Get data-formation_id
                    let moduleId = selectedOption.data('module_id'); // Get data-formation_id
                    genererTableNoteEtudiant(formationId, moduleId);
                } else {
                    showNotification('error', 'Erreur',
                        'Veuillez Sélectionner un bulletin ');
                    $('.table-responsive').html(tableauHtml);
                    $('#exporter').addClass('d-none')
                }

            });

            $('#formation_module_select').change(function() {
                getBulletins();
                if ($('#bulletins_id').val()) {
                    let fm = $('#formation_module_select');
                    if ($('#formation_module_select').val() && $(this.val())) {
                        let selectedOption = fm.find('option:selected'); // Find the selected option
                        let formationId = selectedOption.data('formation_id'); // Get data-formation_id
                        let moduleId = selectedOption.data('module_id'); // Get data-formation_id
                        genererTableNoteEtudiant(formationId, moduleId);
                    }
                    else {
                        showNotification('error', 'Erreur',
                            'Veuillez Sélectionner Une Formation Module au Préalable');
                    }

                }
            })
        });

        var getBulletinsUrl = "{{ route('get-ajax-bulletins2', ':id') }}";

        function getBulletins() {

            let formationId = $('#formation_module_select').val();
            if (formationId) {
                $.ajax({
                    url: getBulletinsUrl.replace(':id', formationId), // URL de la requête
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
                $('.table-responsive').html(tableauHtml);
                $('#exporter').addClass('d-none')
            }
        }

    </script>

@endsection
