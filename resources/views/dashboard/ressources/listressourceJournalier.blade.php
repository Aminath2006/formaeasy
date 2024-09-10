@forelse($ressources as $ressource)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $ressource->nom }}</td>
        <td>{{ $ressource->Description }}</td>
        <td>{{ $ressource->formation->nom }}</td>
        <td>À {{ $ressource->created_at->format('H:i') }} min</td>
        <td>{{ number_format( $ressource->prix, 0, ',', ' ') }}</td>
    </tr>
@empty
    <tr>
        <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
    </tr>
@endforelse
