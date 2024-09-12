<div class="row mt-4">
    <div class="col-md-6">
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
                            @foreach ($roles as $role)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ ucfirst($role->name) }}</td>
                                    <td>
                                        <button id="add{{ $role->id }}"
                                            data-role="{{ $role->id }}"
                                            class="btn btn-primary btn-sm toggle-role {{ $role->existe ? 'd-none' : '' }}"
                                            title="Ajouter rôle">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                        <button id="remove{{ $role->id }}"
                                            data-role="{{ $role->id }}"
                                            class="btn btn-danger btn-sm toggle-role {{ !$role->existe ? 'd-none' : '' }}"
                                            title="Retirer rôle">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div> <!-- end table-responsive-->
            </div>
        </div>
    </div>

    <div class="col-md-6">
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
                            @foreach ($user->roles as $role)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $role->name }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div> <!-- end table-responsive-->
            </div>
        </div>
    </div>
</div>

<input type="hidden" id="user-type" value="{{ $user->type }}">
<input type="hidden" id="user-id" value="{{ $user->id }}">
