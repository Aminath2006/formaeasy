
    @foreach ($emploisDuTemps as $emploi)
        <tr>
            <td>{{ $emploi->nom }}</td>
            <td>{{ $emploi->formation_module->formation->nom }}</td>
            <td>{{ $emploi->formation_module->module->nom }}</td>
            <td>{{ $emploi->periode->nom }}</td>
            <td>{{ $emploi->date_debut }}</td>
            <td>{{ $emploi->date_fin }}</td>
            <td>
                <a href="{{ route('pdf-emploie-du-temps', $emploi->id) }}" class="btn btn-primary">Imprimer PDF</a>
            </td>
        </tr>
    @endforeach

