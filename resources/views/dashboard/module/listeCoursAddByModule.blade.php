@forelse ($coursAjoutes as $item)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>
            <li class="list-group-item">{{ ucfirst($item['cours']->nom) }}</li>
        </td>
        <td>
            <li id="coefficient{{$item['coefficient']->id}}"
                class="list-group-item">{{ $item['coefficient']->coefficient }}</li>
        </td>
        <td style="display: none">
            <li id="moyenne{{$item['coefficient']->id}}"
                class="list-group-item">{{ $item['coefficient']->moyenne }}</li>
        </td>
        <td style="width: 100px">
            <button class="btn btn-outline-secondary btn-sm btn-edit" data-id="{{ $item['coefficient']->id }}"
                    title="Edit">
                <i class="fas fa-pencil-alt" title="Edit"></i>
            </button>

            <button class="btn btn-outline-secondary btn-sm btn-save d-none " data-id="{{ $item['coefficient']->id }}"
                    title="Edit">
                <i class="fas fa-save" title="Edit"></i>
            </button>
        </td>
    </tr>
@empty
    <tr>
        <td class="text-center" colspan="5">
            Aucun cours ajouté a ce module
        </td>
    </tr>
@endforelse




