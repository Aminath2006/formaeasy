@php use Carbon\Carbon;
   Carbon::setLocale('fr');
@endphp
@extends('dashboard.layouts.master')

@section('style')
    <style>
        .select2-container {
            z-index: 99999; /* Assurez-vous que Select2 est au-dessus du modal */
            width: 100% !important; /* Forcer la largeur à 100% */
        }

        .select2-dropdown {
            z-index: 99999;
        }

        .select2-selection--single {
            height: calc(1.5em + 0.75rem + 2px) !important; /* Ajuste la hauteur pour correspondre aux autres champs de formulaire */
            line-height: 1.5 !important;
        }

        .select2-container--dark .select2-selection--single {
            background-color: #333;
            border: 1px solid #444;
            color: #fff;
        }

        .select2-container--dark .select2-dropdown {
            background-color: #333;
            border: 1px solid #444;
            color: #fff;
        }

        .select2-container--dark .select2-results__option {
            background-color: #333;
            color: #fff;
        }

        .select2-container--dark .select2-results__option--highlighted {
            background-color: #444;
        }
    </style>
@endsection
@section('content')

    @section('title', 'Emargements')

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
                        <h4 class="mb-sm-0 font-size-18">Emargements Non Payer</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item">Emargements</li>
                                <li class="breadcrumb-item active">Non Payer</li>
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
                            <div class="row d-flex justify-content-between">
                                <div class="col-4">
                                    <h4 class="card-title">Ce Mois</h4>
                                </div>

                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="emargement-table table table-bordered align-middle mb-0">

                                    <thead>
                                    <tr class="text-center">
                                        <th>N°</th>
                                        <th>Cours</th>
                                        <th>Durée</th>
                                        <th>Jour</th>
                                        <th>Payé</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @if ($emargements->isEmpty())
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @else
                                        @foreach ($emargements as $emargement)
                                            <tr class="text-center">
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $emargement->formation_module_cours->cours->nom }} </td>
                                                <td>{{ $emargement->duration }}</td>
                                                <td>
                                                    {{ Carbon::parse($emargement->created_at)->isoFormat('LLLL') }}
                                                </td>
                                                <td>@if($emargement->paid == 1)
                                                        <i class="bi bi-check text-success fs-3"></i>
                                                    @else
                                                        <i class="bi bi-x text-danger fs-3"></i>
                                                    @endif</td>

                                            </tr>
                                        @endforeach
                                        {{$emargements->links()}}
                                    @endif
                                    </tbody>
                                </table>
                            </div> <!-- end table-responsive-->
                        </div>
                    </div>
                    <!-- end cardaa -->
                </div> <!-- end col -->

            </div> <!-- end row -->
            <div class="row">

                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row d-flex justify-content-between">
                                <div class="col-4">
                                    <h4 class="card-title">Mois Antérieurs</h4>
                                </div>

                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class=" emargement-table table table-bordered align-middle mb-0">

                                    <thead>
                                    <tr class="text-center">
                                        <th>N°</th>
                                        <th>Cours</th>
                                        <th>Durée</th>
                                        <th>Jour</th>
                                        <th>Payé</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @if ($otherEmargements->isEmpty())
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @else
                                        @foreach ($emargements as $emargement)
                                            <tr class="text-center">
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $emargement->formation_module_cours->cours->nom }} </td>
                                                <td>{{ $emargement->duration }}</td>
                                                <td>
                                                {{ Carbon::parse($emargement->created_at)->isoFormat('LLLL') }}
                                                </td>
                                                <td>@if($emargement->paid == 1)
                                                        <i class="bi bi-check text-success fs-3"></i>
                                                    @else
                                                        <i class="bi bi-x text-danger fs-3"></i>
                                                    @endif</td>

                                            </tr>
                                        @endforeach
                                        {{$emargements->links()}}
                                    @endif
                                    </tbody>
                                </table>
                            </div> <!-- end table-responsive-->
                        </div>
                    </div>
                    <!-- end cardaa -->
                </div> <!-- end col -->

            </div> <!-- end row -->
        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

    <script src="dashboard/emargement/js/input-tel.js"></script>

@endsection

@section('scripts')
    <script>
        $('.emargement-table').DataTable({
            lengthChange: false,
            info: false,
            paging: false,
        });

    </script>

@endsection
