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
                            <div class="row">
                                <div class="col-">
                                    <h4 class="card-title">Liste des personnels</h4>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <form class=" ">
                                <div class="row">
                                    <div class="col-md-4   ">
                                        <div class="app-search">
                                            <div class="position-relative">
                                                <input type="text" name="search"
                                                       @if (isset($q)) value = "{{ $q }}" @endif
                                                       class="form-control" placeholder="Search...">
                                                <button class="btn btn-primary" name="sort" type="submit"><i
                                                        class="bx bx-search-alt align-middle"></i></button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mt-md-3 col-6">
                                        <button class="btn btn-primary btn   waves-effect"
                                                title="Réinitialiser le Filtre" type="submit" name="reset"><i
                                                class="fa fa-sync-alt"> </i>
                                            <span>Réinitialiser</span>
                                        </button>
                                    </div>
                                    <div class="col-md-4 mt-md-3 col-6">
                                        <button class="btn btn-light waves-effect waves-light "
                                                title="Exporter"
                                                type="submit" name="print">
                                            <i class="bi bi-file-earmark-pdf-fill"></i>
                                            <span>Exporter</span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                            <div class="table-responsive">
                                <table id="personnel-table" class=" text-center table table-bordered align-middle mb-0">

                                    <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom complet</th>
                                        <th>Adresse</th>
                                        <th>Téléphone</th>
                                        <th>Total d'heure</th>
                                        <th>Montant dûe</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody id="personnel-body">
                                    @if ($data == [])
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @else
                                        @foreach ($data as $personnel)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $personnel['nom'] }} </td>
                                                <td>{{ $personnel['tel'] }}</td>
                                                <td>{{ $personnel['adresse'] }}</td>

                                                <td>{{ $personnel['heures'] }}</td>
                                                <td>{{ number_format( $personnel['montant'], 0, ',', ' ') }}</td>
                                                <td class="d-flex justify-content-around">
                                                    <span class="text-center">
                                                        <a href="{{ route('paiements.personnel', $personnel['id']) }}"
                                                           class="btn btn-info btn-sm" title="Payer une partie">
                                                            <i class="fa fa-eye"></i>
                                                        </a>

                                                    </span>
                                                    <span class="text-center">
                                                        <form action="{{route("tout-payer")}}" method="post" onsubmit="return confirm('Voulez-vous vraiment initier ce paiement ?');">
                                                            @csrf
                                                            <input type="hidden" name="montantinput" id="montantinput" value="{{$personnel['montant']}}">
                                                            <input type="hidden" name="dureetotalinput" id="duree-total-input" value="{{$personnel['heures']}}">
                                                            <input type="hidden" name="personnels_id" value="{{$personnel['id']}}">
                                                            <button class="btn btn-success btn-sm" title="Tous payer">
                                                                <i class="fa fa-money-check mx-1"></i>
                                                            </button>
                                                        </form>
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
