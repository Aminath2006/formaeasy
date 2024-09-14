@if($ues->isEmpty())
    <tr>
        <td colspan="5" class="text-center"> Aucune Donnée A Afficher</td>
    </tr>
@else
    @foreach ($ues as $ue)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td class="text-center">{{ $ue->nom }}</td>
            <td class="text-center">{{ $ue->bulletin->nom }}</td>
            <td class="text-center">{{ $ue->formation_module->formation->nom . ' || '.  $ue->formation_module->module->nom }}</td>
            <td class="d-flex justify-content-around">
                <a href="{{ route('ue.show', $ue->id) }}" class="btn btn-primary btn-sm">
                    <i class="fa fa-eye"></i>
                </a>
                <form action="" method="POST" class="d-inline">
                    <input type="hidden" name="ue_id" value="{{$ue->id}}">
                    @csrf
                    <button class="btn btn-sm btn-danger" type="submit"><i class="fa fa-trash"></i></button>
                </form>
            </td>
        </tr>
    @endforeach
@endif
