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


            <div class="row mt-4">
                <div class="col-7">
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
                <div class="col-5">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Permissions associées</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0" id="permission_assigned">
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
            // Initialiser DataTables
            var permissionTable = $('#permission-table').DataTable({
                // Options de DataTables
            });

            var permissionAssignedTable = $('#permission_assigned').DataTable({
                // Options de configuration comme la pagination, le tri, etc.
                "paging": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": false
            });


            function getPermissions(roleId) {
                $.ajax({
                    type: 'GET',
                    url: '{{ route('get-permissions', ':id') }}'.replace(':id', roleId),
                    success: function(response) {
                        // Effacer le contenu actuel du tableau
                        if (permissionAssignedTable) {
                            permissionAssignedTable.clear().draw(); // S'assurer que le tableau est bien effacé
                        }

                        // Vérifier si des permissions ont été renvoyées
                        if (response.length > 0) {
                            // Parcourir les permissions et les ajouter au tableau
                            $.each(response, function(index, permission) {
                                permissionAssignedTable.row.add([
                                    index + 1,
                                    permission.name
                                ]).draw(false);
                            });
                        } else {
                            // Ajouter une ligne pour indiquer qu'aucune permission n'est associée
                            permissionAssignedTable.row.add([
                                '',
                                'Aucune permission associée'
                            ]).draw(false);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Erreur lors de la récupération des permissions : " + error);
                    }
                });
            }


            $('body').on('click', '.toggle-permission', function() {
                var permissionId = $(this).data('permission');
                var roleId = {{ $role->id }}; // Assume que le rôle est passé à la vue

                $.ajax({
                    url: '{{ route("role-toggle-permission", ":roleId") }}'.replace(':roleId', roleId),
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
                        showNotification('success', 'Succès', response.message);
                    },
                    error: function(response) {
                        alert('Une erreur s\'est produite');
                    }
                });
            });

            // Charger les permissions initiales si nécessaire
            @if ($role)
                getPermissions({{ $role->id }});
            @endif
        });
    </script>
@endsection
