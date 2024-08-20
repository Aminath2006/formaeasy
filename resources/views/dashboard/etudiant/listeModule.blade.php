@foreach ($modules as $module)
    @if (!$module->existe)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $module->nom }}</td>
            <td>
                <button id="ligne1{{ $module->id }}" data-module="{{ $module->id }}"
                    class="btn btn-primary btn-sm selectedModule" title="Ajouter module">
                    <i class="fa fa-plus"></i>
                </button>
            </td>
        </tr>
    @endif
@endforeach
