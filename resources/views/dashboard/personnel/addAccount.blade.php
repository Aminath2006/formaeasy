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
                                                            <a href="{{ route('personnels.edit', $personnel->id) }}"
                                                                title="Modifier l'email"
                                                                class="btn btn-primary btn-sm waves-effect waves-light"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#staticBackdropedit{{ $personnel->id }}">
                                                                <i class="fa fa-edit"></i>
                                                            </a>
                                                        @else
                                                            <button type="button"
                                                                class="btn btn-primary btn-sm waves-effect waves-light"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#staticBackdrop{{ $personnel->id }}">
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

            @foreach ($personnels as $personnel)
                <div class="modal fade" id="staticBackdropedit{{ $personnel->id }}" data-bs-backdrop="static"
                    data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true"
                    role="dialog">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Compte</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="enseignantForm" class="needs-validation" novalidate
                                    action="{{ route('user.update', $personnel->user->id) }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="container">
                                        <div class="row mb-1">
                                            <div class="col-md-12">
                                                <label for="email" class="form-label">Email</label>
                                                <input type="email"
                                                    class="form-control @error('email') is-invalid @enderror"
                                                    value="{{ old('email', $personnel->user->email) }}" name="email" id="email"
                                                    placeholder="Ex : qy6Vj@example.com">
                                                @error('email')
                                                    <div class="my-4">
                                                        <span class="alert alert-danger">{{ $message }}</span>
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                    </div> <!-- end container -->
                                    <div class="d-flex justify-content-between">
                                        <button type="button" class="btn btn-light my-2"
                                            data-bs-dismiss="modal">Close</button>
                                        <button class="btn btn-primary waves-effect waves-light my-2" type="submit">
                                            <i class="fa fa-save"></i> Modifier
                                        </button>
                                    </div>
                                </form> <!-- end col -->
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
            @foreach ($personnels as $personnel)
                <div class="modal fade" id="staticBackdrop{{ $personnel->id }}" data-bs-backdrop="static"
                    data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true"
                    role="dialog">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Compte</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="enseignantForm" class="needs-validation" novalidate
                                    action="{{ route('user.store') }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="container">
                                        <input type="hidden" class="form-control" name="personnel"
                                            value="{{ $personnel->id }}">

                                        <div class="row mb-1">
                                            <div class="col-md-12">
                                                <label for="email" class="form-label">Email</label>
                                                <input type="email"
                                                    class="form-control @error('email') is-invalid @enderror"
                                                    value="{{ old('email') }}" name="email" id="email"
                                                    placeholder="Ex : qy6Vj@example.com">
                                                @error('email')
                                                    <div class="my-4">
                                                        <span class="alert alert-danger">{{ $message }}</span>
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                    </div> <!-- end container -->
                                    <div class="d-flex justify-content-between">
                                        <button type="button" class="btn btn-light my-2"
                                            data-bs-dismiss="modal">Close</button>
                                        <button class="btn btn-primary waves-effect waves-light my-2" type="submit">
                                            <i class="fa fa-plus-circle"></i> Ajouter
                                        </button>
                                    </div>
                                </form> <!-- end col -->
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <!-- end row -->
    </div>
    <!-- end container-fluid -->

@endsection

@section('scripts')
    <script>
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
    </script>
@endsection
