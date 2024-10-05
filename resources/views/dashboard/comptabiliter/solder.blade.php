@extends('dashboard.layouts.master')

@section('content')

@section('title', 'comptabilier')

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
                    <h4 class="mb-sm-0 font-size-18">Facture soldée pour l'etudiant :
                        {{ $etudiant->nom . ' ' . $etudiant->prenom }}</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Gestion scolarité</a></li>
                            <li class="breadcrumb-item active">Facture soldée</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-5 my-1">
                                <select id="formation-select" class="form-select w-100">
                                    <option value="tout">Tous les formations</option>
                                    @foreach ($formations as $formation)
                                        <option value="{{ $formation->id }}">{{ $formation->nom }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-5 my-1">
                                <select id="module-select" class="form-select w-100">
                                    <option value="{{ null }}">Sélectionner un module</option>
                                </select>
                            </div>

                            <div class="col-md d-flex justify-content-end my-1">
                                <a class="btn btn-info" href="{{ route('get-comptabilite-etudiant', $id) }}">
                                    <i class="fas fa-file-invoice-dollar me-2"></i>Voir les factures en cours
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" id="table">
                            <table id="table-solder" class="table table-bordered align-middle mb-0">

                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Formation</th>
                                        <th>Module</th>
                                        <th>Scolarité</th>
                                        <th>Réduction(%)</th>
                                        <th>Montant a payé</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody class="solder-table">

                                    @forelse ($solders as $solder)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>

                                            <td>{{ $solder->souscription->formation_module->formation->nom }}</td>
                                            <td>{{ $solder->souscription->formation_module->module->nom }}</td>
                                            <td>{{ number_format($solder->souscription->formation_module->module->prix, 0, ',', ' ') }}</td>
                                            <td>{{ $solder->reduction?->pourcentage}}</td>
                                            <td>{{ number_format($solder->montant, 0, ',', ' ')}}</td>
                                            <td>
                                                <span class="text-success h5"> <i class="fa fa-check-circle"></i>
                                                    Payé</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">Aucune facture soldée</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div> <!-- end table-responsive-->
                    </div>

                </div>
                <input type="hidden" name="etudiants_id" id="etudiants_id" value="{{ $id }}">

            </div>


        </div> <!-- end row -->
    </div> <!-- container-fluid -->
</div>

@endsection

@section('scripts')
<script>


    $(document).ready(function() {
        // Changement de la formation sélectionnée
        $('#formation-select').change(function() {
            $('#module-select').empty();
            $('#module-select').append(
                '<option value="">Choisir un module</option>');
            var formation_id = $(this).val();
            var etudiants_id = $('#etudiants_id').val(); // Assurez-vous de récupérer la valeur ici
            if (formation_id !== 'tout') {
                $.ajax({
                    url: "{{ route('get-modules-for-personnel', ':formation_id') }}".replace(
                        ':formation_id', formation_id),
                    type: "GET",
                    dataType: "json",
                    success: function(response) {
                        $('#module-select').empty();
                        $('#module-select').append(
                            '<option value="">Choisir un module</option>');
                        $.each(response.modules, function(key, module) {
                            $('#module-select').append('<option value="' + module
                                .id + '">' + module.nom + '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Erreur lors de la récupération des modules:', error);
                    }
                });
            }
            getcomptabiliterformation(formation_id, etudiants_id);
        });
        $('#module-select').change(function() {
            var formation_id = $('#formation-select').val();
            var module_id = $(this).val();
            var etudiants_id = $('#etudiants_id').val(); // Assurez-vous de récupérer la valeur ici
            if (module_id && formation_id) {

                getcomptabiliterformation(formation_id, etudiants_id, module_id);
            }
        });

        var table = $('#table-solder').DataTable();

        function getcomptabiliterformation(formation_id, etudiants_id, module_id = null) {
            $.ajax({
                url: "{{ route('get-comptabiliter-formation') }}",
                type: "POST",
                data: {
                    'formation_id': formation_id,
                    'etudiants_id': etudiants_id,
                    '_token': '{{ csrf_token() }}',
                    'solder': 1,
                    'module_id': module_id
                },
                success: function(response) {
                    $('#table').empty();
                    $('#table').html(response.html);
                },
                error: function(xhr, status, error) {
                    console.error('Erreur lors de la récupération des modules:', error);
                }
            });
        }

    });
</script>
@endsection
