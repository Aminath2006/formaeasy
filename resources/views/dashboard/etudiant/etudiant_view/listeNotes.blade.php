@if($notes->isEmpty())
    <thead>
    <tr>
        <th>
            Cours
        </th>
        <th>Note</th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td>
            Aucune données
        </td>
        <td>
            Aucune Données
        </td>
    </tr>
    </tbody>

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
        <td>{{$note->formation_module_cours_personnels->cours->nom}}</td>

        @foreach($notes as $note)

            <td>{{$note->note}}</td>

        @endforeach
    </tr>
    </tbody>

@endif


