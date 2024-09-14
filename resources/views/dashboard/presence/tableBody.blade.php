@foreach ($presences as $presence)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $presence->formationModuleCours->formation_module->formation->nom }}</td>
        <td>{{ $presence->formationModuleCours->formation_module->module->nom }}</td>
        <td>{{ $presence->formationModuleCours->cours->nom }}</td>
        <td>{{ $presence->etudiant->nom }} {{ $presence->etudiant->prenom }}</td>
        <td>{{ $presence->etudiant->sexe }}</td>
        <td>{{ ucfirst($presence->created_at->translatedFormat('l j F Y à H:i')) }}</td>
        <td>
            @if ($presence->statut === 0)
                <span class="badge fs-6 bg-danger">Absent(e)</span>
            @else
                <span class="badge fs-6 bg-success">Présent(e)</span>
            @endif
        </td>
    </tr>
@endforeach
<tr class="border-0" style="border-style: none">
    <td colspan="8" class="text-center border-0" style="border-style: none">
        {{ $presences->links() }}
    </td>
</tr>
