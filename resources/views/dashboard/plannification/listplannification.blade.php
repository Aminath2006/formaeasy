@forelse ($plannifications as $plannification)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $plannification->nom }}</td>
        <td>{{ $plannification->date_debut }}</td>
        <td>{{ $plannification->date_fin }}</td>
        <td>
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
