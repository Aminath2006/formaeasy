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

            <div class=" mb-3 d-flex justify-content-between ">

                <div class="">
                    <label for=""> Formation </label>
                    <select name="formation" id="select-formation" class="form-select">
                        <option value=""> Choisissez votre formation</option>
                        @foreach ($donneesRegroupes as $formationId => $donneesFormation)
                            <option
                                value="{{  $donneesFormation[0]->formation->id }}">{{  $donneesFormation[0]->formation->nom }}</option>
                        @endforeach

                    </select>
                </div>
                <div class="">

                    <label for=""> Module </label>
                    <select name="cour" id="select-module" class="form-select">
                        <option value=""> Choisissez votre Module</option>

                    </select>
                </div>
                <div class="">

                    <label for=""> Cours </label>
                    <select name="cour" id="select-cour" class="form-select">
                        <option value="">Choisisser Un Cours</option>

                    </select>
                </div>


            </div>
            {{-- <div class="">
                <label> Scolarité <input type="text" class="form-control"> </label>
            </div> --}}
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Liste des Notes</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">

                                <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Cours</th>
                                    <th>Note 1</th>
                                    <th>Note 2</th>
                                    <th>Note 3</th>
                                </tr>
                                </thead>
                                <tbody id="liste-notes">

                                </tbody>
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

        function getNotes(courId, etudiants_id) {
            $.ajax({
                type: 'POST',
                url: '{{ route('etudiant.get-notes-cour', ['etudiant'=>$etudiant]) }}',
                data: {
                    cours_id: courId,
                    etudiants_id: etudiants_id,
                    _token: '{{ csrf_token() }}' // Ajouter le jeton CSRF pour la protection
                },
                success: function (response) {
                    $('#liste-notes').empty();
                    $('#liste-notes').append(response.html);
                },
                error: function (xhr, status, error) {
                    console.error(error);
                }
            });
        }


        function getModulesEtudiant(etudiantId) {
            $.ajax({
                type: 'GET',
                url: '{{ route('get-etudiant-modules-formation', ':id') }}'.replace(':id', etudiantId),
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

            <option value="${module.modules.id}">${module.modules.nom}</option>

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
            getModulesEtudiant(formationId, etudiant);
        });

        $('#select-module').change(function () {
            var formationId = $('#select-formation').val();
            var moduleId = $(this).val();
            getCours(formationId, moduleId);

        })

        $('#select-cour').change(function () {
            var courId = $('#select-cour').val();
            getNotes(courId, etudiant);

        })



    </script>
@endsection
