@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'Détails de l\'étudiant')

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

            <input type="hidden" id="etudiant_id" name="etudiant_id" value="{{ $etudiant->id }}">

            {{-- <div class="">
                <label> Scolarité <input type="text" class="form-control"> </label>
            </div> --}}
        </div>
        <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Notes</h4>

                        <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                    <li class="breadcrumb-item active">Notes</li>
                                    <li class="breadcrumb-item active">Etudiants</li>
                                    <li class="breadcrumb-item active">{{$etudiant->nom .' ' .$etudiant->prenom}}</li>
                                </ol>
                            </div>

                    </div>
                </div>
            </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Liste des Notes</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <div class=" d-flex flex-row mb-2 ">

                                <div class="ms-2  ">
                                    <label for=""> Formation </label>
                                    <select name="formation" id="select-formation" class="form-select">
                                        <option value=""> Choisissez votre formation</option>
                                        @foreach ($donneesRegroupes as $formationId => $donneesFormation)
                                            <option
                                                value="{{  $donneesFormation[0]->formation_module->formation->id }}">{{  $donneesFormation[0]->formation_module->formation->nom }}</option>
                                        @endforeach

                                    </select>
                                </div>
                                <div class="ms-2  ">

                                    <label for=""> Module </label>
                                    <select name="cour" id="select-module" class="form-select">
                                        <option value=""> Choisissez votre Module</option>

                                    </select>
                                </div>
                                <div class="ms-2  ">

                                    <label for=""> Cours </label>
                                    <select name="cour" id="select-cour" class="form-select">
                                        <option value="">Choisisser Un Cours</option>

                                    </select>
                                </div>


                            </div>

                            <table id="liste-notes" class="table table-bordered align-middle mb-0">


                            </table>
                        </div> <!-- end table-responsive-->
                    </div>
                </div>
            </div>

        </div>
    </div> <!-- container-fluid -->


    <!-- Button trigger modal -->


    <!-- Modal -->

@endsection

@section('scripts')
    <script>
        let etudiant = $('#etudiant_id').val();
        let modulesSelectionnes = [];

        function getNotes(formationId, moduleId, courId, etudiants_id) {

            $.ajax({
                type: 'POST',
                url: '{{ route('etudiant.get-notes-cour', ['etudiant'=>$etudiant]) }}',
                data: {
                    formations_id: formationId,
                    modules_id: moduleId,
                    cours_id: courId,
                    etudiants_id: etudiants_id,
                    _token: '{{ csrf_token() }}' // Ajouter le jeton CSRF pour la protection
                },
                success: function (response) {
                    $('#liste-notes').empty();
                    $('#liste-notes').append(response.html);
                    console.log(response.notes);
                },
                error: function (xhr, status, error) {
                    console.error(error);
                }
            });
        }


        function getModulesEtudiant(formationId,etudiantId) {
            $.ajax({
                type: 'POST',
                data: {
                    formation_id: formationId,
                    etudiants_id: etudiantId,
                    _token: '{{ csrf_token() }}' // Ajouter le jeton CSRF pour la protection
                },
                url: '{{ route('etudiant.get-modules-formations', ':id') }}'.replace(':id', etudiantId),
                success: function (response) {
                    modulesSelectionnes = response.data;
                    updateModulesSelectionnes()
                },
                error: function (xhr, status, error) {
                    console.error(error);
                }
            });
        }

        function updateModulesSelectionnes() {

            modulesSelectionnes.forEach(function (module, index) {
                $('#select-module').append(`

            <option value="${module.formation_module.module.id}">${module.formation_module.module.nom}</option>

        `);
            });

        }

        function getCours(formationId, moduleId) {
            $.ajax({
                type: 'POST',
                url: '{{ route('etudiant.get-module-formation-cours', ['etudiant'=>$etudiant]) }}',
                data: {
                    formation_id: formationId,
                    module_id: moduleId,
                    _token: '{{ csrf_token() }}' // Ajouter le jeton CSRF pour la protection
                },
                success: function (response) {
                    $('#select-cour').empty();
                    $('#select-cour').append(response.html);
                },
                error: function (xhr, status, error) {
                    console.error(error);
                }
            });
        }

        $('#select-formation').change(function () {
            var formationId = $(this).val();
            getModulesEtudiant(formationId,etudiant);
        });

        $('#select-module').change(function () {
            var formationId = $('#select-formation').val();
            var moduleId = $(this).val();
            getCours(formationId, moduleId);

        })

        $('#select-cour').change(function () {
            var formationId = $('#select-formation').val();
            var moduleId = $('#select-module').val();
            var courId = $('#select-cour').val();
            // console.log(formationId, moduleId, courId);
            getNotes(formationId, moduleId, courId, etudiant);

        })


    </script>
@endsection
