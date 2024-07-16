@if($notes->isEmpty())
    <p>Aucune Données</p>

@else

    <thead>
    <tr>
        <th>Cours</th>
        @foreach($notes as $note)
            <th>{{$note->note__formules->name}}</th>
        @endforeach

    </tr>
    </thead>
    <tbody>
    <tr>
        <td>{{$note->cours->nom}}</td>

        @foreach($notes as $note)

            <td>{{$note->note}}</td>

        @endforeach
    </tr>
    </tbody>

@endif


