@forelse ($plannifications as $plannification)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $plannification->nom }}</td>
        <td>{{ $plannification->date_debut }}</td>
        <td>{{ $plannification->date_fin }}</td>
        <td>
            <a href="{{ route('plannification.show', $plannification->id) }}" class="btn btn-info btn-sm" title="Voir">
                <i class="fa fa-eye"></i>
            </a>
            <a href="{{ route('plannification.edit', $plannification->id) }}" class="btn btn-primary btn-sm"
                title="Modifier">
                <i class="fa fa-edit"></i>
            </a>
            <form id="deleteForm" action="{{ route('plannifications.destroy', $plannification->id) }}" method="POST"
                data-id="{{ $plannification->id }}" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" title="Supprimer">
                    <i class="fa fa-trash"></i>
                </button>
            </form>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="5" class="text-center">Aucune plannification pour à cette formation
        </td>
    </tr>
@endforelse
