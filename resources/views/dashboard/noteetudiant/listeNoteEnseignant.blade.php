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
                            <option value="">Choisir le cours</option>
                            @foreach ($modules as $module)
                                <option value="{{ $module->id }}">{{ $module->formation_module_cours->cours->nom  }}-{{ $module->formation_module_cours->formation_module->module->nom  }}-{{ $module->formation_module_cours->formation_module->formation->nom  }} </option>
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


            $('#generer').on('click', function() {
                let moduleId = $('#module').val();

                if (!moduleId ) {
                    Toastify({
                        text: 'Veuillez choisir le module, le cours et le type de note',
                        duration: 3000,
                        close: true,
                        backgroundColor: "red",
                    }).showToast();
                } else {
                    $.ajax({
                        url: '{{ route('generer-liste-notes-enseignant') }}',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            module_id: moduleId,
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

        });
    </script>
@endsection

