@extends('dashboard.layouts.master')

@section('tilte', 'Modifier un module')

@section('content')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->

            <div class="row ">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Modules</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Modules</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Modifier un module</h4>
                        </div>
                        <form id="moduleForm" class="needs-validation" novalidate
                            action="{{ route('modules.update', $module->id) }}" method="post" >
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <div class="container">
                                    <div class="row mb-2">
                                        <label for="nom" class="form-label">Nom </label>
                                        <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                            value="{{ old('nom', $module->nom) }}" name="nom" id="nom"
                                            placeholder="Nom du module">
                                        @error('nom')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="row mb-2">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control @error('description') is-invalid @enderror" name="description" id="description"
                                            placeholder="description du module">{{ old('description', $module->description) }}</textarea>
                                        @error('description')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="prix" class="form-label">Prix</label>
                                            <input type="number"
                                                   class="form-control @error('prix') is-invalid @enderror"
                                                value="{{ old('prix', $module->prix) }}" name="prix" id="prix"
                                                placeholder="Prix du module">

                                            @error('prix')
                                                <div class="my-4">
                                                    <span class="alert alert-danger">{{ $message }}</span>
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    {{--                                    <div class="row mb-1">--}}
                                    {{--                                        <div class="col-md-12">--}}
                                    {{--                                            <div class="form-check">--}}
                                    {{--                                                <input class="form-check-input" type="checkbox"--}}
                                    {{--                                                    {{ $payerParTrancheExiste ? 'checked' : '' }} value="1"--}}
                                    {{--                                                    id="paiementTranche" name="paiementTranche">--}}
                                    {{--                                                <label class="form-check-label" for="paiementTranche">--}}
                                    {{--                                                    Autoriser le paiement par tranche--}}
                                    {{--                                                </label>--}}
                                    {{--                                            </div>--}}
                                    {{--                                        </div>--}}
                                    {{--                                    </div>--}}

                                    <div id="addTrancheButton"
                                        @if (!$payerParTrancheExiste) style="display: none;" @endif>
                                        <button type="button" class="btn btn-secondary mt-2" id="addTrancheBtn">
                                            Ajouter une autre tranche
                                        </button>
                                    </div>

                                    <div id="tranchesContainer" class="mt-2 "
                                        @if (!$payerParTrancheExiste) style="display: none;" @endif>
                                        <!-- Template pour une tranche de paiement -->
                                        @foreach ($payerParTranche as $key => $tranche)
                                            <div class="tranche-template mt-2 row mb-1" data-tranche-index="0">
                                                <div class="col-md-6">
                                                    <label for="tranche1Montant" class="form-label">Tranche 1 -
                                                        Montant</label>
                                                    <input type="text"
                                                        class="form-control tranche-montant @error('tranches.*.montant') is-invalid @enderror"
                                                        value="{{ $tranche->montant }}"
                                                        name="tranches[{{ $key }}][montant]"
                                                        placeholder="Montant de la tranche">
                                                </div>
                                                <div class="col-md-5">
                                                    <label for="tranche1Date" class="form-labels">Date prévue de
                                                        paiement</label>
                                                    <input type="date"
                                                        class="form-control tranche-date @error('tranches.*.date') is-invalid @enderror"
                                                        value="{{ $tranche->date_prevue }}"
                                                        name="tranches[{{ $key }}][date]">
                                                </div>
                                                <div class="col-md-1">
                                                    <button type="button" class="btn btn-danger mt-4 remove-tranche-btn">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach

                                    </div>


                                </div> <!-- end container -->
                            </div>

                            <div class="card-footer d-flex flex-row ">

                                <button class="btn btn-primary waves-effect waves-light me-2" type="submit">
                                    <i class="fa fa-save"></i>
                                    Enregistrer
                                </button>
                            </div>
                        </form> <!-- end form -->
                    </div>
                </div>
                <div class="col-8">
                    <div class="card">
                        <div class="card-header">

                            <h4 class="card-title">Liste des modules</h4>
                        </div>
                        <div class="card-body">
                            <div class="row d-flex align-items-center justify-content-between">
                                <form class="app-search d-none d-lg-block">

                                    <div class="col-2">
                                        <button class="btn btn-sm btn-light waves-effect waves-light me-2"
                                                title="Exporter" type="submit" name="print">
                                            <i class="bi bi-file-earmark-pdf-fill"></i>
                                            <span>Exporter</span>
                                        </button>

                                    </div>
                                    <div class="col-6">
                                        <div class="row">


                                            <div class="row">
                                                <div class="col-8">
                                                    <div class="position-relative">
                                                        <input type="text" name="search"
                                                               @if (isset($q)) value = "{{ $q }}" @endif
                                                               class="form-control" placeholder="Search...">
                                                        <button class="btn btn-primary" name="sort" type="submit"><i
                                                                class="bx bx-search-alt align-middle"></i></button>
                                                    </div>
                                                </div>

                                                <div class="col-2">
                                                    <div class="row d-flex align-items-center justify-content-between">
                                                        <div class="col-6">
                                                            <button class="btn btn-primary"
                                                                    title="Réinitialiser le Filtre" type="submit"
                                                                    name="reset"><i class="fa fa-sync-alt"> </i>
                                                            </button>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>


                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0">

                                    <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom</th>
                                        <th>Prix</th>
                                        <th>Cours</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @if ($modules->isEmpty())
                                        <tr>
                                            <td colspan="5" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @else
                                        @foreach ($modules as $key => $module)
                                            <tr>
                                                <td>{{ ++$key }}</td>
                                                <td>{{ $module->nom }}</td>
                                                <td>{{ $module->prix }}</td>
                                                <td>

                                                    @if ($module->formation_module->isEmpty())
                                                        <span
                                                            class="badge bg-secondary">Aucun Cours associé au module</span>
                                                    @else
                                                        @foreach ($module->formation_module as $fmc)
                                                            @if($fmc->formationModuleCours->isEmpty())
                                                                <span class="badge bg-secondary">Aucun Cours associé au module</span>
                                                            @else
                                                                @foreach ($fmc->formationModuleCours as $fmcc)
                                                                    <span
                                                                        class="badge bg-info">{{ $fmcc->cours->nom }}
                                                                    </span>
                                                                @endforeach
                                                            @endif
                                                        @endforeach
                                                    @endif

                                                </td>
                                                <td>
                                                    <span class="d-flex ">
                                                        <a href="{{ route('modules.show', $module->id) }}"
                                                           class="btn btn-info btn-sm ms-2" title="Voir plus">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('modules.edit', $module->id) }}"
                                                           class="btn btn-primary btn-sm ms-2"
                                                           title="Modifier le module">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                        <form action="{{ route('modules.destroy', $module->id) }} ms-2"
                                                            method="post" onsubmit="return confirm('Voulez-vous Vraiment Supprimer Cette Formation');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm ms-2 "><i
                                                                    class="fa fa-trash"></i></button>
                                                        </form>
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach

                                    @endif
                                    </tbody>
                                </table>
                                <div class="mt-2">
                                    {{ $modules->links() }}
                                </div>
                            </div> <!-- end table-responsive-->
                        </div>
                    </div>
                    <!-- end cardaa -->
                </div> <!-- end col -->

            </div>
        </div>

        <!-- Modèle de tranche par défaut -->
        <div id="defaultTrancheTemplate" style="display: none;">
            <div class="tranche-template mt-2 row mb-1" data-tranche-index="0">
                <div class="col-md-6">
                    <label for="tranche1Montant" class="form-label">Tranche 1 - Montant</label>
                    <input type="text" class="form-control tranche-montant" value=""
                        name="tranches[0][montant]" placeholder="Montant de la tranche">
                </div>
                <div class="col-md-5">
                    <label for="tranche1Date" class="form-label">Date prévue de paiement</label>
                    <input type="date" class="form-control tranche-date" value="" name="tranches[0][date]">
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger mt-4 remove-tranche-btn">
                        <i class="fa fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>


    </div>

