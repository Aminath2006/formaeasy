
@foreach ($donnees as $key => $donnee)
    <tr>
        <td>{{++$key }}</td>
        <td> {{ $donnee->formation->nom }}</td>
        <td>
            {{ $donnee->modules->nom }}  {{$donnee->modules->prix }} FCFA
        </td>
        <td>
            <span><button   class="btn btn-primary btn-sm selectedModule  " title="lancer la formation">
                <i class="fa fa-plus"></i>
            </button></span>
        </td>
    </tr>
@endforeach
