@if (count($personnels) > 0)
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
            <td class="status{{ $personnel->id }}">
                @if ($personnel->user)
                    @if ($personnel->user->is_active == 1)
                        <span class="badge fs-6 bg-success">Actif</span>
                    @else
                        <span class="badge h4 fs-6 bg-danger">Inactif</span>
                    @endif
                @else
                    Pas de compte
                @endif
            </td>
            <td></td>
            <td>
                @if ($personnel->user)
                    <button type="button" title="Modifier l'email" data-id = "{{ $personnel->id }}"
                        class="btn btn-primary btn-sm waves-effect waves-light editaccount">
                        <i class="fa fa-edit"></i>
                    </button>
                @else
                    <button type="button" class="btn btn-primary btn-sm waves-effect waves-light addaccount"
                        data-id = "{{ $personnel->id }}">
                        <i class="fa fa-plus-circle"></i>
                    </button>
                @endif

                @if ($personnel->user)
                    <button type="button" title="Desactiver le compte" id="active{{ $personnel->id }}"
                        data-personnel="{{ $personnel->id }}"
                        class="btn btn-success btn-sm statuscompte @if ($personnel->user->is_active == 1) hiddenElement @endif">
                        <i class="fa fa-unlock"></i>
                    </button>

                    <button type="button" title="Activer le compte" id="desactive{{ $personnel->id }}"
                        data-personnel="{{ $personnel->id }}"
                        class="btn btn-danger btn-sm statuscompte @if ($personnel->user->is_active == 0) hiddenElement @endif">
                        <i class="fa fa-lock"></i>
                    </button>
                @endif
            </td>
        </tr>
        </tr>
    @endforeach
@else
    <tr>
        <td colspan="5" class="text-center">Aucun élément trouvé</td>
    </tr>
@endif
