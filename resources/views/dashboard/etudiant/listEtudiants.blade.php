@if ($etudiants->isEmpty())
    <tr>
        <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
    </tr>
@else
    @foreach ($etudiants as $etudiant)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $etudiant->nom }} {{ $etudiant->prenom }}</td>
            <td>{{ $etudiant->sexe }}</td>
            <td>{{ $etudiant->telephone }}</td>
            <td>
                @foreach ($etudiant->formation_module as $formationModule)
                    {!! $formationModule->formation->nom . ' | ' . $formationModule->module->nom !!}
                    <br>
                @endforeach
            </td>
            <td>
                @if (!$etudiant->user)
                    <a href="{{ route('user.detail-etudiant', $etudiant->id) }}" title="Ajouter un compte"
                        class="btn btn-outline-light btn-sm">
                        <i class="fa fa-plus me-2"></i>Créer un compte à l'etudiant
                    </a>
                @elseif ($etudiant->formation_module->isEmpty())
                    <a href="{{ route('etudiants.show', $etudiant->id) }}" title="Ajouter un module"
                        class="btn btn-outline-light btn-sm">
                        <i class="fa fa-plus me-2"></i>Ajouter un module l'etudiant
                    </a>
                @else
                    <a href="{{ route('get-badge-etudiants', $etudiant->id) }}" class="btn btn-light btn-sm"
                        title="Générer le badge">
                        <i class="fa fa-sync me-2"></i>Générer badge
                    </a>
                @endif
            </td>
            <td>
                <span class="d-flex justify-content-between">
                    <a href="{{ route('etudiants.show', $etudiant->id) }}" class="btn btn-info btn-sm"
                        title="Voir plus">
                        <i class="fa fa-eye"></i>
                    </a>
                    <a href="{{ route('etudiants.edit', $etudiant->id) }}" class="btn btn-primary btn-sm"
                        title="Modifier info. étudiant">
                        <i class="fa fa-edit"></i>
                    </a>
                    <form action="{{ route('etudiants.destroy', $etudiant->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i> </button>
                    </form>
                </span>
            </td>
        </tr>
    @endforeach
    {{ $etudiants->links() }}
@endif
