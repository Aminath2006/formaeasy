@forelse ($coursAjoutes as $cours)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>
            <li class="list-group-item">{{ ucfirst($cours->nom) }}</li>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="2" class="text-center">
            Aucun cours ajouté
        </td>
    </tr>
@endforelse
