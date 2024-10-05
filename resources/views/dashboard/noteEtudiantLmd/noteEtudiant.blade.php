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
                        <h4 class="mb-sm-0 font-size-18">Notes: {{$etudiantselect->nom}}  {{$etudiantselect->prenom}} </h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Note</a></li>
                                <li class="breadcrumb-item active">Notes {{$etudiantselect->nom}}  {{$etudiantselect->prenom}} </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <div class="row">
                    <div class="">
                        <div class="mt-2" >
                            <p> <strong>Formation: </strong> {{$formation->nom}} <strong>Module: </strong>{{$module->nom}}  </p>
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
                        <div class="row" >
                            <div class="col-md-3  ">
                                <label for="">Bulletin</label>
                                <select name="bulletins_id" class="form-select" id="bulletins_id" >
                                    <option value="">Choisir le bulletin</option>
                                    @foreach ($bulletins as $bulletin)
                                        <option value="{{ $bulletin->id }}">{{ $bulletin->nom }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 " style="margin-top: 27px" >
                                <form action="{{route('exporter-note-etudiant-lmd-pdf')}}" method="post" id="exportForm"  >
                                    @csrf
                                    <input type="hidden" name="formationidInput" id="formationidInput" value="{{$_GET['formationidInput']}}" >
{{--                                    <input type="hidden" name="moduleidInput" id="moduleidInput" value="{{$_GET['moduleidInput']}}" >--}}
                                    <input type="hidden" name="etudiantId" id="etudiantId" value="{{$_GET['etudiantId']}}" >
                                    <input type="hidden" name="bulletins" id="bulletins" value="" >

                                </form>
                                <button id="exporter"   class="btn btn-light d-none " style="height: 40px" >
                                    <i class="bi bi-file-earmark-pdf-fill"></i> Exporter
                                </button>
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
        $(document).ready(function() {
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

            function genererTableNoteEtudiant() {
                let formationId = {{$_GET['formationidInput']}};
                let bulletins_id = $('#bulletins_id').val();
                {{--let moduleId = {{$_GET['moduleidInput']}};--}}
                let etudinant = {{$_GET['etudiantId']}};

                if ( !bulletins_id || !formationId || !etudinant) {
                    $('.table-responsive').html(tableauHtml);
                    $('#exporter').addClass('d-none')
                    showNotification("error",'Erreur','Veuillez choisir le type de bulletin');
                    return; // Ajout d'un return pour éviter l'exécution du code suivant en cas d'erreur

                }

                $.ajax({
                    url: '{{ route('table-notes-etudiant-lmd') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        formationidInput: formationId,
                        etudiantId: etudinant,
                        bulletins : bulletins_id
                    },
                    success: function(response) {
                        if (response.success) {
                            $('.table-responsive').html(response.html);
                            $('#exporter').removeClass('d-none')
                        } else {
                            showNotification("error",'Erreur',response.message);
                            $('.table-responsive').html(tableauHtml);
                            $('#exporter').addClass('d-none')
                        }
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            }



            $('#exporter').click(function() {
                let formationId = {{$_GET['formationidInput']}};
                let bulletinsId = $('#bulletins_id').val();
                {{--let moduleId = {{$_GET['moduleidInput']}};--}}
                let etudinant = {{$_GET['etudiantId']}};

                if (formationId || bulletins_id || etudinant) {
                    //$('#module_idInput').val(moduleId);
                    $('#bulletins').val(bulletinsId);

                    $('#exportForm').submit();
                } else {

                    showNotification("error",'Erreur','Veuillez choisir le type de bulletin');
                }
            });

            $('#bulletins_id').change(function() {
                genererTableNoteEtudiant();
            });

        });
    </script>

@endsection

