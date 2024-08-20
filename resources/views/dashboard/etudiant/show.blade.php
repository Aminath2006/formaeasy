@extends('dashboard.layouts.master')

@section('content')

@section('title', 'Détails de l\'étudiant')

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
                    <h4 class="mb-sm-0 font-size-18">Détails de l'étudiant {{ $etudiant->nom }} {{ $etudiant->prenom }}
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
                            <img src="{{ asset('storage/etudiants/' . $etudiant->photo) }}"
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
                        <h4 class="card-title">Liste des formations</h4>
                    </div>
                    <div class="card-body d-flex flex-row overflow-auto">
                        @if (empty($donneesRegroupes))
                            <p>Aucune formation trouvée.</p>
                        @else
                            @foreach ($donneesRegroupes as $formationId => $donneesFormation)
                                <div class="mb-2 mx-2">
                                    <div class="mb-3">
                                        <h5>Formation: {{ $donneesFormation[0]->formation_module->formation->nom }}
                                        </h5>
                                    </div>
                                    <div class="mb-3">
                                        @foreach ($donneesFormation as $donnee)
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="mx-2">
                                                    <h6>Module: {{ $donnee->formation_module->module->nom }}</h6>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        @endif

                    </div>
                </div>
            </div>


        </div>
        <div class=" mb-3 d-flex justify-content-between ">
            <div class="">
                <label for=""> Formation </label>
                <select name="formation" id="select-formation" class="form-select">
                    <option value=""> Choisissez votre formation </option>
                    @foreach ($formations as $formation)
                        <option value="{{ $formation->id }}">{{ $formation->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div class="">
                <label> Scolarité <input type="text" id="cout-total" class="form-control"> </label>
            </div>
        </div>
        {{-- <div class="">
            <label> Scolarité <input type="text" class="form-control"> </label>
        </div> --}}
    </div>
    <div class="row">
        <div class="col-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Liste des modules</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">

                            <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Nom</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="liste-module">

                            </tbody>
                        </table>
                    </div> <!-- end table-responsive-->
                </div>
            </div>
        </div>
        <div class="col-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">formation en cours </h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="moduleTable" class="table table-bordered align-middle mb-0">
                            <thead>
                                <tr>

                                    <th>Formation</th>
                                    <th>Modules</th>
                                    <th>Prix</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="module-add">
                                <!-- Les lignes seront ajoutées ici dynamiquement -->
                            </tbody>
                        </table>
                    </div> <!-- end table-responsive-->
                </div>
            </div>
            <div class="d-flex justify-content-end">
                <div class="mx-2 ">
                    <a href="{{ route('get-comptabilite-etudiant', ['id' => $etudiant->id]) }}"
                        class="btn btn-success">Faire un versement</a>
                </div>
                <form action="{{ route('add-etudiant-module') }}"
                    onsubmit="return confirm('Cette action est definitive et ne pourra pas etre annulé.');"
                    method="POST" class="d-none" id="add-etudiant-module-form">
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
</div>

<form action="{{ route('status-abondonner') }}" id="abondonner-form" method="post">
    @csrf
    @method('POST')
    <input type="hidden" id="etudiant_id" name="etudiant_id" value="{{ $etudiant->id }}">
    <input type="hidden" name="formation_module" id="formation_module">
</form>

<!-- Modal -->

@endsection

@section('scripts')
<script>
    let etudiant = $('#etudiant_id').val();
    let modulesSelectionnes = [];

    function getModules(formationId, etudiants_id) {
        $.ajax({
            type: 'POST',
            url: '{{ route('get-modules-formation') }}',
            data: {
                formation_id: formationId,
                etudiants_id: etudiants_id,
                _token: '{{ csrf_token() }}' // Ajouter le jeton CSRF pour la protection
            },
            success: function(response) {
                $('#liste-module').empty();
                $('#liste-module').append(response.html);
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    }

    function getModuleformation(module, formation) {
        $.ajax({
            type: 'POST',
            url: '{{ route('ajax-get-modules-formation') }}',
            data: {
                formation_id: formation,
                modules_id: module,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                modulesSelectionnes.push(response.data)
                updateModulesSelectionnes();
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    }



    function getModulesEtudiant(etudiantId) {
        $.ajax({
            type: 'GET',
            url: '{{ route('get-etudiant-modules-formation', ':id') }}'.replace(':id', etudiantId),
            success: function(response) {
                modulesSelectionnes = response.data;
                updateModulesSelectionnes()
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    }

    function reprendreAbandonnerModule(formation_module) {
        $('#formation_module').val(formation_module);
        $('#abondonner-form').submit();
    }

    function updateModulesSelectionnes() {
        $('#module-add').empty(); // Vider le contenu de la table avant d'ajouter de nouvelles lignes

        // Ajouter dynamiquement les lignes à la table
        modulesSelectionnes.forEach(function(module, index) {
            let formationName;
            let moduleName;
            let modulePrice;

            // Vérification de la présence de la propriété 'formation_module'
            if (module.formation_module) {
                formation_module = module.formation_module.id;
                formationName = module.formation_module.formation.nom;
                moduleName = module.formation_module.module.nom;
                modulePrice = module.formation_module.module.prix;
            } else {
                // Sinon, supposons qu'il y a des propriétés 'formation' et 'modules' directement
                formationName = module.formation.nom;
                moduleName = module.modules.nom;
                modulePrice = module.modules.prix;
            }

            // Ajouter la ligne dans la table
            $('#module-add').append(`
            <tr>
                <td>${formationName}</td>
                <td>${moduleName}</td>
                <td>${modulePrice}</td>
                <td>
                    <button class="btn btn-success btn-sm" title ="Reprendre" data-id="${formation_module}" onclick="reprendreAbandonnerModule(${formation_module})" ><i class="fa fa-play"></i></button>
                    <button class="btn btn-danger btn-sm" title ="Abandonner" data-id="${formation_module}" onclick="reprendreAbandonnerModule(${formation_module})"><i class="fa fa-pause"></i></button>
                </td>
            </tr>
        `);
        });

        // Calculer le coût total
        let coutTotal = calculerCoutTotalFormations();
        $('#cout-total').val(coutTotal);

    }

    function calculerCoutTotalFormations() {
        let coutTotal = 0;
        modulesSelectionnes.forEach(function(item) {
            let modulePrice;

            // Check if the module object has a 'formation_module' property
            if (item.formation_module) {
                modulePrice = parseFloat(item.formation_module.module.prix);
            } else {
                // Otherwise, assume it has 'modules' property directly
                modulePrice = parseFloat(item.modules.prix);
            }

            coutTotal += modulePrice;
        });
        return coutTotal.toLocaleString('fr-FR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    $('#select-formation').change(function() {
        var formationId = $(this).val();
        if (formationId != '') {
            $('#add-etudiant-module-form').removeClass('d-none').addClass('d-flex');
        }
        getModules(formationId, etudiant);
    });

    $('body').on('click', '.selectedModule', function() {
        let module = $(this).attr('data-module');
        let formation = $('#select-formation').val();

        if ($(this).hasClass('btn-primary')) {
            
            getModuleformation(module, formation);
            $(this).removeClass('btn-primary').addClass('btn-danger');
            $(this).html('<i class="fa fa-minus"></i>');
        } else if ($(this).hasClass('btn-danger')) {
            let index = modulesSelectionnes.findIndex(item => item.modules.id === parseInt(module) && item
                .formation.id === parseInt(formation));
            if (index !== -1) {
                modulesSelectionnes.splice(index, 1);
            }
            $(this).removeClass('btn-danger').addClass('btn-primary');
            $(this).html('<i class="fa fa-plus"></i>');
            updateModulesSelectionnes();
        }
    });

    getModulesEtudiant(etudiant);

    $('#valider').on('click', function(e) {
        $('#tabformation').val(JSON.stringify(modulesSelectionnes))
    })
</script>
@endsection
