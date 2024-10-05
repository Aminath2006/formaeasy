@extends('dashboard.layouts.master')

@section('content')

@section('title', 'Scolarité')

<div class="page-content">
    <div class="container-fluid">

        @if (session('success') || session('error'))
        <div class="alert @if (session('success')) alert-success @elseif (session('error')) alert-danger @endif alert-dismissible fade show" role="alert">
            <i class="mdi mdi-check-all me-2"></i>
            {{ session('success') ?? session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Factures</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Factures</a></li>
                            <li class="breadcrumb-item active">Factures en cours</li>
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
                            <div class="col-md-6">
                                <h4 class="card-title">Factures en cours</h4>
                            </div>
                            <div class="col-md-6 d-flex justify-content-end">
                                <a class="btn btn-info" href="{{ route('mes-comptabilite-solder-etudiants') }}" title="Voir les factures soldées">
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
                                        <td>{{
                                            number_format($comptabiliter->souscription->formation_module->module->prix,
                                            0, ',', ' ') }}</td>
                                       <td>{{ $comptabiliter->reduction ? $comptabiliter->reduction->pourcentage . '%' : 'Pas de réduction' }}</td>
                                        <td>{{ number_format($comptabiliter->montant, 0, ',', ' ')}}</td>
                                        <td>{{ number_format($comptabiliter->payer, 0, ',', ' ') }}</td>
                                        <td>{{ number_format($comptabiliter->montant - $comptabiliter->payer, 0, ',', '
                                            ') }}</td>
                                        <td>
                                            <span class="">
                                                <button data-id="{{ $comptabiliter->id }}" data-bs-toggle="modal" data-bs-target="#staticBackdrop" class="btn btn-info btn-sm me-2 details " title="Voir plus">
                                                    <i class="fa fa-eye"></i>
                                                </button>
                                            </span>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center">Aucune facture en cours</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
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
                        </div> <!-- end table-responsive-->
                    </div>
                </div>
            </div>
        </div> <!-- end row -->
    </div> <!-- container-fluid -->
</div>

@endsection


@section('scripts')
<script>
    $(document).ready(function() {
        function getDetailscomptabiliter(comptabiliter) {
            $.ajax({
                type: 'GET',
                url: '{{ route('get-details-comptabiliter', ':id') }}'.replace(':id', comptabiliter),
                success: function(response) {
                    $('.modal-body').empty();
                    $('.modal-body').append(response.html);
                    $('#titre-formation').text(response.formation)
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        }
        $('.details').on('click', function() {
            let comptabiliter = $(this).data('id')
            $('.modal-body').empty();
            $('.modal-body').append('<div class="loader-container"> <div class="loader"></div></div>')
            $('#titre-formation').text('')
            getDetailscomptabiliter(comptabiliter)
        })
    })

</script>
@endsection
