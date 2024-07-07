@forelse($ressources as $ressource)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $ressource->nom }}</td>
        <td>{{ $ressource->description }}</td>
        <td>{{ $ressource->prix }}</td>
    </tr>
@empty
    <tr>
        <td colspan="5" class="text-center">Aucune ressource de ce type n'est liée à cette formation
        </td>
    </tr>
@endforelse
