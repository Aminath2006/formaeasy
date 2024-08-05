@extends('dashboard.layouts.master')

@section('title', 'Détails du Rôle')

@section('content')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Détails du Rôle</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('roles.index') }}">Rôles</a></li>
                                <li class="breadcrumb-item active">Détails</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-5">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Rôle: {{ $role->name }}</h4>
                        </div>
                        <div class="card-body">
                            <div class="row mb-2">
                                <div class=""><strong>Nom: </strong> {{ $role->name }}</div>
                            </div>
                            <a href="{{ route('roles.index') }}" class="btn btn-primary">Retour à la liste</a>
                        </div>
                    </div>
                </div>
                <div class="col-7">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Permissions liées</h4>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($role->permissions as $key => $permission)
                                        <tr>
                                            <td>{{ ++$key }}</td>
                                            <td>{{ $permission->name }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-center">Aucune permission disponible liée à ce
                                                rôle</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-5">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Liste des permissions</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="permission-table" class="table table-bordered align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>N°</th>
                                            <th>Nom</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($permissions as $permission)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ ucfirst($permission->name) }}</td>
                                                <td>
                                                    <button id="add{{ $permission->id }}"
                                                        data-permission="{{ $permission->id }}"
                                                        class="btn btn-primary btn-sm toggle-permission {{ $role->permissions->contains($permission) ? 'd-none' : '' }}"
                                                        title="Ajouter permission">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                    <button id="remove{{ $permission->id }}"
                                                        data-permission="{{ $permission->id }}"
                                                        class="btn btn-danger btn-sm toggle-permission {{ !$role->permissions->contains($permission) ? 'd-none' : '' }}"
                                                        title="Retirer permission">
                                                        <i class="fa fa-minus"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center">Aucune permission disponible</td>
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
                            <h4 class="card-title">Permissions associées</h4>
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
                                    <tbody id="permission_table">
                                        @forelse ($role->permissions as $key => $permission)
                                            <tr>
                                                <td>{{ ++$key }}</td>
                                                <td>{{ $permission->name }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="2" class="text-center">Aucune permission associée</td>
                                            </tr>
                                        @endforelse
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

            function getPermissions(roleId) {
                $.ajax({
                    type: 'GET',
                    url: '{{ route('get-permissions', ':id') }}'.replace(':id', roleId),
                    success: function(response) {
                        // Effacer le contenu actuel du tableau
                        $('#permission_table').empty();

                        // Vérifier si des permissions ont été renvoyées
                        if (response.length > 0) {
                            // Parcourir les permissions et les ajouter au tableau
                            $.each(response, function(index, permission) {
                                $('#permission_table').append(
                                    '<tr><td>' + (index + 1) + '</td><td>' +
                                    permission.name + '</td></tr>'
                                );
                            });
                        } else {
                            // Ajouter une ligne pour indiquer qu'aucune permission n'est associée
                            $('#permission_table').append(
                                '<tr><td colspan="2" class="text-center">Aucune permission associée</td></tr>'
                            );
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(error); // Afficher l'erreur dans la console
                    }
                });
            }


            $('.toggle-permission').on('click', function() {
                var permissionId = $(this).data('permission');
                var roleId = {{ $role->id }}; // Assume que le rôle est passé à la vue

                $.ajax({
                    url: '/roles/' + roleId + '/toggle-permission',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        permission: permissionId
                    },
                    success: function(response) {
                        if (response.exists) {
                            $('#add' + permissionId).addClass('d-none');
                            $('#remove' + permissionId).removeClass('d-none');
                        } else {
                            $('#remove' + permissionId).addClass('d-none');
                            $('#add' + permissionId).removeClass('d-none');
                        }
                        getPermissions(roleId);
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
