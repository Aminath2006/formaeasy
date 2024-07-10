@foreach ($cours as $key => $cour)
    <tr>
        <td>{{ ++$key }}</td>
        <td>{{ $cour->nom }}</td>
        <td>
            <button id="ligne1{{ $cour->id }}" data-cours="{{ $cour->id }}"
                class="btn btn-primary btn-sm selectedcours @if ($cour->existe) hiddenElement @endif"
                title="Ajouter cours">
                <i class="fa fa-plus"></i>
            </button>
            <button id="ligne{{ $cour->id }}" data-cours="{{ $cour->id }}"
                class="btn btn-danger btn-sm selectedcours @if ($cour->existe === false) hiddenElement @endif"
                title="Retirer module">
                <i class="fa fa-minus"></i>
            </button>
        </td>
    </tr>
@endforeach
    