@extends('dashboard.layouts.master')

@section('content')

@section('title', 'Détails de la formation')

<div class="page-content">
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">{{ $formation->nom }}</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('formations.index') }}">Formations</a>
                            </li>
                            <li class="breadcrumb-item active">Détails</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="row">
                {{--                    <div class="col-5"> --}}
                {{--                        <div class="card"> --}}
                {{--                            <div class="card-header"> --}}
                {{--                                <h4 class="card-title">Détails</h4> --}}
                {{--                            </div> --}}
                {{--                            <div class="card-body"> --}}
                {{--                                <div class=""> --}}
                {{--                                    <div class="row mb-2"> --}}
                {{--                                        <div class=""><strong>Nom: </strong> {{ $formation->nom }}</div> --}}
                {{--                                    </div> --}}
                {{--                                    <div class="row mb-2"> --}}
                {{--                                        <div class=""><strong>Description: </strong> {{ $formation->Description }} --}}
                {{--                                        </div> --}}
                {{--                                    </div> --}}
                {{--                                    <div class="row mb-2"> --}}
                {{--                                        <div class=""><strong>Date de début: </strong> {{ $formation->date_debut }} --}}
                {{--                                        </div> --}}
                {{--                                    </div> --}}
                {{--                                    <div class="row mb-2"> --}}
                {{--                                        <div class=""><strong>Date de fin: </strong> {{ $formation->date_fin }}</div> --}}
                {{--                                    </div> --}}

                {{--                                    <a href="{{ route('formations.index') }}" class="btn btn-primary">Retour à la --}}
                {{--                                        liste</a> --}}
                {{--                                </div> --}}

                {{--                            </div> --}}
                {{--                        </div> --}}

                {{--                    </div> --}}
                {{--                    <div class="col-12"> --}}
                {{--                        <div class="card"> --}}
                {{--                            <div class="card-header"> --}}
                {{--                                <div class="row"> --}}
                {{--                                    <div class="col-md-6"> --}}
                {{--                                        <h4 class="card-title">Ressources liées</h4> --}}
                {{--                                    </div> --}}
                {{--                                    <div class="col-md-6"> --}}
                {{--                                        <select class="form-control @error('type') is-invalid @enderror" name="type" --}}
                {{--                                                id="type"> --}}
                {{--                                            <option value="">Choisir un type</option> --}}
                {{--                                            <option value="financier">Financier</option> --}}
                {{--                                            <option value="materiel">Matériel</option> --}}
                {{--                                        </select> --}}
                {{--                                    </div> --}}
                {{--                                </div> --}}
                {{--                            </div> --}}
                {{--                            <div class="card-body"> --}}
                {{--                                <table id="ressource-table" class="table table-bordered align-middle mb-0"> --}}
                {{--                                    <thead> --}}
                {{--                                    <tr> --}}
                {{--                                        <th>N°</th> --}}
                {{--                                        <th>Nom</th> --}}
                {{--                                        <th>Description</th> --}}
                {{--                                        <th>Prix</th> --}}
                {{--                                        <th>Type</th> --}}
                {{--                                    </tr> --}}
                {{--                                    </thead> --}}
                {{--                                    <tbody id="ressource"> --}}

                {{--                                    </tbody> --}}
                {{--                                </table> --}}
                {{--                            </div> --}}
                {{--                        </div> --}}

                {{--                    </div> --}}
            </div>
            <div class="col-4">
            </div> <!-- end row -->
            <div class="row">
                <div class="col-5">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Liste des modules</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="module-table" class="table table-bordered align-middle mb-0">

                                    <thead>
                                        <tr>
                                            <th>N°</th>
                                            <th>Nom</th>
                                            <th>Prix</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($modules as $key => $module)
                                            <tr>
                                                <td>{{ ++$key }}</td>
                                                <td>{{ $module->nom }}</td>
                                                <td>{{ $module->prix }}</td>
                                                <td>
                                                    <button id="lignes{{ $module->id }}"
                                                        data-module="{{ $module->id }}"
                                                        data-formation="{{ $formation->id }}"
                                                        class="btn btn-primary btn-sm selectedModule @if ($module->existe) hiddenElement @endif "
                                                        title="Ajouter module">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                    <button id="ligne{{ $module->id }}"
                                                        data-module="{{ $module->id }}"
                                                        data-formation="{{ $formation->id }}"
                                                        class="btn btn-danger btn-sm selectedModule @if ($module->existe === false) hiddenElement @endif  "
                                                        title="Retirer module">
                                                        <i class="fa fa-minus"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div> <!-- end table-responsive-->
                        </div>
                    </div>
                </div>
                <div class="col-7">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Modules ajoutés</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="module-add-table" class="table table-bordered align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width: 50px">N°</th>
                                            <th>Nom</th>

                                        </tr>
                                    </thead>
                                    <tbody id="body-module">
                                        @forelse ($listemodulesFormation as $key => $module)
                                            <tr>
                                                <td> {{ ++$key }} </td>
                                                <td> {{ $module->nom }} </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="2" class="text-center">Aucun module ajouté</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div> <!-- end table-responsive-->
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->
@endsection

