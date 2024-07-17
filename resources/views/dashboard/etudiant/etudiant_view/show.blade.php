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

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Détails de
                            l'étudiant {{ $etudiant->nom }} {{ $etudiant->prenom }}
                        </h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('etudiants.index') }}">Étudiants</a></li>
                                <li class="breadcrumb-item active">Détails</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-3">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Photo de profile</h4>
                        </div>
                        <div class="card-body d-flex justify-content-between">
                            <div class="img-responsive overflow-auto w-auto" style="max-width: 81%; margin:auto">
                                <img src="{{ asset('storage/images/' . $etudiant->photo) }}"
                                     alt="Photo de l'etudiant {{ $etudiant->nom }}" class="img-fluid">
                            </div>
                        </div>
                    </div>
                    <!-- end card -->
                </div>
                <div class="col-3">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Information personnelle</h4>
                        </div>
                        <div class="card-body">
                            <div class="">
                                <div class="row mb-2">
                                    <div class=""><strong>Nom: </strong> {{ $etudiant->nom }} </div>
                                </div>
                                <div class="row mb-2">
                                    <div class=""><strong>Prénom:</strong> {{ $etudiant->prenom }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class=""><strong>Sexe:</strong>
                                        {{ $etudiant->sexe == 'M' ? 'Masculin' : 'Féminin' }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class=""><strong>Email:</strong> {{ $etudiant->email }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class=""><strong>Téléphone:</strong> {{ $etudiant->telephone }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class=""><strong>Niveau d'étude:</strong> {{ $etudiant->niveau_etude }}
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>

                </div>
                <div class="col-6">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Liste des formations </h4>
                        </div>
                        <div class="card-body">
                            <div class=" ">
                                @foreach ($donneesRegroupes as $formationId => $donneesFormation)
                                    <p>{{ $donneesFormation[0]->formation->nom }}</p>
                                    <ul>
                                        @foreach ($donneesFormation as $donnee)
                                            <li>
                                                <span class="badge bg-info">{{ $donnee->modules->nom }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class=" mb-3 d-flex justify-content-between ">
                <div class="">
                    <label> Scolarité <input type="text" id="cout-total" class="form-control"> </label>
                </div>
                <div class="">
                    <label> Reste à payer <input type="text" id="coureste" value="{{$reste}}"
                                                 class="form-control"></label>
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
                        <h4 class="card-title">formation en cours </h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">
                                <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Formation</th>
                                    <th>Modules</th>
                                    <th>Prix</th>
                                    <th>Somme Payée</th>
                                    <th>Reste à Payer</th>
                                </tr>
                                </thead>
                                <tbody id="module-add">
                                @foreach($details as $detail)
                                    <tr>
                                        <td>{{ $detail['i'] }}</td>
                                        <td>{{ $detail['formation'] }}</td>
                                        <td>{{ $detail['module'] }}</td>
                                        <td>{{ $detail['scolarite'] }}</td>
                                        <td>{{ $detail['montant_payer'] }}</td>
                                        <td>{{ $detail['montant_restant'] }}</td>

                                    </tr>

                                @endforeach
                                </tbody>
                            </table>
                        </div> <!-- end table-responsive-->
                    </div>
                </div>
                <div class="hidden d-flex justify-content-end">

                    <form action="{{ route('add-etudiant-module') }}" method="POST">
                        @csrf
                        @method('POST')
                        <input type="hidden" id="etudiant_id" name="etudiant_id" value="{{ $etudiant->id }}">
                        <input type="hidden" name="tabformation" id="tabformation">
                        <button class=" btn btn-primary " type="submit" id="valider">Enregistré</button>
                    </form>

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


        function getModuleformation(module, formation) {
            $.ajax({
                type: 'POST',
                url: '{{ route('ajax-get-modules-formation') }}',
                data: {
                    formation_id: formation,
                    modules_id: module,
                    _token: '{{ csrf_token() }}'
                },
                success: function (response) {
                    modulesSelectionnes.push(response.data)
                    updateModulesSelectionnes();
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
                @if($details== [])
                $('#module-add').append(/home/leo/Downloads/CIBA2024_Megnigbeto-pdc.docx
/home/leo/Downloads/CIBA2024_Megnigbeto-gmp.docx`
            <tr>
                <td>${index + 1}</td>
                <td>${module.formation.nom}</td>
                <td>${module.modules.nom}  </td>
                <td>${module.modules.prix} </td>
            </tr>
        `);
                @endif
            });

            let coutTotal = calculerCoutTotalFormations();
            $('#cout-total').val(coutTotal);
        }


        function calculerCoutTotalFormations() {
            let coutTotal = 0;
            modulesSelectionnes.forEach(function (item) {
                coutTotal += parseFloat(item.modules.prix);
            });
            return coutTotal.toLocaleString('fr-FR', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }


        getModulesEtudiant(etudiant);


    </script>
@endsection
