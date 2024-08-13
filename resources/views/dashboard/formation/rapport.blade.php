@extends('dashboard.layouts.master')

@section('content')

@section('title', 'Formations')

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
                    <h4 class="mb-sm-0 font-size-18">Formations</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                            <li class="breadcrumb-item active">Formations</li>
                            <li class="breadcrumb-item active">Rapport</li>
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
                        <h4 class="card-title">
                            Rapport de la Formation : "{{ $formation->nom }}"
                            <span class="float-end">Généré le {{ date('Y-m-d H:i:s') }}</span>
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Modules | Prix</th>
                                        <th>Nombre Total Étudiants Inscrits</th>
                                        <th>Somme Total a Comptabilisée</th>
                                        <th>Somme Totale Comptabilisée</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data['modules'] as $module)
                                        <tr>
                                            <td>{{ $module['module'] }} | {{ $module['prix'] }}</span></td>
                                             <td>{{ $data['totalEtudiants'] }}</td>
                                            <td>{{ $data['realPrice'] }}</td>
                                            <td>{{ $data['paidPrice'] }}</td>
                                        </tr>
                                    @endforeach
                                        <tr>
                                            <td>Total</td>
                                            <td>{{ $data['totalEtudiants'] }}</td>
                                            <td>{{ $data['realPrice'] }}</td>
                                            <td>{{ $data['paidPrice'] }}</td>
                                        </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end row -->
    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->

@endsection
