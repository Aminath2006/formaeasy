@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'emploie du temps')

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



            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Notes</h4>

{{--                        <div class="page-title-right">--}}
{{--                            <ol class="breadcrumb m-0">--}}
{{--                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>--}}
{{--                                <li class="breadcrumb-item active">Notes</li>--}}
{{--                            </ol>--}}
{{--                        </div>--}}

                    </div>
                </div>
            </div>
            <!-- end page title -->

                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Calculer moyenne générale</h4>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-4 ">
                                <form class="row" method="POST">
                                    @csrf
                                    <div class=" col-md-4 " >
                                        <label for="">Module</label>
                                        <Select class="form-select" id="formationSelect" name="formationid" required >
                                            <option value="">Sélectionner modules</option>
                                            @foreach ($formation_modules as $formation_module)
                                                <option value="{{ $formation_module->id }}"
                                                    {{ request('formationid') == $formation_module->id ? 'selected' : '' }}>
                                                    {{ $formation_module->formation->nom . '-' . $formation_module->module->nom }}
                                                </option>
                                            @endforeach
                                        </Select>
                                    </div>

                                    <div class="col-md-4 ">
                                        <label for="">Bulletin</label>
                                        <select name="bulletins" class="form-select" id="bulletins_id" required >
                                            <option value="">Choisir le bulletin</option>
                                        </select>
                                    </div>
                                    <div class=" col-md-3  "  style="margin-top: 27px" >
                                        <Button class="btn btn-info" name="calcule" style="height: 40px; " > Lancer le calcule  </Button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- end card -->

                </div>


    </div> <!-- container-fluid -->

@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // Charger les modules lorsque la formation est sélectionnée
            var getBulletinsUrl = "{{ route('get-ajax-bulletins2', ':id') }}";

            $('#formationSelect').on('change', function() {
                let formationId = $(this).val();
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

                }
            });


        });

    </script>
@endsection
