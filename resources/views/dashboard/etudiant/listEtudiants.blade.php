@if (empty($etudiants))
    <tr>
        <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
    </tr>
@else
    @foreach ($etudiants as $data)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $data['etudiant']->nom }} {{ $data['etudiant']->prenom }}</td>
            <td>{{ $data['etudiant']->sexe }}</td>
            <td>{{ $data['etudiant']->telephone }}</td>
            <td>
                @foreach ($data['souscription'] as $souscription)
                    {!! $souscription->formation_module->formation->nom . ' | ' . $souscription->formation_module->module->nom !!}
                    <br>
                @endforeach
            </td>
            <td>
                @if (!$data['etudiant']->user)
                    <a href="{{ route('user.detail-etudiant', $data['etudiant']->id) }}" title="Ajouter un compte"
                        class="btn btn-outline-light btn-sm">
                        <i class="fa fa-plus me-2"></i>Créer un compte à l'étudiant
                    </a>
                @elseif ($data['souscription']->isEmpty())
                    <a href="{{ route('etudiants.show', $data['etudiant']->id) }}" title="Ajouter un module"
                        class="btn btn-outline-light btn-sm">
                        <i class="fa fa-plus me-2"></i>Ajouter un module à l'étudiant
                    </a>
                @else
                    <a href="{{ route('get-badge-etudiants', $data['etudiant']->id) }}" class="btn btn-light btn-sm"
                        title="Générer le badge">
                        <i class="fa fa-sync me-2"></i>Générer badge
                    </a>
                @endif
            </td>
            <td>
                <span class="d-flex justify-content-between">
                    <a href="{{ route('etudiants.show', $data['etudiant']->id) }}" class="btn btn-info btn-sm"
                        title="Voir plus">
                        <i class="fa fa-eye"></i>
                    </a>
                    <a href="{{ route('etudiants.edit', $data['etudiant']->id) }}" class="btn btn-primary btn-sm"
                        title="Modifier info. étudiant">
                        <i class="fa fa-edit"></i>
                    </a>
                    <form action="{{ route('etudiants.destroy', $data['etudiant']->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i> </button>
                    </form>
                </span>
            </td>
        </tr>
    @endforeach
@endif
