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
                        <h4 class="mb-sm-0 font-size-18">Étudiants</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Étudiants</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <a href="{{ route('get-comptabilite-etudiant', $id) }}" class="btn btn-info h4" type="button"> Facture en cours </a>
                            <a class="btn btn-success h4" href="{{ route('solder-comptabilite-etudiants', $id ) }}"><i type="button"></i>Facture soldée</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0">

                                    <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Formation</th>
                                        <th>Module</th>
                                        <th>Scolarité</th>
                                        <th>Status</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                        @forelse ($solders as $solder)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $solder->souscription->formation->nom  }}</td>
                                                <td>{{ $solder->souscription->modules->nom  }}</td>
                                                <td>{{ $solder->montant }}</td>
                                                <td>
                                                    <span class="text-success h5"> <i class="fa fa-check-circle"></i> Payé</span>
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

                </div>


            </div> <!-- end row -->
        </div> <!-- container-fluid -->
    </div>

@endsection
