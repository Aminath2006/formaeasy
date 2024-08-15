@foreach ($emploisDuTemps as $emploi)
    <tr>
        <td>{{ $emploi->nom }}</td>
        <td>{{ $emploi->formation_module->formation->nom }}</td>
        <td>{{ $emploi->formation_module->module->nom }}</td>
        <td>{{ $emploi->periode->nom }}</td>
        <td>{{ $emploi->date_debut }}</td>
        <td>{{ $emploi->date_fin }}</td>
        <td class="d-flex">
            <a href="{{ route('show-emploie-du-temps', $emploi->id) }}" class="btn btn-primary btn-sm me-1"
                title="voir emploie du temp">
                <i class="fa fa-eye"></i>
            </a>
            @can('modifier-emploie-du-temps')
                <a href="{{ route('afficher-emploie-du-temps', $emploi->id) }}" class="btn btn-primary btn-sm me-1"
                    title="Modifier emploie du temp">
                    <i class="fa fa-edit"></i>
                </a>
                <form action="{{ route('delete-emploie-du-temps', $emploi->id) }}" method="post">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm me-1" title="Supprimer emploie du temp">
                        <i class="fa fa-trash"></i>
                    </button>
                </form>
            @endcan
            <a href="{{ route('pdf-emploie-du-temps', $emploi->id) }}" class="btn btn-primary btn-sm me-1  "><i
                    class=" fa fa-file-pdf "></i></a>
        </td>
    </tr>
@endforeach
