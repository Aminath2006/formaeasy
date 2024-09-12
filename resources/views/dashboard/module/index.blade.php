@extends('dashboard.layouts.master')

@section('content')

@section('title', 'modules')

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
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Ajouter un module</h4>
                    </div>
                    <form id="moduleForm" class="needs-validation" action="" method="post" novalidate>
                        @csrf
                        <div class="card-body">
                            <div class="container">
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="nom" class="form-label">Nom <span class="text-danger" >*</span></label>
                                        <input type="text" class="form-control @error('nom')  is-invalid @enderror"
                                            value="{{ old('nom') }}" name="nom" id="nom"
                                            placeholder="Nom du module" required>

                                        @error('nom')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="description" class="form-label">Description </label>
                                        <textarea class="form-control @error('description') is-invalid @enderror" name="description" id="description"
                                            placeholder="Description du module" required>{{ old('description') }}</textarea>
                                        @error('description')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="prix" class="form-label">Prix <span class="text-danger" >*</span></label>
                                        <input type="number" class="form-control @error('prix') is-invalid @enderror"
                                            value="{{ old('prix') }}" name="prix" id="prix"
                                            placeholder="Prix du module" required>

                                        @error('prix')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                {{--                                <div class="row mb-1">--}}
                                {{--                                    <div class="col-md-12">--}}
                                {{--                                        <div class="form-check">--}}
                                {{--                                            <input class="form-check-input" type="checkbox" value="1"--}}
                                {{--                                                id="paiementTranche" name="paiementTranche">--}}
                                {{--                                            <label class="form-check-label" for="paiementTranche">--}}
                                {{--                                                Autoriser le paiement par tranche--}}
                                {{--                                            </label>--}}
                                {{--                                        </div>--}}
                                {{--                                    </div>--}}
                                {{--                                </div>--}}

                                <div id="addTrancheButton" style="display: none;">
                                    <button type="button" class="btn btn-secondary mt-2" id="addTrancheBtn">
                                        Ajouter une autre tranche
                                    </button>
                                </div>

                                <div id="tranchesContainer" class="mt-2 " style="display: none;">
                                    <!-- Template pour une tranche de paiement -->
                                    <div class="tranche-template mt-2 row mb-1" data-tranche-index="0">
                                        <div class="col-md-6">
                                            <label for="tranche1Montant" class="form-label">Tranche 1 -
                                                Montant</label>
                                            <input type="text"
                                                class="form-control tranche-montant @error('tranches.*.montant') is-invalid @enderror"
                                                value="{{ old('tranches.*.montant') }}" name="tranches[0][montant]"
                                                placeholder="Montant de la tranche">
                                        </div>
                                        <div class="col-md-5">
                                            <label for="tranche1Date" class="form-labels">Date prévue de
                                                paiement</label>
                                            <input type="date"
                                                class="form-control tranche-date @error('tranches.*.date') is-invalid @enderror"
                                                value="{{ old('tranches.*.date') }}" name="tranches[0][date]">
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-danger mt-4 remove-tranche-btn">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex ">
                                    <button class="btn btn-primary waves-effect waves-light my-2" type="submit">
                                        <i class="fa fa-plus-circle"></i> Ajouter
                                    </button>
                                </div>
                            </div> <!-- end container -->
                        </div>
                    </form> <!-- end form -->

                </div>

            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">

                        <h4 class="card-title">Liste des modules</h4>
                    </div>
                    <div class="card-body">
                            <form class="">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="app-search">
                                            <div class="position-relative">
                                                <input type="text" name="search"
                                                       @if (isset($q)) value = "{{ $q }}" @endif
                                                       class="form-control" placeholder="Search...">
                                                <button class="btn btn-primary" name="sort" type="submit"><i
                                                        class="bx bx-search-alt align-middle"></i></button>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-md-4 col-6 mt-0 mt-md-3 ">
                                            <button class="btn btn-primary"
                                                    title="Réinitialiser le Filtre" type="submit"
                                                    name="reset"><i class="fa fa-sync-alt"> </i>
                                                <span>Réinitialiser</span>
                                            </button>
                                    </div>
                                    <div class="col-md-4 col-6 mt-0 mt-md-3  ">
                                        <div class="d-flex justify-content-end" >
                                            <button class="btn btn-light waves-effect waves-light"
                                                    title="Exporter" type="submit" name="print">
                                                <i class="bi bi-file-earmark-pdf-fill"></i>
                                                <span>Exporter</span>
                                            </button>

                                        </div>

                                    </div>
                                </div>
                            </form>
                        <div class="table-responsive mt-md-0 mt-2">
                            <table class="table table-bordered align-middle mb-0">

                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom</th>
                                        <th>Prix</th>
{{--                                        <th>Cours</th>--}}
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
                                                <td>{{ number_format($module->prix, 0, ',', ' ') }}</td>

                                                {{--                                                <td>--}}

