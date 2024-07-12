@php
    $i = 1;
@endphp
@if($notes->isEmpty())
    <p>Aucune Données</p>

@else
    @foreach($notes as $note)
    <tr >
        <td>{{$i}}</td>
        <td>{{$note->cours->nom}}</td>
        <td>{{$note->note}}</td>
    </tr>
    @php
        {{$i++;}}
     @endphp
@endforeach
@endif


