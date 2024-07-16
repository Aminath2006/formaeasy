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
                                    <h4 class="card-title">Liste des comptes personnels</h4>
                                </div>
                                <div class="col-3">
                                    <input type="text" id="search" class="form-control" placeholder="Search Users..."
                                        onfocus="this.value='' ">
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>N°</th>
                                            <th>Nom complet</th>
                                            <th>Email</th>
                                            <th>Rôle</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="list-personnel">
                                        @if ($personnels->isEmpty())
                                            <tr>
                                                <td colspan="5" class="text-center">Aucune donnée dans le tableau</td>
                                            </tr>
                                        @else
                                            @foreach ($personnels as $personnel)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $personnel->nom }} {{ $personnel->prenom }}</td>
                                                    <td>
                                                        @if ($personnel->user)
                                                            {{ $personnel->user->email }}
                                                        @else
                                                            Aucun email associé
                                                        @endif
                                                    </td>
                                                    <td></td>
                                                    <td>
                                                        @if ($personnel->user)
                                                            <button type="button" title="Modifier l'email"
                                                                data-id = "{{ $personnel->id }}"
                                                                class="btn btn-primary btn-sm waves-effect waves-light"
                                                                id="editaccount">
                                                                <i class="fa fa-edit"></i>
                                                            </button>
                                                        @else
                                                            <button type="button"
                                                                class="btn btn-primary btn-sm waves-effect waves-light"
                                                                data-bs-toggle="modal" data-id = "{{ $personnel->id }}"
                                                                id="addaccount">
                                                                <i class="fa fa-plus-circle"></i>
                                                            </button>
                                                        @endif


                                                        <form action="" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" title="Supprimer l'email"
                                                                class="btn btn-danger btn-sm"><i class="fa fa-trash"></i>
                                                            </button>
                                                        </form>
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
    <!-- end container-fluid -->
    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Compte</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                </div>

            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $("#search").on("keyup", function() {
                // On recupère la valeur saisie par l'utilisateur dans le champ de recherche
                $query = $(this).val();
                // On envoie une requête Ajax GET vers l'URL de recherche avec la valeur saisie comme paramêtre
                $.ajax({
                    url: "{{ route('user.search') }}",
                    type: 'GET',
                    data: {
                        'search': $query
                    },

                    success: function(response) {
                        $('#list-personnel').empty();
                        $('#list-personnel').append(response.html);
                    }
                });
            });

            function formAdd(id) {
                $.ajax({
                    url: "{{ route('user.addform') }}",
                    type: 'GET',
                    data: {
                        'id': id
                    },
                    success: function(response) {
                        $('.modal-body').append(response.html);
                    }
                });
            }

            $('#addaccount').on('click', function() {
                var id = $(this).data('id');
                $('.modal-body').empty();
                $('.modal').modal('show');
                formAdd(id);
            });

            function formEdit(id) {
                $.ajax({
                    url: "{{ route('user.editform') }}",
                    type: 'GET',
                    data: {
                        'id': id
                    },
                    success: function(response) {
                        $('.modal-body').append(response.html);
                    }
                });
            }

            $('#editaccount').on('click', function() {
                var id = $(this).data('id');
                $('.modal-body').empty();
                $('.modal').modal('show');
                formEdit(id);
            });
        });
    </script>
@endsection
