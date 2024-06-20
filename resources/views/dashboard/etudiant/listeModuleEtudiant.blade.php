
@foreach ($donneesRegroupes as $formationId => $donneesFormation)
    <tr>
        <td>{{$formationId}}</td>
        <td> {{ $donneesFormation[0]->formation->nom }}</td>
        <td>
            <ul>
            @foreach ($donneesFormation as $donnee)
                <li>{{ $donnee->modules->nom }}</li>
            @endforeach
            </ul>
        </td>
    </tr>
@endforeach
