
@foreach($modules as $key => $module)
    <tr>
        <td>{{ ++$key }}</td>
        <td>{{ $module->nom }}</td>
        <td>{{ mb_substr($module->description, 0, 30) . '...' }}</td>
        <td>
            <button id="ligne1{{$module->id}}" data-module="{{$module->id}}"  class="btn btn-primary btn-sm selectedModule  @if($module->existe) hiddenElement  @endif  " title="Ajouter module">
                <i class="fa fa-plus"></i>
            </button>
            <button id="ligne{{$module->id}}" data-module="{{$module->id}}"  class="btn btn-danger btn-sm selectedModule @if($module->existe === false) hiddenElement  @endif " title="Retirer module">
                <i class="fa fa-minus"></i>
            </button>
        </td>
    </tr>
@endforeach
