@if (count($personnels) == 0)
    <tr>
        <td colspan="6" class="text-center">Aucune donnée dans le tableau</td>
    </tr>
@else
    @foreach ($personnels as $personnel)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $personnel->nom }} {{ $personnel->prenom }}</td>
            <td>{{ $personnel->user->email }}</td>
            <td>{{ $personnel->phone }}</td>
            <td class="status{{ $personnel->id }}">
                @if ($personnel->user->is_active == 1)
                    <span class="badge h4 bg-success">Actif</span>
                @else
                    <span class="badge h4 bg-danger">Inactif</span>
                @endif
            </td>
            <td>
                <a href="{{ route('user.detail-personnel', $personnel->id) }}"
                    class="btn btn-primary btn-sm waves-effect waves-light addaccount" data-id="{{ $personnel->id }}">
                    <i class="fa fa-edit"></i>
                </a>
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
            </td>
        </tr>
    @endforeach
@endif