{{--                                                    @if ($module->formation_module->isEmpty())--}}
{{--                                                        <span--}}
{{--                                                            class="badge bg-secondary">Aucun Cours associé au module</span>--}}
{{--                                                    @else--}}
{{--                                                        @foreach ($module->formation_module as $fmc)--}}
{{--                                                            @if($fmc->formationModuleCours->isEmpty())--}}
{{--                                                                <span class="badge bg-secondary">Aucun Cours associé au module</span>--}}
{{--                                                            @else--}}
{{--                                                                @foreach ($fmc->formationModuleCours as $fmcc)--}}
{{--                                                                    <span--}}
{{--                                                                        class="badge bg-info">{{ $fmcc->cours->nom }}--}}
{{--                                                                    </span>--}}
{{--                                                                @endforeach--}}
{{--                                                            @endif--}}
{{--                                                    @endforeach--}}
{{--                                                    @endif--}}

{{--                                                </td>--}}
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

        </div> <!-- end row -->
    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->

@endsection
@section('scripts')
<script>
    $(document).ready(function() {

        $('#paiementTranche').change(function() {
            if ($(this).is(':checked')) {
                $('#tranchesContainer').slideDown();
                $('#addTrancheButton').slideDown();
            } else {
                $('#tranchesContainer').slideUp();
                $('#addTrancheButton').slideUp();
            }
        });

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

        $('#addTrancheBtn').click(function() {
            var numTranches = $('.tranche-template').length;
            var prixModule = parseFloat($('#prix').val());

            if (!isNaN(prixModule) && recalculerMontantTotal() >= prixModule) {
                alert('La somme des tranches existantes est déjà égale au prix du module.');
                return;
            }

            var newTrancheIndex = numTranches + 1;
            var newTrancheHtml = $('.tranche-template').html().replace(/tranche1/g, 'tranche' +
                newTrancheIndex);

            $('#tranchesContainer').append(
                '<div class="tranche-template row mb-1" data-tranche-index="' + numTranches + '">' +
                newTrancheHtml + '</div>');

            $('#tranchesContainer').find('.tranche-template:last .form-label').each(function() {
                var labelFor = $(this).attr('for').replace(/\d+/, newTrancheIndex);

                $(this).attr('for', labelFor).text('Tranche ' + newTrancheIndex + ' - ' + $(
                    this).text().split(' - ')[1]);
            });

            $('#tranchesContainer').find('.tranche-template:last input, .tranche-template:last select')
                .each(function() {
                    var nameAttr = $(this).attr('name').replace(/\[\d+\]/g, '[' + numTranches +
                        ']');
                    console.log(nameAttr);
                    $(this).attr({
                        'name': nameAttr
                    }).val('');
                });

            $('#tranchesContainer').find('.tranche-template:last .remove-tranche-btn').attr(
                'data-tranche-index', numTranches);

        });

        $(document).on('click', '.remove-tranche-btn', function() {
            var trancheIndex = $(this).closest('.tranche-template').data('tranche-index');
            $(this).closest('.tranche-template').remove();

            // Ré-indexer les tranches restantes
            $('.tranche-template').each(function(index) {
                $(this).attr('data-tranche-index', index);
                $(this).find('input, select').each(function() {
                    var name = $(this).attr('name').replace(/\[\d+\]/g, '[' + index +
                        ']');
                    $(this).attr('name', name);
                    $(this).attr('id', $(this).attr('id').replace(/\d+/, index));
                });
                $(this).find('label').each(function() {
                    var forAttr = $(this).attr('for').replace(/\d+/, index);
                    $(this).attr('for', forAttr);
                });
                $(this).find('.remove-tranche-btn').attr('data-tranche-index', index);
            });

            // Vérifier à nouveau les dates après suppression
            if (verifierDatesTranches() == 1) {
                alert('La date de chaque tranche doit être supérieure à celle de la précédente.');
            } else if (verifierDatesTranches() == 2) {
                alert('La date de chaque tranche doit être inférieure à celle de la suivante.');
            }
        });

        $(document).on('input', '.tranche-template input, .tranche-template select', function() {
            var totalMontantTranches = 0;
            // Calculer la somme actuelle des montants des tranches
            $('.tranche-template').each(function() {
                var montant = parseFloat($(this).find('.tranche-montant').val());
                if (!isNaN(montant)) {
                    totalMontantTranches += montant;
                }
            });

            var prixModule = parseFloat($('#prix').val());

            // Vérifier si la somme dépasse le prix du module
            if (!isNaN(prixModule) && totalMontantTranches > prixModule) {
                $(this).val(0);
                alert('La somme des tranches dépasse le prix du module.');
                // Vous pouvez ajouter d'autres actions nécessaires ici en cas de dépassement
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

        function verifierDatesTranches() {
            let valeur = 3
            $('.tranche-template').each(function(currentIndex) {
                var currentInputDate = new Date($(this).find('input[type="date"]').val());

                // Vérifier avec la tranche précédente si elle existe
                if (currentIndex > 0) {
                    var previousInputDate = new Date($('.tranche-template[data-tranche-index="' + (
                        currentIndex - 1) + '"] input[type="date"]').val());
                    if (currentInputDate <= previousInputDate) {
                        valeur = 1;

                    }
                }

                // Vérifier avec la tranche suivante si elle existe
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
                    event.preventDefault(); // Annuler la soumission du formulaire
                }
            }
        });

    });
</script>
@endsection
