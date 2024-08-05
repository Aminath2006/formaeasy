@extends('dashboard.layouts.master')

@section('title', 'Détails de l\'Utilisateur')

@section('content')
    <div class="page-content">
        <div class="container-fluid">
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
                            <h4 class="card-title">Compte utilisateur</h4>
                        </div>
                        <div class="card-body">
                            <form class="needs-validation" novalidate action="{{ route('user.personnel.store') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <input type="hidden" class="form-control" name="personnel" value="{{ $personnel->id }}">
                                    <input type="hidden" class="form-control" name="type" value="personnel">

                                    <div class="col-md-4">
                                        <label for="nom" class="form-label">Nom d'utilisateur</label>
                                        <input type="text" value="{{ $personnel->nom }} {{ $personnel->prenom }}" class="form-control" disabled readonly>
                                        @error('nom')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="phone" class="form-label">Téléphone</label>
                                        <input type="text" class="form-control @error('phone') is-invalid @enderror" value="{{ $personnel->phone }}" name="phone" id="phone" placeholder="Numéro de téléphone de l'utilisateur" disabled readonly>
                                        @error('phone')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" name="email" id="email" placeholder="Ex : qy6Vj@example.com">
                                        @error('email')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div> <!-- end row -->

                                <div class="d-flex justify-content-start my-2">
                                    <button class="btn btn-primary waves-effect waves-light" type="submit">
                                        <i class="fa fa-plus-circle"></i> Ajouter
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div> <!-- end col -->
            </div>
            <div class="row mt-4">
                <div class="col-5">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Liste des rôles</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="role-table" class="table table-bordered align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>N°</th>
                                            <th>Nom</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($roles as $role)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ ucfirst($role->name) }}</td>
                                                <td>
                                                    <button id="add{{ $role->id }}" data-role="{{ $role->id }}"
                                                        class="btn btn-primary btn-sm toggle-role {{ $user->roles->contains($role) ? 'd-none' : '' }}"
                                                        title="Ajouter rôle">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                    <button id="remove{{ $role->id }}" data-role="{{ $role->id }}"
                                                        class="btn btn-danger btn-sm toggle-role {{ !$user->roles->contains($role) ? 'd-none' : '' }}"
                                                        title="Retirer rôle">
                                                        <i class="fa fa-minus"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center">Aucun rôle disponible</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div> <!-- end table-responsive-->
                        </div>
                    </div>
                </div>
                <div class="col-7">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Rôles associés</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>N°</th>
                                            <th>Nom</th>
                                        </tr>
                                    </thead>
                                    <tbody id="role_table">
                                        @if ($user)
                                            @forelse ($user->roles as $key => $role)
                                                <tr>
                                                    <td>{{ ++$key }}</td>
                                                    <td>{{ $role->name }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="2" class="text-center">Aucun rôle associé</td>
                                                </tr>
                                            @endforelse
                                        @else
                                            <tr>
                                                <td colspan="2" class="text-center">Utilisateur non trouvé</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div> <!-- end table-responsive-->
                        </div>
                    </div>
                </div>
            </div> <!-- container-fluid -->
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
                    success: function(response) {
                        // Effacer le contenu actuel du tableau
                        $('#role_table').empty();

                        // Vérifier si des rôles ont été renvoyés
                        if (response.length > 0) {
                            // Parcourir les rôles et les ajouter au tableau
                            $.each(response, function(index, role) {
                                $('#role_table').append(
                                    '<tr><td>' + (index + 1) + '</td><td>' +
                                    role.name + '</td></tr>'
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

            $('.toggle-role').on('click', function() {
                var roleId = $(this).data('role');
                var userId = {{ $user->id }}
                $.ajax({
                    url: '/users/' + userId + '/toggle-role',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        role: roleId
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
