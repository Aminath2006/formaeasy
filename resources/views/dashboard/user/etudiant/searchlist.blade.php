@if (count($etudiants) == 0)
    <tr>
        <td colspan="6" class="text-center">Aucune donnée dans le tableau</td>
    </tr>
@else
    @foreach ($etudiants as $etudiant)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $etudiant->nom }} {{ $etudiant->prenom }}</td>
            <td>{{ $etudiant->user->email }}</td>
            <td>{{ $etudiant->telephone }}</td>
            <td class="status{{ $etudiant->id }}">
                @if ($etudiant->user->is_active == 1)
                    <span class="badge h4 bg-success">Actif</span>
                @else
                    <span class="badge h4 bg-danger">Inactif</span>
                @endif
            </td>
            <td>
                <a href="{{ route('user.detail-etudiant', $etudiant->id) }}"
                    class="btn btn-primary btn-sm waves-effect waves-light addaccount" data-id="{{ $etudiant->id }}">
                    <i class="fa fa-edit"></i>
                </a>
                <button type="button" title="Desactiver le compte" id="active{{ $etudiant->id }}"
                    data-etudiant="{{ $etudiant->id }}"
                    class="btn btn-success btn-sm statuscompte @if ($etudiant->user->is_active == 1) hiddenElement @endif">
                    <i class="fa fa-unlock"></i>
                </button>

                <button type="button" title="Activer le compte" id="desactive{{ $etudiant->id }}"
                    data-etudiant="{{ $etudiant->id }}"
                    class="btn btn-danger btn-sm statuscompte @if ($etudiant->user->is_active == 0) hiddenElement @endif">
                    <i class="fa fa-lock"></i>
                </button>
            </td>
        </tr>
    @endforeach
@endif
