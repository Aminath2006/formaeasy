@section('style')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
@endsection



<table id="table-list" class="table table-editable table-bordered table-nowrap align-middle table-edits">
    <thead>
        <tr style="cursor: pointer;">
            <th>N°</th>
            <th>Nom</th>
            <th>{{ $noteTypeNom }}</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($noteEtudiants as $etudiant)
        <tr>
            <td>{{ $etudiant['id'] }}</td>
            <td>{{ $etudiant['nom'] }}</td>
            <td id="note{{$etudiant['id']}}" ><span>{{ $etudiant['note'] }}</span></td>
            <td style="width: 100px">
                <button class="btn btn-outline-secondary btn-sm btn-edit" data-id="{{ $etudiant['id'] }}" title="Edit">
                    <i class="fas fa-pencil-alt" title="Edit"></i>
                </button>

                <button class="btn btn-outline-secondary btn-sm btn-save d-none " data-id="{{ $etudiant['id'] }}" title="Edit">
                    <i class="fas fa-save" title="Valider"></i>
                </button>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="4">Aucun etudiants n'a été inscrit.</td>
        </tr>
    @endforelse
    </tbody>
</table>






