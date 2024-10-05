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
                    <h4 class="mb-sm-0 font-size-18">Factures</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Factures</a></li>
                            <li class="breadcrumb-item active">Factures soldées</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="card-title">Factures soldées</h4>
                            </div>
                            <div class="col-md-6 d-flex justify-content-end">
                                <a class="btn btn-info" href="{{ route('mes-comptabilite',  Auth::user()->etudiant_id) }}">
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
                                            <td>{{ $solder->reduction ? $solder->reduction->pourcentage . '%' : 'Pas de réduction' }}</td>

                                            <td>{{ number_format($solder->montant, 0, ',', ' ')}}</td>
                                            <td>
                                                <span class="text-success h5"> <i class="fa fa-check-circle"></i>
                                                    Payé</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune facture soldée</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div> <!-- end table-responsive-->
                    </div>

                </div>
            </div>


        </div> <!-- end row -->
    </div> <!-- container-fluid -->
</div>

@endsection
