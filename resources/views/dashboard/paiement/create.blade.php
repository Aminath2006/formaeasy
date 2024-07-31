@php
    use Carbon\Carbon;Carbon::setLocale('fr');
@endphp
@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'personnels')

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
                        <h4 class="mb-sm-0 font-size-18">Paiements</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Paiements</a></li>
                                <li class="breadcrumb-item ">Personnels</li>
                                <li class="breadcrumb-item active">{{$personnel->nom . ' ' . $personnel->prenom}}</li>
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
                                    <h4 class="card-title">Liste des Emargements Non Payées</h4>
                                </div>

                            </div>
                        </div>
                        <div class=" card-body">
                            <div class="table-responsive">
                                <table id="emargement-table" class="table table-bordered align-middle mb-0">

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
                                                <td>{{ $emargement->created_at }}</td>
                                                <td class="text-center">
                                                    <form action="" method="POST">
                                                        @csrf
                                                        <input type="hidden" value="{{$emargement->id}}"
                                                               name="emargements_id">
                                                        <button type="submit" class="btn btn-sm btn-primary">Payer
                                                        </button>
                                                    </form>
                                                </td>


                                            </tr>
                                            @error('emargements_id')
                                            <div class=" my-4 ">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                            @enderror
                                        @endforeach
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
                                    <h4 class="card-title">Liste des Paiements Non Comfirmées</h4>
                                </div>

                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="personnel-table" class="table table-bordered align-middle mb-0">

                                    <thead>
                                    <tr class="text-center">
                                        <th>N°</th>
                                        <th>Emargement N°</th>
                                        <th>En Attente Depuis Le</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @if ($paiementEnAttente == [])
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @else
                                        @foreach ($paiementEnAttente as $paiement)
                                            <tr class="text-center">
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $paiement->emargement->id }}</td>
                                                <td>
                                                    {{ Carbon::parse($paiement->created_at)->isoFormat('LLLL') }}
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

            </div> <!-- end row -->
            <div class="row">

                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row d-flex justify-content-between">
                                <div class="col-4">
                                    <h4 class="card-title">Liste des Paiements Comfirmées</h4>
                                </div>

                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="personnel-table" class="table table-bordered align-middle mb-0">

                                    <thead>
                                    <tr class="text-center">
                                        <th>N°</th>
                                        <th>Emargement N°</th>
                                        <th>Comfirmer Depuis Le</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @if ($paiementComfirmer == [])
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @else
                                        @foreach ($paiementComfirmer as $paiement)
                                            <tr class="text-center">
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $paiement->emargement->id }}</td>
                                                <td>
                                                    {{ Carbon::parse($paiement->updated_at)->isoFormat('LLLL') }}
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

            </div> <!-- end row -->
        </div>
        <!-- End Page-content -->

        @endsection

        @section('scripts')
            <script>

            </script>
@endsection

