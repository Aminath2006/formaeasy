@extends('dashboard.layouts.master')

@section('title', 'Rôles')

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

            <!-- Start Page Title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Rôles</h4>

{{--                        <div class="page-title-right">--}}
{{--                            <ol class="breadcrumb m-0">--}}
{{--                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>--}}
{{--                                <li class="breadcrumb-item active">Rôles</li>--}}
{{--                            </ol>--}}
{{--                        </div>--}}
                    </div>
                </div>
            </div>
            <!-- End Page Title -->

            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Ajouter un rôle</h4>
                        </div>
                        <form id="roleForm" class="needs-validation" novalidate action="{{ route('roles.store') }}"
                            method="POST">
                            @csrf
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nom</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name') }}" name="name" id="name" placeholder="Nom du rôle"
                                        required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button class="btn btn-primary waves-effect waves-light" type="submit">
                                    <i class="fa fa-plus-circle"></i> Ajouter
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Liste des rôles</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>N°</th>
                                            <th>Nom</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($roles as $role)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $role->name }}</td>
                                                <td class="status{{ $role->id }}">
                                                    @if ($role->is_delete)
                                                        <span class="badge bg-success">Actif</span>
                                                    @else
                                                        <span class="badge bg-danger">Inactif</span>
                                                    @endif
                                                </td>
                                                <td class="d-flex flex-row">
                                                    <a href="{{ route('roles.show', $role->id) }}"
                                                        class="btn btn-info btn-sm" title="Voir plus">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    <button type="button" title="Activer le rôle"
                                                        id="active{{ $role->id }}" data-role="{{ $role->id }}"
                                                        class="btn btn-success btn-sm mx-2 statuscompte {{ $role->is_delete === 1 ? 'd-none' : '' }}">
                                                        <i class="fa fa-unlock"></i>
                                                    </button>

                                                    <button type="button" title="Désactiver le rôle"
                                                        id="desactive{{ $role->id }}" data-role="{{ $role->id }}"
                                                        class="btn btn-danger btn-sm mx-2 statuscompte {{ $role->is_delete === 0 ? 'd-none' : '' }}">
                                                        <i class="fa fa-lock"></i>
                                                    </button>

                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center">Aucune donnée disponible</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div> <!-- End Table-responsive -->
                        </div>
                    </div>
                </div>
            </div> <!-- End Row -->
        </div> <!-- End Container-fluid -->
    </div> <!-- End Page-content -->
@endsection

@section('scripts')
    <script>
        function updateRoleStatusUI(role_id, isActive) {
            if (isActive === true) {
                $(`#active${role_id}`).addClass('d-none');
                $(`#desactive${role_id}`).removeClass('d-none');
                $(`.status${role_id}`).empty();
                $(`.status${role_id}`).html('<span class="badge h4 bg-success">Actif</span>');
            } else {
                $(`#active${role_id}`).removeClass('d-none');
                $(`#desactive${role_id}`).addClass('d-none');

                $(`.status${role_id}`).html('<span class="badge h4 bg-danger">Inactif</span>');
            }
        }

        $('body').on('click', '.statuscompte', function() {
            var role_id = $(this).data('role');

            $.ajax({
                type: 'POST',
                url: "{{ route('role.status') }}",
                data: {
                    role_id: role_id,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        let isActive = response.is_delete;
                        updateRoleStatusUI(role_id, isActive);
                        showNotification('success', 'Succès', response.message);
                    } else {
                        showNotification('error', 'Erreur', response.message);
                    }
                },
                error: function(xhr, status, error) {
                    showNotification('error', 'Erreur',
                        "Une erreur s'est produite. Veuillez réessayer.");
                }
            });
        });
    </script>
@endsection
