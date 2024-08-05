@if (count($personnels) == 0)
    <tr>
        <td colspan="5" class="text-center">Aucune donnée dans le tableau</td>
    </tr>
@else
    @foreach ($personnels as $personnel)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $personnel->nom }} {{ $personnel->prenom }}</td>
            <th>{{ $personnel->sexe }}</th>
            <td>{{ $personnel->phone }}</td>
            <td>
                <button type="button" class="btn btn-primary btn-sm waves-effect waves-light addaccount"
                    data-id="{{ $personnel->id }}">
                    <i class="fa fa-plus-circle"></i>
                </button>
            </td>
        </tr>
    @endforeach
@endif
