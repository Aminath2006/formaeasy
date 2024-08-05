@extends('dashboard.layouts.master')

@section('content')

@section('title', 'personnels')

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
                    <h4 class="mb-sm-0 font-size-18">Paiements</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Paiements</a></li>
                            <li class="breadcrumb-item active">Personnels</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->
            <div class="col-">
                <div class="col-12 mb-3">
                    <div class="row">
                        <div class="col-6">
                            <select name="formation" class="form-select text-center" id="formation">
                                <option value="">Choisir une formation</option>
                                @foreach ($formations as $formation)
                                    <option value="{{ $formation->id }}">{{ $formation->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <select name="module" class="form-select text-center" id="moduleName">
                                <option value="">Choisir un module</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        <div class="row">
            <!-- end col -->
            <div class="col-12">

                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-">
                                <h4 class="card-title">Liste des personnels</h4>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="personnel-table" class="table table-bordered align-middle mb-0">

                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom complet</th>
                                        <th>Adresse</th>
                                         <th>Téléphone</th>
                                        <th>Somme Dûe</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @if ($data == [])
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @else
                                    @foreach ($data as $personnel)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $personnel['nom'] }} </td>
                                                <td>{{ $personnel['tel'] }}</td>
                                                <td>{{ $personnel['adresse'] }}</td>
                                                <td>{{ $personnel['montant'] }}</td>
                                                <td class="text-center" >
                                                    <span class="text-center">
                                                        <a href="{{ route('paiements.personnel', $personnel['id']) }}"
                                                            class="btn btn-info btn-sm" title="Voir plus">
                                                            <i class="fa fa-eye"></i>
                                                        </a>

                                                    </span>
                                                    <span class="text-center">
                                                        <a href="{{ route('paiements.personnel', $personnel['id']) }}"
                                                           class="btn btn-info btn-sm" title="Voir plus">
                                                            <i class="dollar-sign"></i>
                                                        </a>

                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div> <!-- end table-responsive-->
                    </div>
                </div>
                <!-- end cardaa -->
            </div> <!-- end col -->
            <!-- end row -->
        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

@endsection

@section('scripts')
    <script>
        $('#personnel-table').DataTable({
            searching: false, // Désactiver la barre de recherche
            lengthChange: false,
            info: false,
            paging: false,
        });

        $(document).ready(function () {
            // Changement de la formation sélectionnée
            $('#formation').change(function () {
                var formation_id = $(this).val();
                if (formation_id) {
                    $.ajax({
                        url: "{{ route('get-modules-for-personnel', ':formation_id') }}".replace(
                            ':formation_id', formation_id),
                        type: "GET",
                        dataType: "json",
                        success: function (response) {
                            $('#moduleName').empty();
                            $('#moduleName').append(
                                '<option value="">Choisir un module</option>');
                            $.each(response.modules, function (key, module) {
                                $('#moduleName').append('<option value="' + module.id +
                                    '">' + module.nom + '</option>');
                            });
                        },
                        error: function (xhr, status, error) {
                            console.error('Erreur lors de la récupération des modules:', error);
                        }
                    });
                } else {
                    $('#moduleName').empty();
                    $('#moduleName').append('<option value="">Veuillez choisir une formation</option>');
                }
            });


            // Changement du module sélectionné
            $('#moduleName').change(function () {
                var module_id = $(this).val();
                var formation_id = $('#formation').val();

                if (module_id && formation_id && personnel_id) {
                    $.ajax({
                        url: "{{ route('get-cours-by-modules-for-personnel') }}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            formationId: formation_id,
                            moduleId: module_id,
                            personnelId: personnel_id
                        },
                        dataType: "json",
                        success: function (response) {
                            if (response.success) {

                            } else {

                            }
                        },
                        error: function (xhr, status, error) {
                            console.error('Erreur lors de la sélection des cours:', error);
                        }
                    });
                }
            });


        });

    </script>
@endsection

