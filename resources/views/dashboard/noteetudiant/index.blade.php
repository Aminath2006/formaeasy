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
                        <select name="module" class="form-control" id="module">
                            <option value="">Choisir le module</option>
                            @foreach ($modules as $module)
                                <option value="{{ $module->id }}">{{ $module->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-3">
                        <select name="cours" class="form-control" id="cours">
                            <option value="">Choisir le cours</option>
                        </select>
                    </div>
                    <div class="col-3">
                        <select name="note_type" class="form-control" id="note_type">
                            <option value="">Choisir le type de note</option>
                            @foreach ($note_types as $note_type)
                                <option value="{{ $note_type->id }}">{{ $note_type->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-2">
                        <button class="btn btn-primary" id="generer" type="button"><i
                                class="fa fa-sync-alt mx-2"></i>Générer</button>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Tableau de note</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">

                                <tbody>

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

            function getCours(moduleId) {
                $.ajax({
                    url: '{{ route('get_cours_by_module_notes') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        module_id: moduleId
                    },
                    success: function(response) {
                        $('#cours').empty();
                        $('#cours').append('<option value="">Choisir le cours</option>');
                        response.cours.forEach(function(cours) {
                            $('#cours').append('<option value="' + cours.id + '">' +
                                cours.nom +
                                '</option>');
                        });
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            }

            $('#module').on('change', function() {
                let moduleId = $(this).val();
                getCours(moduleId);
            });

            $('#generer').on('click', function() {
                let moduleId = $('#module').val();
                let coursId = $('#cours').val();
                let noteTypeId = $('#note_type').val();

                $.ajax({
                    url: '{{ route('notes.generate') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        module_id: moduleId,
                        cours_id: coursId,
                        note_type_id: noteTypeId
                    },
                    success: function(response) {
                        $('table tbody').html(response.html);
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            });
        });
    </script>
@endsection
