
@foreach ($donnees as $key => $donnee)
    <tr>
        <td>{{++$key }}</td>
        <td> {{ $donnee->formation_module->formation->nom }}</td>
        <td>
            {{ $donnee->formation_module->module->nom }}  {{$donnee->formation_module->module->prix }} FCFA
        </td>
        <td>
            <span><button   class="btn btn-primary btn-sm selectedModule  " title="lancer la formation">
                <i class="fa fa-plus"></i>
            </button></span>
        </td>
    </tr>
@endforeach
