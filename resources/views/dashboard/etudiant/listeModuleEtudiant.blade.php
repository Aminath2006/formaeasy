
@foreach ($donneesRegroupes as $formationId => $donneesFormation)
    <tr>
        <td>{{$formationId}}</td>
        <td> {{ $donneesFormation[0]->formation->nom }}</td>
        <td>
            @foreach ($donneesFormation as $donnee)
            <span class="badge bg-info">{{ $donnee->modules->nom }}</span>
            @endforeach
        </td>
    </tr>
@endforeach