@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            var trancheIndex = $('.tranche-template').length;

            $('#paiementTranche').change(function() {
                if ($(this).is(':checked')) {
                    $('#tranchesContainer').slideDown();
                    $('#addTrancheButton').slideDown();
                    // Ajout automatique d'une tranche si aucune n'existe
                    if ($('#tranchesContainer .tranche-template').length === 0) {
                        addTranche();
                    }
                } else {
                    $('#tranchesContainer').slideUp();
                    $('#addTrancheButton').slideUp();
                }
            });

            $('#addTrancheBtn').click(function() {
                var prixModule = parseFloat($('#prix').val());

                if (!isNaN(prixModule) && recalculerMontantTotal() >= prixModule) {
                    alert('La somme des tranches existantes est déjà égale au prix du module.');
                    return;
                }

                addTranche();
            });

            $(document).on('click', '.remove-tranche-btn', function() {
                $(this).closest('.tranche-template').remove();
                updateTrancheIndexes();
            });

            $(document).on('input', '.tranche-template input, .tranche-template select', function() {
                var totalMontantTranches = recalculerMontantTotal();
                var prixModule = parseFloat($('#prix').val());

                if (!isNaN(prixModule) && totalMontantTranches > prixModule) {
                    $(this).val(0);
                    alert('La somme des tranches dépasse le prix du module.');
                }
            });

            $(document).on('input', '.tranche-template input[type="date"]', function() {
                if (verifierDatesTranches() == 1) {
                    $(this).val('');
                    alert('La date de chaque tranche doit être supérieure à celle de la précédente.');
                } else if (verifierDatesTranches() == 2) {
                    $(this).val('');
                    alert('La date de chaque tranche doit être inférieure à celle de la suivante.');
                }
            });

            // Fonction pour ajouter une nouvelle tranche en utilisant le modèle par défaut
            function addTranche() {
                var newTrancheIndex = $('.tranche-template').length;
                var newTrancheHtml = $('#defaultTrancheTemplate').html().replace(/tranche1/g, 'tranche' +
                    newTrancheIndex);
                newTrancheHtml = newTrancheHtml.replace(/\[0\]/g, '[' + newTrancheIndex + ']');
                var newTranche = $('<div class="tranche-template mt-2 row mb-1" data-tranche-index="' +
                    newTrancheIndex + '"></div>').html(newTrancheHtml);
                $('#tranchesContainer').append(newTranche);
            }

            function recalculerMontantTotal() {
                var totalMontantTranches = 0;

                $('.tranche-template').each(function() {
                    var montant = parseFloat($(this).find('.tranche-montant').val());
                    if (!isNaN(montant)) {
                        totalMontantTranches += montant;
                    }
                });

                return totalMontantTranches;
            }

            function updateTrancheIndexes() {
                trancheIndex = 0;
                $('#tranchesContainer .tranche-template').each(function() {
                    $(this).attr('data-tranche-index', trancheIndex);
                    $(this).find('input, select').each(function() {
                        var name = $(this).attr('name').replace(/\[\d+\]/g, '[' + trancheIndex +
                            ']');
                        $(this).attr('name', name);
                    });
                    $(this).find('label').each(function() {
                        var forAttr = $(this).attr('for').replace(/\d+/, trancheIndex);
                        $(this).attr('for', forAttr);
                    });
                    $(this).find('.remove-tranche-btn').attr('data-tranche-index', trancheIndex);
                    trancheIndex++;
                });
            }

            function verifierDatesTranches() {
                let valeur = 3;
                $('.tranche-template').each(function(currentIndex) {
                    var currentInputDate = new Date($(this).find('input[type="date"]').val());

                    if (currentIndex > 0) {
                        var previousInputDate = new Date($('.tranche-template[data-tranche-index="' + (
                            currentIndex - 1) + '"] input[type="date"]').val());
                        if (currentInputDate <= previousInputDate) {
                            valeur = 1;
                        }
                    }

                    var nextInputDate = $('.tranche-template[data-tranche-index="' + (currentIndex + 1) +
                        '"] input[type="date"]');
                    if (nextInputDate.length > 0) {
                        var nextInputDateValue = new Date(nextInputDate.val());
                        if (currentInputDate >= nextInputDateValue) {
                            valeur = 2;
                        }
                    }
                });

                return valeur;
            }

            $('form').submit(function(event) {
                var isChecked = $('#paiementTranche').prop('checked');
                if (isChecked) {
                    var prixModule = parseFloat($('#prix').val());
                    var totalMontantTranches = recalculerMontantTotal();

                    if (totalMontantTranches !== prixModule) {
                        alert('La somme des montants des tranches doit être égale au prix du module.');
                        event.preventDefault();
                    }
                }
            });

            // Initialisation au chargement de la page
            if ($('#paiementTranche').is(':checked') && $('#tranchesContainer .tranche-template').length === 0) {
                addTranche();
            }
        });
    </script>

@endsection
