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
                <div class="col-md-3">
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
                <div class="col-md-3">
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
                <div class="col-md-6">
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
                        <option value=""> Choisissez votre formation</option>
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
            <div class="col-md-4">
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
                                <tr>
                                    <td colspan="3" class="text-center">Aucune donnée disponible</td>
                                </tr>
                                </tbody>
                            </table>
                        </div> <!-- end table-responsive-->
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Formation en cours </h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="moduleTable" class="table table-bordered align-middle mb-0">
                                <thead>
                                <tr>

                                    <th>Formation</th>
                                    <th>Modules</th>
                                    <th>Prix</th>
                                    <th>Reduction(%)</th>
                                    <th>Montant a payer</th>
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
                    @can('gestion-scolarite')
                        <div class="mx-2 ">
                            <a href="{{ route('get-comptabilite-etudiant', ['id' => $etudiant->id]) }}"
                               class="btn btn-success">Faire un versement</a>
                        </div>
                    @endcan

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
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
         aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title titre-modale-reduction " id="staticBackdropLabel "></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div>
                        <label for="reduction">Liste des reductions</label>
                        <select id="reductionsSelect" class="form-select">
                            <option value="">chargement...</option>
                        </select>
                    </div>
                    <div>
                        <label for="reduction">Pourcentage reductions</label>
                        <input type="text" class="form-control" id="pourcentage-reduction">
                    </div>
                    <div>
                        <label for="montant-a-payer">Montant de la formation</label>
                        <input type="number" name="montant-formation" class="form-control" id="montant-formation"
                               readonly>
                    </div>
                    <div>
                        <label for="montant-a-payer">Montant à payer</label>
                        <input type="number" name="montant-a-payer" class="form-control" id="montant-a-payer" readonly>
                    </div>
                    <div class="mt-2">
                        <button class="btn btn-primary" id="appliquerReduction">Appliqué la réduction</button>
                    </div>
                    <div class="mt-2">
                        <p class="text-danger me-2" id="messageReduction"></p>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        let etudiant = $('#etudiant_id').val();
        let modulesSelectionnes = [];
        let onAddBtn = false;
        let listeReduction = [];
        let thisSouscription;

        function getModules(formationId, etudiants_id) {
            $.ajax({
                type: 'POST',
                url: '{{ route('get-modules-formation') }}',
                data: {
                    formation_id: formationId,
                    etudiants_id: etudiants_id,
                    _token: '{{ csrf_token() }}' // Ajouter le jeton CSRF pour la protection
                }
                , success: function (response) {
                    $('#liste-module').empty();
                    $('#liste-module').append(response.html);
                }
                , error: function (xhr, status, error) {
                    console.error(error);
                }
            });
        }

        function getModuleformation(module, formation) {
            $.ajax({
                type: 'POST'
                , url: '{{ route('ajax-get-modules-formation') }}'
                , data: {
                    formation_id: formation
                    , modules_id: module
                    , _token: '{{ csrf_token() }}'
                }
                , success: function (response) {

                    modulesSelectionnes.push({
                        formation_module: {
                            formation: response.data.formation
                            , module: response.data.modules
                            , newmodule: true
                        }
                        , reduction: null
                        , montantApayer: response.data.modules.prix
                        , montant: response.data.modules.prix
                        , abandonner: false
                    })

                    updateModulesSelectionnes();
                }
                , error: function (xhr, status, error) {
                    console.error(error);
                }
            });
        }


        function getModulesEtudiant(etudiantId) {
            $.ajax({
                type: 'GET'
                , url: '{{ route('get-etudiant-modules-formation', ':id') }}'.replace(':id', etudiantId)
                , success: function (response) {
                    response.data.forEach(function (module, index) {

                        let itemData = {
                            formation_module: module.formation_module
                            , reduction: module.comptabilite.reduction
                            , montantApayer: module.comptabilite.montant
                            , montant: module.formation_module.module.prix
                            , abandonner: module.abandonner
                        }
                        modulesSelectionnes.push(itemData)

                    })
                    //modulesSelectionnes = response.data;
                    updateModulesSelectionnes()
                }
                , error: function (xhr, status, error) {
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
            modulesSelectionnes.forEach(function (module, index) {
                let formationName;
                let moduleName;
                let modulePrice;
                let newmodule = false;
                let moduleId;

                // Vérification de la présence de la propriété 'formation_module'
                if (module.formation_module) {
                    formation_module = module.formation_module.id;
                    formationName = module.formation_module.formation.nom;
                    moduleName = module.formation_module.module.nom;
                    moduleId = module.formation_module.module.id;
                    if (module.formation_module.newmodule) {
                        newmodule = true;
                    }
                }

                const abandonner = module.abandonner;

                const reprendreButtonClass = newmodule ? 'd-none' : (abandonner ? '' : 'd-none');
                const abandonnerButtonClass = newmodule ? 'd-none' : (abandonner ? 'd-none' : '');
                const reductionClass = newmodule ? '' : 'd-none';

                $('#module-add').append(`
                    <tr>
                        <td>${formationName}</td>
                        <td>${moduleName}</td>
                        <td>${module.montant.toLocaleString()}</td>
                        <td>${module.reduction ? module.reduction.pourcentage : ''}</td>
                        <td>${module.montantApayer.toLocaleString()}</td>
                        <td>
                            <button id="etatFormation" class="btn btn-success btn-sm ${reprendreButtonClass}" title="Reprendre" data-id="${formation_module}" onclick="reprendreAbandonnerModule(${formation_module})">
                                <i class="fa fa-play"></i>
                            </button>
                            <button id="etatFormation" class="btn btn-danger btn-sm ${abandonnerButtonClass}" title="Abandonner" data-id="${formation_module}" onclick="reprendreAbandonnerModule(${formation_module})">
                                <i class="fa fa-pause"></i>
                            </button>
                            <button  class="btn btn-warning btn-sm ${reductionClass} reductionbtn" title="Réduction" data-id="${moduleId}" data-module="${formation_module}" data-bs-toggle="modal" data-bs-target="#staticBackdrop"">
                                             <i class="fa fa-percent"></i>
                                        </button>
                             <button  class="btn btn-danger btn-sm ${reductionClass} supp" title="Réduction" data-id="${moduleId}" >
                                             <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                            `);

            });

            let coutTotal = calculerCoutTotalFormations();
            $('#cout-total').val(coutTotal);

        }

        function calculerCoutTotalFormations() {
            let coutTotal = 0;
            modulesSelectionnes.forEach(function (item) {
                let modulePrice;
                modulePrice = parseFloat(item.montantApayer);
                coutTotal += modulePrice;
            });
            return coutTotal.toLocaleString('fr-FR', {
                minimumFractionDigits: 2
                , maximumFractionDigits: 2
            });
        }

        $('#select-formation').change(function () {
            var formationId = $(this).val();
            if (formationId != '') {
                $('#add-etudiant-module-form').removeClass('d-none').addClass('d-flex');
            } else {
                $('#liste-module').empty();
                $('#liste-module').append(`<tr>
                                    <td colspan="3" class="text-center">Aucun formation sélectionnée.</td>
                                </tr>`);
            }
            getModules(formationId, etudiant);
        });

        $('body').on('click', '.selectedModule', function () {
            let module = $(this).attr('data-module');
            let formation = $('#select-formation').val();

            if ($(this).hasClass('btn-primary')) {
                let index = modulesSelectionnes.findIndex(item => item.formation_module.module.id === parseInt(
                    module) && item
                    .formation_module.formation.id === parseInt(formation));
                if (index !== -1) {
                    showNotification('error', 'Erreur', 'ce module a déja été ajouté .');
                    return false;
                }
                getModuleformation(module, formation);

            } else if ($(this).hasClass('btn-danger')) {
                let index = modulesSelectionnes.findIndex(item => item.modules.id === parseInt(module) && item
                    .formation.id === parseInt(formation));
                if (index !== -1) {
                    modulesSelectionnes.splice(index, 1);
                }
                updateModulesSelectionnes();
            }
        });

        $('body').on('click', '.supp', function () {
            let module = $(this).attr('data-id');
            let formation = $('#select-formation').val();

            let index = modulesSelectionnes.findIndex(item => item.formation_module.module.id === parseInt(
                module) && item
                .formation_module.formation.id === parseInt(formation));
            if (index !== -1) {
                modulesSelectionnes.splice(index, 1);
                showNotification('success', 'Succès', 'ce module a été retiré avec succès.');
            }
            updateModulesSelectionnes();
        });

        $('body').on('click', '.reductionbtn', function () {
            let module = $(this).attr('data-id');
            let formation = $('#select-formation').val();
            chargerReducionsActives();

            let index = modulesSelectionnes.find(item => item.formation_module.module.id === parseInt(module) &&
                item
                    .formation_module.formation.id === parseInt(formation));
            if (index !== -1) {
                thisSouscription = index;
                $('#montant-a-payer').val(parseFloat(index.formation_module.module.prix));
                $('#montant-formation').val(parseFloat(index.formation_module.module.prix));
                $('.titre-modale-reduction').text('Appliquer une reduction:' + index.formation_module.formation
                    .nom + '-' + index.formation_module.module.nom)

            }

        });

        function chargerReducionsActives() {
            $.ajax({
                url: '{{ route('liste-reductions') }}', // Utilisation de route() pour obtenir l'URL
                method: 'GET'
                , success: function (data) {
                    // Vide le select avant de le remplir
                    let $reductionsSelect = $('#reductionsSelect');
                    $reductionsSelect.empty(); // Clear the select element
                    $reductionsSelect.append(`<option value="" >Sélectionner une réduction</option>`)
                    data.forEach(function (reduction) {
                        $reductionsSelect.append(
                            `<option value="${reduction.id}" data-pourcentage="${reduction.pourcentage}">${reduction.nom}</option>`
                        );
                    });

                    listeReduction = data
                }
                , error: function (xhr, status, error) {
                    console.error('Erreur lors du chargement des réductions:', error);
                }
            });
        }

        $('#reductionsSelect').on('change', function () {

            let selectedReductionId = $(this).val();
            let selectedReductionPourcentage = $(this).find('option:selected').data('pourcentage');
            let modulePrice = parseFloat($('#montant-a-payer').val()) || 0;
            $('#pourcentage-reduction').val(selectedReductionPourcentage + '%')

            if (!selectedReductionId) {
                $('#messageReduction').text(``);
                return;
            }

            if (selectedReductionId && !isNaN(modulePrice)) {
                let discount = (parseFloat(selectedReductionPourcentage) / 100) * modulePrice;
                let finalAmount = modulePrice - discount;
                $('#montant-a-payer').val(finalAmount.toFixed(2));
            }
        });

        $('body').on('click', '#appliquerReduction', function () {

            let index = modulesSelectionnes.findIndex(item => item.formation_module.module.id === parseInt(
                thisSouscription.formation_module.module.id) && item
                .formation_module.formation.id === parseInt(thisSouscription.formation_module.formation.id));

            let montant_a_payer = $('#montant-a-payer').val();
            let montant = $('#montant-formation').val();
            let reductionId = $('#reductionsSelect').val();
            let pourcentage = $('#pourcentage-reduction').val();

            if (!reductionId) {
                $('#messageReduction').text(`vous devez choisir une réduction.`);
                return;
            }

            const reduction = listeReduction.find(r => parseInt(r.id) === parseInt(reductionId));

            if (reduction && reduction.start_date !== null && reduction.end_date !== null) {
                // Obtenir la date actuelle
                const today = new Date();

                // Convertir les dates de la réduction
                const startDate = reduction.start_date ? new Date(reduction.start_date) : null;
                const endDate = reduction.end_date ? new Date(reduction.end_date) : null;

                // Vérifiez si la date actuelle est dans la période de validité
                const isValid = (!startDate || today >= startDate) && (!endDate || today <= endDate);

                if (!isValid) {
                    $('#messageReduction').text(`cette réduction n'est plus valide.`);
                    return;
                }
            }

            if (index !== -1) {

                modulesSelectionnes[index] = {
                    ...modulesSelectionnes[index], // Garder les autres propriétés inchangées
                    reduction: {
                        pourcentage: pourcentage
                        , id: reductionId
                    }
                    , montantApayer: montant_a_payer
                    , montant: montant
                };

                $('#staticBackdrop').modal('hide');
                updateModulesSelectionnes();

            }

        });


        getModulesEtudiant(etudiant);

        $('#valider').on('click', function (e) {
            $('#tabformation').val(JSON.stringify(modulesSelectionnes))
        })

    </script>
@endsection
