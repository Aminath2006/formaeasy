formations
@foreach($modules as $key => $module)
    <tr>
        <td>{{ ++$key }}</td>
        <td>{{ $module->nom }}</td>
        <td>
            @if (!$module->existe)
                <button id="ligne1{{$module->id}}" data-module="{{$module->id}}" class="btn btn-primary btn-sm selectedModule" title="Ajouter module">
                    <i class="fa fa-plus"></i>
                </button>
            @endif

            @if ($module->existe)
                <button id="ligne{{$module->id}}" data-module="{{$module->id}}" class="btn btn-danger btn-sm selectedModule" title="Retirer module">
                    <i class="fa fa-minus"></i>
                </button>
            @endif
        </td>
    </tr>
@endforeach

