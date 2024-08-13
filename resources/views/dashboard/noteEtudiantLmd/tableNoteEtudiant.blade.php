<table id="table-list" class="table table-editable table-bordered table-nowrap align-middle table-edits">
    <thead>
    <tr style="cursor: pointer;">
        <th>Ues</th>
        <th>Cours</th>
        <th>Crédit</th>
        @foreach($typeNotes as $typenote)
            <th>{{ $typenote->name }}</th>
        @endforeach
        <th>Résultats</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($dataUes as $etudiant)
        <tr>
            <td>{{ $etudiant['ueNom'] }}</td>
            <td>
                @foreach($etudiant['cours'] as $cour)
                    <p>{{ $cour['fmc'] }}</p>
                    @if (!$loop->last)
                        <hr>
                    @endif
                @endforeach
            </td>
            <td>
                @foreach($etudiant['cours'] as $cour)
                    <p>{{ $cour['coefficients'] }}</p>
                    @if (!$loop->last)
                        <hr>
                    @endif
                @endforeach
            </td>

            @foreach($typeNotes as $index => $typenote)
                @if (!$loop->last)
                <td>
                    @foreach($etudiant['cours'] as $cour)
                        @php
                            $noteValue = '-';  // Default value if note not found
                            foreach($cour['note'] as $note) {
                                if ($note['nom'] === $typenote->name) {
                                    $noteValue = $note['note'];
                                    break;
                                }
                            }
                        @endphp
                        <p>{{ $noteValue }}</p>
                        @if (!$loop->last)
                            <hr>
                        @endif
                    @endforeach
                </td>
                @endif
            @endforeach

            <td>
                <p>{{ $etudiant['moyenne'] }}</p>
            </td>
            <td>
                <p>{{ $etudiant['etat'] }}</p>
            </td>
        </tr>
    @endforeach
    </tbody>

    <tfoot>
    <tr>
        <th colspan="7">Bilan Semestriel</th>
        <th>{{ $decisionJury }}</th>
    </tr>
    </tfoot>
</table>
