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
            <td></td>
            <td>
                <button type="button" class="btn btn-primary btn-sm waves-effect waves-light"
                    data-bs-toggle="modal" data-bs-target="#staticBackdrop{{ $personnel->id }}">
                    <i class="fa fa-plus-circle"></i>
                </button>
                <form action="" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                </form>
            </td>
        </tr>
    @endforeach
@else
    <tr>
        <td colspan="5" class="text-center">Aucun élément trouvé</td>
    </tr>
@endif
