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

        <div class="row">
            <!-- end col -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Liste des personnels</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="personnel-table" class="table table-bordered align-middle mb-0">

                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom complet</th>
                                        <th>Sexe</th>
                                         <th>Téléphone</th>
                                        <th>Adresse</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($personnels->isEmpty())
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @else
                                        @foreach ($personnels as $personnel)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $personnel->nom }} {{ $personnel->prenom }}</td>
                                                <td>
                                                    @if ($personnel->sexe == 'M')
                                                        Masculin
                                                    @else
                                                        Féminin
                                                    @endif
                                                </td>
                                                 <td>{{ $personnel->phone }}</td>
                                                <td>{{ $personnel->adresse }}</td>
                                                <td class="text-center" >
                                                    <span class="text-center">
                                                        <a  href="{{ route('paiements.personnel', $personnel->id) }}"
                                                            class="btn btn-info btn-sm" title="Voir plus">
                                                            <i class="fa fa-eye"></i>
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
    </script>
@endsection

