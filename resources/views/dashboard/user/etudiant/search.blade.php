@if (count($etudiants) > 0)
    @foreach ($etudiants as $etudiant)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $etudiant->nom }} {{ $etudiant->prenom }}</td>
            <td>
                @if ($etudiant->user)
                    {{ $etudiant->user->email }}
                @else
                    Aucun email associé
                @endif
            </td>
            <td class="status{{ $etudiant->id }}">
                @if ($etudiant->user)
                    @if ($etudiant->user->is_active == 1)
                        <span class="badge fs-6 bg-success">Actif</span>
                    @else
                        <span class="badge h4 fs-6 bg-danger">Inactif</span>
                    @endif
                @else
                    Pas de compte
                @endif
            </td>
            <td></td>
            <td>
                @if ($etudiant->user)
                    <button type="button" title="Modifier l'email" data-id = "{{ $etudiant->id }}"
                        class="btn btn-primary btn-sm waves-effect waves-light editaccount">
                        <i class="fa fa-edit"></i>
                    </button>
                @else
                    <button type="button" class="btn btn-primary btn-sm waves-effect waves-light addaccount"
                        data-id = "{{ $etudiant->id }}">
                        <i class="fa fa-plus-circle"></i>
                    </button>
                @endif

                @if ($etudiant->user)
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
                @endif
            </td>
        </tr>
    @endforeach
@else
    <tr>
        <td colspan="5" class="text-center">Aucun élément trouvé</td>
    </tr>
@endif