@section('scripts')
    <script>
        $('#module-table').DataTable({});

        function getModules(formationId) {
            $.ajax({
                type: 'GET',
                url: '{{ route('get-modules', ':id') }}'.replace(':id', formationId),
                success: function(response) {
                    // Effacer le contenu actuel du tableau
                    $('#body-module').empty();

                    // Parcourir les modules et les ajouter au tableau
                    if (response.length == 0) {
                        $('#body-module').append(
                            '<tr><td colspan="2" class="text-center">Aucun module ajouté</td></tr>');
                    } else {
                        $.each(response, function(index, module) {
                            $('#body-module').append('<tr><td>' + (parseInt(index) + 1) + '</td><td>' +
                                module.nom + '</td></tr>');
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error(error); // Afficher l'erreur dans la console
                }
            });
        }

        $('.selectedModule').on('click', function() {
            let module = $(this).attr('data-module');
            let formation = $(this).attr('data-formation')
            $.ajax({
                type: 'POST',
                url: '{{ route('associer-module') }}', // Utilisation de la route Laravel nommée
                data: {
                    formation_id: formation,
                    module_id: module,
                    _token: '{{ csrf_token() }}' // Ajouter le jeton CSRF pour la protection
                },
                success: function(response) {
                    // Afficher un message de succès

                    if (response.attacher) {
                        $('#lignes' + module).addClass('hiddenElement');
                        $('#ligne' + module).removeClass('hiddenElement');
                    } else {
                        $('#ligne' + module).addClass('hiddenElement');
                        $('#lignes' + module).removeClass('hiddenElement');
                    }
                    if (response.attacher) {
                        $('#lignes' + module).addClass('hiddenElement');
                        $('#ligne' + module).removeClass('hiddenElement');
                    } else {
                        $('#ligne' + module).addClass('hiddenElement');
                        $('#lignes' + module).removeClass('hiddenElement');
                    }

                    getModules(formation);
                    getModules(formation);

                    showNotification('success', 'Succès', response.message);
                },
                error: function(xhr, status, error) {
                    // Afficher un message d'erreur
                    showNotification('error', 'Erreur',
                        'Une erreur s\'est produite. Veuillez réessayer.');

                }
            })
        })
                }
            })
        })

        {{-- var ressources = $('#ressource-table').DataTable({}); --}}

        {{-- $('#type').change(function () { --}}
        {{--    var type_ressource = $(this).val(); --}}
        {{--    var formation_id = {{ $formation->id }}; --}}

        {{--    if (formation_id && type_ressource) { --}}
        {{--        $.ajax({ --}}
        {{--            url: "{{ route('get-ressources-by-type-for-formation') }}", --}}
        {{--            type: "GET", --}}
        {{--            data: { --}}
        {{--                _token: "{{ csrf_token() }}", --}}
        {{--                formationId: formation_id, --}}
        {{--                type: type_ressource, // Assurez-vous que type_ressource contient la valeur attendue --}}
        {{--            }, --}}
        {{--            success: function (response) { --}}
        {{--                ressources.destroy(); --}}
        {{--                $('#ressource').empty(); --}}
        {{--                $('#ressource').append(response.html); --}}
        {{--                var ressources = $('#ressource-table').DataTable({}); --}}
        {{--            }, --}}
        {{--            error: function (xhr, status, error) { --}}
        {{--                console.error('Erreur lors de la récupération des ressources:', error); --}}
        {{--            } --}}
        {{--        }); --}}
        {{--    } --}}
        {{-- }); --}}
    </script>
@endsection
