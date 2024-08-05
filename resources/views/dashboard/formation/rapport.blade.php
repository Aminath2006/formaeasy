@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'Formations')

    <div class="page-content">
        <div class="container-fluid">

            @if (session('success') || session('error'))
                <div
                    class="alert @if (session('success')) alert-success @elseif (session('error')) alert-danger @endif alert-dismissible fade show"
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
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">
                            <div class="row">
                                <div class="col-8">
                                    Rapport de la Formation : "{{$formation->nom}}

                                </div>
                                <div class="col-4">
                                    Générer Le {{date('Y-M-D  : H:i:s')}}
                                </div>
                            </div>
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="row justify-content-between">
                            <div class="col-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h4>Liste Des Modules </h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered align-middle mb-0">
                                                <thead>
                                                <tr>
                                                    <th>Nom</th>
                                                    <th>Prix</th>
                                                    <th>Nombre D'inscrit</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($data['modules'] as $module)
                                                    <tr>
                                                        <td>{{$module['module']}}</td>
                                                        <td>{{$module['prix']}}</td>
                                                        <td>{{$module['inscriptions_count']}}</td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="column">
                                    <div class="card text-center rounded">
                                        <div class=" flex justify-content-between card-title">
                                            <h5>Nombre De Modules</h5>
                                            {{count($data['modules'])}}
                                        </div>
                                    </div>
                                    <div class="card text-center rounded">
                                        <div class="flex justify-content-between card-title">
                                            <h5>Nombre D'Étudiants Inscrit</h5>
                                            {{$data['totalEtudiants']}}
                                        </div>
                                    </div>
                                    <div class="card text-center rounded">
                                        <div class=" flex justify-content-between card-title">
                                            <h5>Prix Total</h5>
                                            {{$data['totalPrice']}}
                                        </div>
                                    </div>
                                    <div class="card text-center rounded">
                                        <div class=" flex justify-content-between card-title">
                                            <h5>Prix Total Des Formations ayant au moins 1 Inscrit</h5>
                                            {{$data['realPrice']}}
                                        </div>
                                    </div>
                                    <div class="card text-center rounded  ">
                                        <div class=" flex justify-content-between card-title">
                                            <h5>Somme Total Comptabiliser pour cette Formation</h5>
                                            {{$data['paidPrice']}}
                                        </div>
                                    </div>
                                </div>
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
