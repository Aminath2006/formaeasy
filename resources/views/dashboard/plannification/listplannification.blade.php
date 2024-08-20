@forelse ($plannifications as $plannification)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $plannification->nom }}</td>
        <td>{{ $plannification->date_debut }}</td>
        <td>{{ $plannification->date_fin }}</td>
        <td class="d-flex flex-row">
            <form id="deleteForm" action="{{ route('plannifications.destroy', $plannification->id) }}" method="POST"
                data-id="{{ $plannification->id }}" >
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm me-1" title="Supprimer">
                    <i class="fa fa-trash"></i>
                </button>
            </form>
            <button type="button" data-id="{{ $plannification->id }}" class="showModal btn btn-primary btn-sm me-1"
                title="Voir Plus">
                <i data-id="{{ $plannification->id }}" class="showModal fa fa-eye"></i>

            </button>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="5" class="text-center">Aucune plannification pour à cette formation
        </td>
    </tr>
@endforelse
