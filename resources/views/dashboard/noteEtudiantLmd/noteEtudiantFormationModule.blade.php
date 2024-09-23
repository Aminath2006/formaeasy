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
                        <h4 class="mb-sm-0 font-size-18">Note
                            > {{ $etudiantselect->nom }} {{ $etudiantselect->prenom }} </h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Note</li>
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
                        <div class="d-flex flex-row">
                            <div class="col-3 ms-2 ">
                                <label for="">Formation|Module</label>
                                <select name="formation_module_id" class="form-select" id="formation_module_select">
                                    <option value='null'>Choisir la Formation Module</option>
                                    @foreach ($fm as $fms)
                                        <option data-formation_id="{{ $fms['f_id'] }}" data-module_id="{{ $fms['m_id'] }}"
                                            value="{{ $fms['id'] }}">
                                            {{ $fms['fmod'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-3 ms-2 ">
                                <label for="">Bulletin</label>
                                <select name="bulletins_id" class="form-select" id="bulletins_id">
                                    <option value="">Choisir le bulletin</option>
                                    @foreach ($bulletins as $bulletin)
                                        <option value="{{ $bulletin->id }}">{{ $bulletin->nom }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-3 ms-2 " style="margin-top: 27px">
                                <form action="{{ route('exporter-note-etudiant-lmd-pdf') }}" method="post" id="exportForm">
                                    @csrf
                                    <input type="hidden" name="formationidInput" id="formationidInput" value="">
                                    <input type="hidden" name="moduleidInput" id="moduleidInput" value="">
                                    <input type="hidden" name="etudiantId" id="etudiantId" value="{{ $etudiantId }}">
                                    <input type="hidden" name="bulletins" id="bulletins" value="">

                                </form>
                                <button id="exporter" class="btn btn-light d-none " style="height: 40px">
                                    <i class="bi bi-file-earmark-pdf-fill"></i> Exporter
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive mt-4">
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
                            Toastify({
                                text: response.message,
                                duration: 3000,
                                close: true,
                                backgroundColor: "red",
                            }).showToast();
                            $('.table-responsive').empty()
                            $('#exporter').addClass('d-none')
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
                    Toastify({
                        text: 'Veuillez choisir le type de bulletin',
                        duration: 3000,
                        close: true,
                        backgroundColor: "red",
                    }).showToast();
                }
            });

            $('#bulletins_id').change(function() {
                let fm = $('#formation_module_select');
                if ($('#formation_module_select').val() !== 'null' || !$(this.val())) {
                    let selectedOption = fm.find('option:selected'); // Find the selected option
                    let formationId = selectedOption.data('formation_id'); // Get data-formation_id
                    let moduleId = selectedOption.data('module_id'); // Get data-formation_id
                    genererTableNoteEtudiant(formationId, moduleId);
                } else {
                    showNotification('error', 'Erreur',
                        'Veuillez Sélectionner Une Formation Module au Préalable');
                }

            });

            $('#formation_module_select').change(function() {
                if ($('#bulletins_id').val()) {
                    let fm = $('#formation_module_select');
                    if ($('#formation_module_select').val() !== 'null' || !$(this.val())) {
                        let selectedOption = fm.find('option:selected'); // Find the selected option
                        let formationId = selectedOption.data('formation_id'); // Get data-formation_id
                        let moduleId = selectedOption.data('module_id'); // Get data-formation_id
                        genererTableNoteEtudiant(formationId, moduleId);
                    }

                }
            })
        });
    </script>

@endsection
