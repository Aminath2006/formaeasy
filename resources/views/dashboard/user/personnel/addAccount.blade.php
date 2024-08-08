@extends('dashboard.layouts.master')
@section('title', 'personnels')
@section('content')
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
                        <h4 class="mb-sm-0 font-size-18">Personnels</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Personnels</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col">
                    <div class="card">
                        <div class="card-header">
                            <div class="row d-flex align-items-center justify-content-between">
                                <div class="col-3">
                                    <h4 class="card-title">Liste du personnel</h4>
                                </div>
                                <div class="col-3">
                                    <input type="text" id="search" class="form-control" placeholder="Search Users..."
                                        onfocus="this.value='' ">
                                </div>
                            </div>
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
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="list-personnel">
                                        @if (count($personnels) == 0)
                                            <tr>
                                                <td colspan="5" class="text-center">Aucune donnée dans le tableau</td>
                                            </tr>
                                        @else
                                            @foreach ($personnels as $personnel)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $personnel->nom }} {{ $personnel->prenom }}</td>
                                                    <th>{{ $personnel->sexe }}</th>
                                                    <td>{{ $personnel->phone }}</td>
                                                    <td>
                                                        <a href="{{ route('user.detail', $personnel->id) }}"
                                                            class="btn btn-primary btn-sm waves-effect waves-light"
                                                            data-id="{{ $personnel->id }}">
                                                            <i class="fa fa-plus-circle"></i>
                                                         </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div> <!-- end table-responsive-->
                        </div>
                    </div>
                    <!-- end card -->
                </div> <!-- end col -->
            </div> <!-- end row -->
        </div>
        <!-- end row -->
    </div>

@endsection

@section('scripts')
    <script>
        var type = 'personnel';
        $(document).ready(function() {
            $("#search").on("keyup", function() {
                // On recupère la valeur saisie par l'utilisateur dans le champ de recherche
                $query = $(this).val();
                // On envoie une requête Ajax GET vers l'URL de recherche avec la valeur saisie comme paramêtre
                $.ajax({
                    url: "{{ route('user.search') }}",
                    type: 'GET',
                    data: {
                        'search': $query,
                        'type': type
                    },

                    success: function(response) {
                        $('#list-personnel').empty();
                        $('#list-personnel').append(response.html);
                    }
                });
            });

            $('#personnel-table').DataTable({
                searching: false, // Désactiver la barre de recherche
                lengthChange: false,
                info: false,
                paging: false,
            });
        });
    </script>
@endsection
