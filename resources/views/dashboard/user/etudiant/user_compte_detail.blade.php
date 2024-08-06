@extends('dashboard.layouts.master')

@section('title', 'Détails de l\'Utilisateur')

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
                        <h4 class="mb-sm-0 font-size-18">Détails de l'utilisateur</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ Route('user.create') }}">Utilisateurs</a></li>
                                <li class="breadcrumb-item active">Détails</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-md">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Ajouter compte</h4>
                        </div>
                        <div class="card-body">
                            <form class="needs-validation" novalidate action="{{ route('user.account.store.update') }}"
                                method="POST">
                                @csrf
                                @if ($etudiant->user == true)
                                    @method('PUT')
                                @endif
                                <div class="row">
                                    <input type="hidden" class="form-control" name="user" id="user"
                                        value="{{ $etudiant->id }}">
                                    <input type="hidden" class="form-control" name="type" value="etudiant">

                                    <div class="col-md-4">
                                        <label for="nom" class="form-label">Nom d'utilisateur</label>
                                        <input type="text" value="{{ $etudiant->nom }} {{ $etudiant->prenom }}"
                                            class="form-control" disabled readonly>
                                        @error('nom')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="phone" class="form-label">Téléphone</label>
                                        <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                            value="{{ $etudiant->telephone }}" name="phone" id="phone"
                                            placeholder="Numéro de téléphone de l'utilisateur" disabled readonly>
                                        @error('phone')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                                            value="{{ old('email', $etudiant->user->email ?? '') }}" name="email"
                                            id="email" placeholder="Ex : qy6Vj@example.com">
                                        @error('email')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div> <!-- end row -->

                                <div class="d-flex justify-content-start mt-2">
                                    <button class="btn btn-primary waves-effect waves-light" type="submit">
                                        @if ($etudiant->user)
                                            <i class="fa fa-save"></i>
                                            Modifier
                                        @else
                                            <i class="fa fa-plus-circle"></i>
                                            Ajouter
                                        @endif
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div> <!-- end col -->
            </div>

            @if ($etudiant->user)
               @include('dashboard.user.role')
            @endif
        </div>
        <!-- End Page-content -->
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {

            function getRoles(userId) {
                $.ajax({
                    type: 'GET',
                    url: '{{ route('user.get-roles', ':id') }}'.replace(':id', userId),
                    data: {
                        _token: '{{ csrf_token() }}'
                        type : 'etudiant'
                    },
                    success: function(response) {
                        // Effacer le contenu actuel du tableau
                        $('#role_table').empty();
                        // Vérifier si des rôles ont été renvoyés
                        if (response.length > 0) {
                            // Parcourir les rôles et les ajouter au tableau
                            $.each(response, function(index, role) {
                                $('#role_table').append(
                                    '<tr><td>' + (index + 1) + '</td><td>' + role.name +
                                    '</td></tr>'
                                );
                            });
                        } else {
                            // Ajouter une ligne pour indiquer qu'aucun rôle n'est associé
                            $('#role_table').append(
                                '<tr><td colspan="2" class="text-center">Aucun rôle associé</td></tr>'
                            );
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(error); // Afficher l'erreur dans la console
                    }
                });
            }

            $('body').on('click', '.toggle-role', function() {
                var roleId = $(this).data('role');
                var userId = $('#user').val();
                console.log(userId);

                $.ajax({
                    url: "{{ route('users.toggle-role') }}",
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        role: roleId,
                        user_id: userId
                    },
                    success: function(response) {
                        if (response.exists) {
                            $('#add' + roleId).addClass('d-none');
                            $('#remove' + roleId).removeClass('d-none');
                        } else {
                            $('#remove' + roleId).addClass('d-none');
                            $('#add' + roleId).removeClass('d-none');
                        }
                        getRoles(userId);
                        Toastify({
                            text: response.message,
                            duration: 3000,
                            close: true,
                            backgroundColor: "green",
                        }).showToast();
                    },
                    error: function(response) {
                        alert('Une erreur s\'est produite');
                    }
                });
            });
        });
    </script>
@endsection
