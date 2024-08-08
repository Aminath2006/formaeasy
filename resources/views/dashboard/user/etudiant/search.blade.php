@if (count($etudiants) == 0)
    <tr>
        <td colspan="5" class="text-center">Aucune donnée dans le tableau</td>
    </tr>
@else
    @foreach ($etudiants as $etudiant)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $etudiant->nom }} {{ $etudiant->prenom }}</td>
            <th>{{ $etudiant->sexe }}</th>
            <td>{{ $etudiant->telephone }}</td>
            <td>
                <a href="{{ route('user.detail-etudiant', $etudiant->id) }}"
                    class="btn btn-primary btn-sm waves-effect waves-light addaccount" data-id="{{ $etudiant->id }}">
                    <i class="fa fa-plus-circle"></i>
                </a>
            </td>
        </tr>
    @endforeach
@endif
