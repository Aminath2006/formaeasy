@extends('dashboard.layouts.master')

@section('content')

@section('title', 'gestion  scolarité')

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
                    <h4 class="mb-sm-0 font-size-18">Facture en cours pour l'etudiant :
                        {{ $etudiant->nom . ' ' . $etudiant->prenom }}</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Gestion scolarité</a></li>
                            <li class="breadcrumb-item active">Détails scolarité</li>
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
                                <a class="btn btn-info" href="{{ route('solder-comptabilite-etudiants', $id) }}">
                                    <i class="fas fa-file-invoice-dollar me-2"></i>Voir les factures soldées
                                </a>
                            </div>
                        </div>

                    </div>

                    <div class="card-body">
                        <div class="table-responsive" id="table">
                            <table class=" compte-table table table-bordered align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Formation</th>
                                        <th>Module</th>
                                        <th>Scolarité</th>
                                        <th>Réduction(%)</th>
                                        <th>Montant a payé</th>
                                        <th>Montant payé</th>
                                        <th>Montant restant</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="compte-body">

                                    @forelse ($comptabiliters as $comptabiliter)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $comptabiliter->souscription->formation_module->formation->nom }}
                                            </td>

                                            <td>{{ $comptabiliter->souscription->formation_module->module->nom }}</td>
                                            <td>{{  number_format($comptabiliter->souscription->formation_module->module->prix, 0, ',', ' ') }}</td>
                                            <td>{{ $comptabiliter->reduction?->pourcentage}}</td>
                                            <td>{{  number_format($comptabiliter->montant, 0, ',', ' ')}}</td>
                                            <td>{{  number_format($comptabiliter->payer, 0, ',', ' ') }}</td>
                                            <td>{{  number_format($comptabiliter->montant - $comptabiliter->payer, 0, ',', ' ') }}</td>
                                            <td>
                                                <span class="">
                                                    <button class="btn btn-success btn-sm ms-2 payer "
                                                        data-id="{{ $comptabiliter->id }}" data-bs-toggle="modal"
                                                        data-bs-target="#staticBackdrop">Payer</button>
                                                    <button data-id="{{ $comptabiliter->id }}" data-bs-toggle="modal"
                                                        data-bs-target="#staticBackdrop"
                                                        class="btn btn-info btn-sm me-2 details " title="Voir plus">
                                                        <i class="fa fa-eye"></i>
                                                    </button>
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune facture en cours</td>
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
<!-- End Page-content -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg ">
        <div class="modal-content   ">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel"><span id="titre-formation"></span> </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="loader-container">
                    <div class="loader"></div>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection
@section('scripts')

<script>
    function getComptabiliter(comptabiliter) {
        $.ajax({
            type: 'GET',
            url: '{{ route('get-comptabiliter', ':id') }}'.replace(':id', comptabiliter),
            success: function(response) {
                if (response.success) {
                    $('.modal-body').empty();
                    $('.modal-body').append(response.html);
                    $('#titre-formation').text(response.formation);
                } else {
                    console.error(response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    }

    function getDetailscomptabiliter(comptabiliter) {

        $.ajax({
            type: 'GET',
            url: '{{ route('get-details-comptabiliter', ':id') }}'.replace(':id', comptabiliter),
            success: function(response) {
                console.log(response);
                $('.modal-body').empty();
                $('.modal-body').append(response.html);
                $('#titre-formation').text(response.formation)
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    }

    $('.payer').on('click', function() {
        let comptabiliter = $(this).data('id')
        $('.modal-body').empty();
        $('.modal-body').append('<div class="loader-container"> <div class="loader"></div></div>')
        $('#titre-formation').text('')
        getComptabiliter(comptabiliter)
    })

    $('.details').on('click', function() {
        let comptabiliter = $(this).data('id')
        $('.modal-body').empty();
        $('.modal-body').append('<div class="loader-container"> <div class="loader"></div></div>')
        $('#titre-formation').text('')
        getDetailscomptabiliter(comptabiliter)
    })

    $(document).on('submit', 'form', function(event) {
        var montantInsere = parseInt($('#montant-insere').val());
        var montantRestant = parseInt($('#montant-restant').val());

        if (montantInsere > montantRestant) {
            alert("Le montant que vous avez inséré est supérieur au montant restant pour l'étudiant");
            event.preventDefault();
        }
    });

    var table = $('.compte-table').DataTable();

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

        function getcomptabiliterformation(formation_id, etudiants_id, module_id = null) {
            $.ajax({
                url: "{{ route('get-comptabiliter-formation') }}",
                type: "POST",
                data: {
                    'formation_id': formation_id,
                    'etudiants_id': etudiants_id,
                    '_token': '{{ csrf_token() }}',
                    'solder': 0,
                    'module_id': module_id
                },
                success: function(response) {
                    $('#table').empty();
                    $('#table').append(response.html);

                },
                error: function(xhr, status, error) {
                    console.error('Erreur lors de la récupération des modules:', error);
                }
            });
        }

    });
</script>

@endsection
