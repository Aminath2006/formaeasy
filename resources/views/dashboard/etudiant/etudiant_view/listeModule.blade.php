formations

@foreach($modules as $key => $module)
    <tr>
        <td>{{ ++$key }}</td>
        <td>{{ $module->nom }}</td>

    </tr>
@endforeach

