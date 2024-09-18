@forelse ($plannifications as $plannification)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $plannification->nom }}</td>
        <td>{{ $plannification->date_debut }}</td>
        <td>{{ $plannification->date_fin }}</td>
        <td class="d-flex flex-row">
            <button type="button" data-id="{{ $plannification->id }}" class="showModal btn btn-primary btn-sm me-1" title="Voir plus">
                <i class="fa fa-eye"></i>
            </button>
            <form id="deleteForm" method="POST" action="{{ route('plannifications.destroy', $plannification->id) }}"
                data-id="{{ $plannification->id }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm me-1" title="Supprimer la plannification">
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
